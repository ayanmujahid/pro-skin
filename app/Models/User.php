<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;

class User extends Authenticatable implements CanResetPasswordContract
{
    use HasApiTokens, HasFactory, Notifiable, CanResetPasswordTrait;
     const ROLE_PROFESSIONAL = 1;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'role_id',
        'verified_status',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function professionalProfile()
    {
        return $this->hasOne(ProfessionalProfile::class);
    }

    public function professionalRejections()
    {
        return $this->hasMany(ProfessionalRejection::class);
    }

    public function latestProfessionalRejection()
    {
        return $this->hasOne(ProfessionalRejection::class)->latestOfMany();
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }
    public function sharedCarts()
    {
        return $this->hasMany(SharedCart::class, 'professional_id');
    }

    public function pointsTransactions()
    {
        return $this->hasMany(PointsTransaction::class, 'professional_id');
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isProfessional()
{
    return $this->role_id === self::ROLE_PROFESSIONAL;
}


}
