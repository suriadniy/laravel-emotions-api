<?php
namespace App\Services;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repository\AuthRepository;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Laravel\Passport\RefreshToken;

class AuthService
{

    protected AuthRepository $authRepository;

    /**
     * @param AuthRepository $authRepository
     */
    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    /**
     * @param Request $request
     *
     * @return bool|array
     * @throws ConnectionException
     */
    public function authRegister(Request $request): bool|array
    {
        $request = $request->all();

        $password = Arr::get($request, 'password');
        $email = Arr::get($request, 'email');
        Arr::set($request, 'password', Hash::make($password));
        Arr::set($request, 'uid', User::generateUnique16DigitNumber());
        Arr::set($request, 'type', User::TYPE_USER);

        $this->authRepository->registerUser($request);

        return $this->loginAttempt($email, $password);
    }

    /**
     * @param Request $request
     *
     * @return array|false
     * @throws ConnectionException
     */
    public function userLogin(Request $request): false|array
    {
        $email = Arr::get($request, 'email');
        $password = Arr::get($request, 'password');

        return $this->loginAttempt($email, $password);
    }

    /**
     * @return array
     */
    public function userProfile(): array
    {
        return Auth::user()->toArray();
    }

    /**
     * @return boolean
     */
    public function userLogout(): bool
    {
        $authUser = Auth::user();

        if ($authUser) {
            $accessToken = $authUser->token()->oauth_access_token_id;
            $authUser->token()->revoke();
            RefreshToken::where('access_token_id', $accessToken)->update(['revoked' => true]);
            return true;
        }

        return false;
    }

    /**
     * @return Authenticatable|null
     */
    public function getAuthUser(): ?Authenticatable
    {
        return Auth::user();
    }

    /**
     * @param Request $request
     *
     * @return bool|array
     * @throws ConnectionException
     */
    public function refreshToken(Request $request): bool|array
    {
        $response = Http::withHeaders([
            'Host' => config('oauth.apiHost'),
        ])->asForm()->post(config('oauth.apiUrl') . '/oauth/token', [
            'grant_type'    => 'refresh_token',
            'refresh_token' => $request->refresh_token,
            'client_id'     => config('oauth.clientId'),
            'client_secret' => config('oauth.clientSecret'),
            'scope'         => '',
        ]);

        if ($response->status() !== Controller::SUCCESS) {
            return false;
        }

        $authResponse = $response->json();

        if (empty($authResponse)) {
            return false;
        }

        return [
            'token_type'    => $authResponse['token_type'],
            'expires_in'    => $authResponse['expires_in'],
            'token'         => $authResponse['access_token'],
            'refresh_token' => $authResponse['refresh_token'],
        ];
    }

    /**
     * @param string $email
     * @param string $password
     *
     * @return bool|array
     * @throws ConnectionException
     */
    private function loginAttempt(string $email, string $password): bool|array
    {
        if (!(Auth::attempt(['email' => $email, 'password' => $password]))) {
            return false;
        }

        $authUser = Auth::user();

        $tokens = $authUser->tokens; // Collection of Passport tokens
        foreach ($tokens as $token) {
            $token->revoke();
            RefreshToken::where('access_token_id', $token->id)->update(['revoked' => true]);
        }

        $response = Http::withHeaders([
            'Host' => config('oauth.apiHost'),
        ])->asForm()->post(config('oauth.apiUrl') . '/oauth/token', [
            'grant_type'    => 'password',
            'client_id'     => config('oauth.clientId'),
            'client_secret' => config('oauth.clientSecret'),
            'username'      => $email,
            'password'      => $password,
            'scope'         => '',
        ]);

        $authResponse = $response->json();

        if (empty($authResponse)) {
            return [];
        }

        return [
            'email'         => $authUser->email,
            'token_type'    => $authResponse['token_type'],
            'expires_in'    => $authResponse['expires_in'],
            'token'         => $authResponse['access_token'],
            'refresh_token' => $authResponse['refresh_token'],
        ];
    }
}
