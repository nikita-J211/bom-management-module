<?php

namespace App\Models;

use App\Enums\BomProcessingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BomHeader extends Model
{
    protected $fillable = [
        'project_id',
        'reference_number',
        'version',
        'original_filename',
        'stored_path',
        'format_detected',
        'processing_status',
        'total_lines',
        'processed_lines',
        'failure_reason',
        'metadata',
        'uploaded_by',
        'uploaded_at',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'uploaded_at' => 'datetime',
            'processed_at' => 'datetime',
            'processing_status' => BomProcessingStatus::class,
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function lineItems(): HasMany
    {
        return $this->hasMany(BomLineItem::class)->orderBy('line_number');
    }

    public function intentBatch(): HasOne
    {
        return $this->hasOne(PurchaseIntentBatch::class);
    }

    public function purchaseIntents(): HasMany
    {
        return $this->hasMany(PurchaseIntent::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(MaterialAllocation::class);
    }

    public function progressPercent(): int
    {
        if ($this->total_lines === 0) {
            return 0;
        }

        return (int) round(($this->processed_lines / $this->total_lines) * 100);
    }

    public function isImmutable(): bool
    {
        return in_array($this->processing_status, [
            BomProcessingStatus::Parsed,
            BomProcessingStatus::Processing,
            BomProcessingStatus::Completed,
        ], true);
    }
}
