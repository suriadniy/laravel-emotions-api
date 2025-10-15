<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    const TYPE_MANAGER = 'manager';
    const TYPE_USER = 'user';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'uid',
        'type',
        'language',
        'country',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * @return string
     */
    public static function generateUnique16DigitNumber(): string
    {
        // Use 6 digits from current date: yymmdd
        $datePart = (new DateTime())->format('ymd'); // e.g., "250715"

        // Generate 10-digit random number (padded if needed)
        $randomPart = str_pad(strval(mt_rand(0, 9999999999)), 10, '0', STR_PAD_LEFT);

        // Combine and shuffle slightly to avoid predictability (optional)
        return $datePart . $randomPart;
    }

    /**
     * @return string
     */
    public function getLocale(): string
    {
        return $this->language ?? 'en';
    }
}
