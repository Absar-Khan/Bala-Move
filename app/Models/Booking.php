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
        'reminder_date',
        'reminder_note',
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

    public function getServicesAttribute()
    {
        return is_array($this->services_type) ? implode(', ', $this->services_type) : 'No service selected';
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function tab2()
    {
        return $this->hasOne(Tab2::class, 'booking_id');
    }

    public function tab3()
    {
        return $this->hasOne(Tab3::class, 'booking_id');
    }

    public function tab4()
    {
        return $this->hasOne(Tab4::class, 'booking_id');
    }

    public function tab5()
    {
        return $this->hasOne(Tab5::class, 'booking_id');
    }

    public function tab6()
    {
        return $this->hasOne(Tab6::class, 'booking_id');
    }

    public function tab7()
    {
        return $this->hasOne(Tab7::class, 'booking_id');
    }

    public function tab8()
    {
        return $this->hasOne(Tab8::class, 'booking_id');
    }

    public function tab9()
    {
        return $this->hasOne(Tab9::class, 'booking_id');
    }

    public function tab10()
    {
        return $this->hasOne(Tab10::class, 'booking_id');
    }
    public function furnituresofa()
    {
        return $this->hasOne(FurnitureSofa::class, 'booking_id');
    }

    public function reminder()
    {
        return $this->hasMany(Reminder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function representative()
    {
        return $this->belongsTo(User::class, 'representative_id');
    }

    public function representative_name()
    {
        if (is_null($this->representative)) {
            $data = "Not Assigned Yet";
        } else {
            $data = $this->representative->name;
        }

        return $data;
    }

    public function review()
    {
        return $this->hasMany(Reviews::class);
    }
}
