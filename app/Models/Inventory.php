<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Inventory extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'inventory';

    protected $fillable = [
        'name',
        'sku',
        'description',
        'price',
        'stock',
        'low_stock_threshold',
        'images',
        'is_active',
        'archived_at',
        'created_by',
        'updated_by',
        'archived_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'images' => 'array',
        'is_active' => 'boolean',
        'archived_at' => 'timestamp',
    ];

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function archivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'archived_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'low_stock_threshold');
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'out_of_stock';
        }

        if ($this->is_low_stock) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function getStockStatusColorAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => 'danger',
            'low_stock' => 'warning',
            'in_stock' => 'success',
            default => 'secondary',
        };
    }

    public function archive(User $archivedBy): void
    {
        $this->update([
            'archived_at' => now(),
            'archived_by' => $archivedBy->id,
            'is_active' => false,
        ]);
        
        \App\Models\ActivityLog::record(
            action: 'archived',
            description: 'Archived Inventory Item: ' . $this->name,
            subject: $this,
            causer: $archivedBy,
            properties: ['archived_by' => $archivedBy->name]
        );
    }

    public function restore(): void
    {
        $this->update([
            'archived_at' => null,
            'archived_by' => null,
            'is_active' => true,
        ]);
        
        $user = auth()->user();
        \App\Models\ActivityLog::record(
            action: 'restored',
            description: 'Restored Inventory Item: ' . $this->name,
            subject: $this,
            causer: $user,
            properties: []
        );
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(150)
            ->height(150)
            ->sharpen(10);

        $this->addMediaConversion('preview')
            ->width(500)
            ->height(500)
            ->optimize();
    }

    public function adjustStock(int $quantity, string $type, ?string $reference_type = null, ?int $reference_id = null, ?string $notes = null, ?User $user = null): StockMovement
    {
        $oldStock = $this->stock;
        $newStock = $type === 'in' ? $oldStock + $quantity : $oldStock - $quantity;

        $this->update(['stock' => max(0, $newStock)]);

        return $this->stockMovements()->create([
            'type' => $type,
            'quantity' => abs($quantity),
            'old_stock' => $oldStock,
            'new_stock' => $this->fresh()->stock,
            'reference_type' => $reference_type,
            'reference_id' => $reference_id,
            'notes' => $notes,
            'created_by' => $user?->id,
        ]);
    }
}
