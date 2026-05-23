<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseIntentBatch extends Model
{
    protected $fillable = [
        'batch_number',
        'bom_header_id',
        'project_id',
        'intent_count',
    ];

    public function bomHeader(): BelongsTo
    {
        return $this->belongsTo(BomHeader::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function intents(): HasMany
    {
        return $this->hasMany(PurchaseIntent::class);
    }
}
