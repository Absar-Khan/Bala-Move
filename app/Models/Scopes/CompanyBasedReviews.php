<?php

namespace App\Models\Scopes;

use App\Constants\Constants;
use App\Helper\BookingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class CompanyBasedReviews implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();

        if ($user) {
            if ($user && $user->hasRole(Constants::COMPANY)) {
                $bookingIdArr = $user->company->booking
                    ->where('status', BookingStatus::COMPLETED->value)->pluck('id');

                $builder->whereIn('booking_id', $bookingIdArr);
            }
        }
    }
}
