<?php

namespace App\Models;

use App\Constants\Constants;
use App\Helpers\DateFormatHelper;
use App\Models\Scopes\RoleBasedScope;
use App\Scopes\CreatedByScope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory, HasUuids;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            CreatedByScope::setCreatedBy($model);
        });
        static::addGlobalScope(new RoleBasedScope);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['booking_id', 'date', 'note', 'time', 'status', 'user_id','represantative'];
    public function getDateAttribute()
    {
        return DateFormatHelper::format($this->attributes['date']);
    }
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getCreatedAttribute()
    {
        return $this->user ? $this->user->name : 'Not Assigned';
    }

    public function getRepresantativeAttribute(){
        $value = $this->attributes['represantative'];
        return is_string($value) ? json_decode($value, true) ?? [] : (array) $value;
    }

    public function getRepresantativeNameAttribute(){
        $repIds = $this->represantative;

        $representatives = $this->user->whereIn('id', $repIds)->pluck('name');

        if(count($representatives) == 0){
            return 'Not assigned';
        }

        return $representatives->implode(', ');
    }
}
