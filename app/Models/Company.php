<?php

namespace App\Models;

use App\Constants\Constants;
use App\Relationships\FileRelationship;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory, FileRelationship, HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'owner_name',
        'ph_no',
        'email',
        'address',
        'address_number',
        'tag_line',
        'domain',
        'status',
    ];

    public function logo()
    {
        return $this->fileUrl(Constants::LOGOTYPE);
    }

    public function stamp()
    {
        return $this->fileUrl(Constants::STAMP);
    }

    public function employee()
    {
        return $this->hasMany(User::class, 'company_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function booking()
    {
        return $this->hasMany(Booking::class, 'company_id');
    }

    public function visit()
    {
        return $this->hasMany(OnsiteVisit::class, 'company_id');
    }

    public function terms()
    {
        return $this->hasOne(CompanyPolicy::class);
    }
    public function policies()
    {
        return $this->hasMany(CompanyPolicy::class, 'company_id');
    }
}
