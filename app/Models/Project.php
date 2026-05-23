<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'urgency',
        'default_department',
    ];

    public function bomHeaders(): HasMany
    {
        return $this->hasMany(BomHeader::class);
    }

    public function purchaseIntents(): HasMany
    {
        return $this->hasMany(PurchaseIntent::class);
    }
}
