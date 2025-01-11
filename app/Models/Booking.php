<?php

namespace App\Models;

use App\Helper\DateFormat;
use App\Helpers\DateFormatHelper;
use App\Models\Scopes\CompanyBasedScope;
use App\Scopes\CreatedByScope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Booking extends Model
{
    use HasFactory, HasUuids, Notifiable;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            CreatedByScope::bookingCreatedBy($model);
        });
        static::addGlobalScope(new CompanyBasedScope);
    }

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
        'email_sent',
        'discount',
        'crew_name',
        'vehicle_number',
        'dispatch_note',
        'address',
        'note',
    ];
    public function getCreatedDateAttribute()
    {
        return DateFormatHelper::format($this->created_at);
    }
    public function getDateAttribute()
    {
        return isset($this->attributes['date'])
        ? DateFormatHelper::format($this->attributes['date'])
        : null;
    }

    protected $casts = [
        'service_type' => 'array',
    ];

    public function getFullAddressFromAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }
    public function getCrewNameAttribute($value)
{
    $names = json_decode($value, true) ?? [];
    return implode(',', $names);
}

    public function getSizeFromAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getFloorFromAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getLiftFromAttribute($value)
    {
        return json_decode($value, true);
    }
    public function getDistanceFromAttribute($value)
    {
        return json_decode($value, true);
    }

    public function getFullAddressToAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getSizeToAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getFloorToAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getLiftToAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getDistanceToAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    // public function getCreatedDateAttribute()
    // {
    //     return DateFormat::format($this->attributes['created_at']);
    // }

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

    public function sofa()
    {
        return $this->hasOne(FurnitureSofa::class, 'booking_id');
    }

    public function bed()
    {
        return $this->hasOne(FurnitureBed::class, 'booking_id');
    }

    public function materess()
    {
        return $this->hasOne(FurnitureMateress::class, 'booking_id');
    }

    public function almirah()
    {
        return $this->hasOne(FurnitureAlmirah::class, 'booking_id');
    }

    public function chair()
    {
        return $this->hasOne(FurnitureChair::class, 'booking_id');
    }

    public function table()
    {
        return $this->hasOne(FurnitureTable::class, 'booking_id');
    }

    public function others()
    {
        return $this->hasOne(FurnitureOthers::class, 'booking_id');
    }

    public function tv()
    {
        return $this->hasOne(AppliancesTV::class, 'booking_id');
    }

    public function fridge()
    {
        return $this->hasOne(AppliancesFridge::class, 'booking_id');
    }

    public function ac()
    {
        return $this->hasOne(AppliancesAC::class, 'booking_id');
    }

    public function computer()
    {
        return $this->hasOne(AppliancesComputer::class, 'booking_id');
    }

    public function homeutility()
    {
        return $this->hasOne(AppliancesHomeUtility::class, 'booking_id');
    }

    public function bathroomutility()
    {
        return $this->hasOne(BathroomUtility::class, 'booking_id');
    }

    public function kithchenutility()
    {
        return $this->hasOne(KitchenUtility::class, 'booking_id');
    }

    public function cartoon()
    {
        return $this->hasOne(Cartoon::class, 'booking_id');
    }

    public function gunnybag()
    {
        return $this->hasOne(GunnyBag::class, 'booking_id');
    }

    public function suitcase()
    {
        return $this->hasOne(Suitcase::class, 'booking_id');
    }

    public function trunk()
    {
        return $this->hasOne(Trunk::class, 'booking_id');
    }

    public function vehicle()
    {
        return $this->hasOne(Vehicle::class, 'booking_id');
    }

    public function gym_equipment()
    {
        return $this->hasOne(GymEquipment::class, 'booking_id');
    }

    public function musical_instrument()
    {
        return $this->hasOne(MusicIntrument::class, 'booking_id');
    }

    public function plant()
    {
        return $this->hasOne(Plant::class, 'booking_id');
    }

    public function invertor()
    {
        return $this->hasOne(Invertor::class, 'booking_id');
    }

    // public function representative()
    // {
    //     return $this->belongsTo(User::class, 'representative_id');
    // }
    public function bookings_permissions()
    {
        return $this->hasOne(BookingPermission::class, 'booking_id');
    }

    public function representatives()
    {
        return $this->hasMany(Representative::class);
    }

    public function representative_name()
    {
        $names = $this->representative->map(function ($representative) {
            return $representative->user?->name;
        })->filter();
        return $names->isEmpty() ? 'Not Assigned Yet' : $names->implode(', ');
    }

    public function review()
    {
        return $this->hasMany(Reviews::class);
    }

    public function bill()
    {
        return $this->hasMany(Bill::class);
    }
    public function billinvoice()
    {
        return $this->hasMany(Bill::class);
    }

    public function moneyReceipt()
    {
        return $this->hasMany(MoneyReceipt::class);
    }
    public function bilty()
    {
        return $this->hasMany(Bilty::class);
    }
    public function lr_number()
    {
        return $this->hasOne(Bilty::class);
    }
    public function carcondition()
    {
        return $this->hasMany(CarCondition::class);
    }

    public function representative()
    {
        return $this->hasMany(Representative::class);
    }
}
