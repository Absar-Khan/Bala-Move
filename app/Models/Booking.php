<?php

namespace App\Models;

use App\Helper\DateFormat;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company_id',
        'job_no',
        'name',
        'email',
        'mobile_number',
        'whatsaap',
        'from',
        'to',
        'service_type',
        'status',
        'stage',
    ];

    protected $casts = [
        'service_type' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->job_no = 'JOB-' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        });
    }

    public function getCreatedDateAttribute()
    {
        return DateFormat::format($this->attributes['created_at']);
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function tab2()
    {
        return $this->hasOne(Tab2::class, 'booking_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
