<?php

namespace App\Models\Scopes;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class CompanyBasedScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();

        if ($user && $user->hasRole(Constants::COMPANY)) {
            $builder->where('company_id', $user->company_id);
        }
    }
}
