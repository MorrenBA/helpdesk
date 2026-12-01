<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserAsset extends Model
{
    use HasFactory;

    public const TYPE_HARDWARE = 'hardware';

    public const TYPE_SOFTWARE = 'software';

    public const TYPES = [
        self::TYPE_HARDWARE,
        self::TYPE_SOFTWARE,
    ];

    public const TYPE_LABELS = [
        self::TYPE_HARDWARE => 'Hardware',
        self::TYPE_SOFTWARE => 'Software',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'identifier',
        'category_id',
        'sub_item_id',
        'brand_id',
        'location_id',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'user_asset_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subItem(): BelongsTo
    {
        return $this->belongsTo(SubItem::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->type] ?? (string) $this->type;
    }

    public function identifierLabel(): string
    {
        return match ($this->type) {
            self::TYPE_SOFTWARE => 'Lisensi / Versi',
            default => 'Nomor Serial',
        };
    }

    public function displayName(): string
    {
        return $this->identifier
            ? $this->name.' ['.$this->identifier.']'
            : $this->name;
    }
}
