<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['sub_item_id', 'name'];

    public function subItem(): BelongsTo
    {
        return $this->belongsTo(SubItem::class);
    }
}
