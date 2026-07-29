<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory,HasApiTokens, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'username',
        'email',
        'password',
        'otp_code',
        'otp_expired_at',
        'email_verified_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp_code'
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
            'otp_expired_at' => 'datetime'
        ];
    }

    protected $cast =[
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function role(){
        return $this->belongsTo(Roles::class);
    }

    public function orders(){
        return $this->hasMany(Orders::class);
    }

    public function stockins(){
        return $this->hasMany(Stock_ins::class);
    }

    public function stockout(){
        return $this->hasMany(Stock_out::class);
    }

    public function activitylogs(){
        return $this->hasMany(Activity_logs::class);
    }

    public function createdInventories(){
        return $this->hasMany(Inventories::class, 'created_by');
    }

    public function updateInventories(){
        return $this->hasMany(Inventories::class, 'update_by');
    }
}
