<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    protected $fillable = [
        'name',
        'duration',
        'price',
        'description',
    ];

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }
}
