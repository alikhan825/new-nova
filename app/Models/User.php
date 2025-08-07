<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Nova\Auth\Impersonatable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, Impersonatable, HasRoles;

    public const PROFESSIONS = [
        'Attorney',
        'Paralegal',
        'Case Worker'
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'profession',
        'company_name',
        'last_ip',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'authy_id',
        'country_code',
        'phone',
        'two_factor_reset_code',
        'card_brand',
        'card_last_four',
        'card_country',
        'billing_address',
        'billing_address_line_2',
        'billing_city',
        'billing_zip',
        'billing_country',
        'extra_billing_information',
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
            'trial_ends_at' => 'datetime',
            'uses_two_factor_auth' => 'boolean',
        ];
    }

    public function setPhotoUrlAttribute($value)
    {
        if ($value && !Str::startsWith($value, 'http')) {
            $value = \Storage::disk('public')->url($value);
        }

        $this->attributes['photo_url'] = $value;
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'created_by');
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function routeNotificationForTwilio()
    {
        return $this->phone;
    }
}
