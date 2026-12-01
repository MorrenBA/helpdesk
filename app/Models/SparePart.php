<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SparePart extends Model
{
    use HasFactory;

    protected $fillable = ['sub_item_id', 'name', 'stock', 'is_active'];

    protected $casts = [
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function subItem(): BelongsTo
    {
        return $this->belongsTo(SubItem::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(SparePartRequest::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
