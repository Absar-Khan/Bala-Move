<?php

namespace App\Models;

use App\Constants\Constants;
use App\Relationships\FileRelationship;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles, FileRelationship;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'mobile_number',
        'city',
        'city_number',
        'gst_number',
        'upinumber',
        'phone_pay_number',
        'gpay_number',
        'paytm_number',
        'bank_user_name',
        'bank_name',
        'branch',
        'ac_number',
        'ifsc_code',
        'about',
        'company_id',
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

    public function profile()
    {
        return $this->fileUrl(Constants::PROFILETYPE);
    }
    public function stamp()
    {
        return $this->fileUrl(Constants::STAMP);
    }

    public function company()
    {
        return $this->hasOne(Company::class, 'user_id');
    }

    public function getCompanyIdAttribute()
    {
        return $this->company?->id;
    }

    public function defaultvalue()
    {
        return $this->hasOne(DefaultValue::class, 'user_id');
    }
}
