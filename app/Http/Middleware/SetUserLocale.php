<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class SetUserLocale
{
    /**
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // The locale passed in the request takes precedence over the locale set for the user.
        if ($locale = $request->get('locale')) {
            $locale = $this->replaceLocaleManually($locale);
            App::setLocale($locale);
        } elseif (Auth::guard('api')->check()) {
            /** @var User $user */
            $user = Auth::guard('api')->user();

            if ($user) {
                $locale = $this->replaceLocaleManually($user->getLocale());
                App::setLocale($locale);
            }
        }

        return $next($request);
    }

    /**
     * @param string $locale
     *
     * @return string
     */
    private function replaceLocaleManually(string $locale): string
    {
        if ($locale == 'ru') {
            return 'uk';
        }

        return $locale;
    }
}
