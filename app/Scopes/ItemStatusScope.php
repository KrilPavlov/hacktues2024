<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ItemStatusScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        $showStatuses = [1, 2 ,3, 4];
        $visibility = [0, 1];

        if (isB2b()) {
            $visibility = [0, 2];
        }

        $builder->published()->whereIn('visibility', $visibility)->whereIn('status', $showStatuses);
    }
}
