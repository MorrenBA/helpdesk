<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'category_id',
        'sub_item_id',
        'brand_id',
        'location_id',
        'user_asset_id',
        'asset_name',
        'asset_identifier',
        'damaged_spare_part_id',
        'damaged_part_name',
        'assigned_to',
        'assigned_at',
        'response_due_at',
        'timeout_count',
        'last_timeout_at',
        'subject',
        'description',
        'status',
        'attachment',
        'resolved_at',
        'started_at',
        'proof_attachment',
        'waiting_approval',
        'rejection_reason',
        'rejected_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'started_at' => 'datetime',
            'assigned_at' => 'datetime',
            'response_due_at' => 'datetime',
            'last_timeout_at' => 'datetime',
            'timeout_count' => 'integer',
            'waiting_approval' => 'boolean',
            'rejected_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            if ($ticket->ticket_number) {
                return;
            }

            $ticket->ticket_number = static::nextTicketNumber();
        });
    }

    public static function nextTicketNumber(): string
    {
        return DB::transaction(function () {
            $year = (int) now()->format('Y');

            TicketSequence::insertOrIgnore(['year' => $year, 'last_number' => 0]);

            $sequence = TicketSequence::where('year', $year)->lockForUpdate()->first();
            $sequence->last_number += 1;
            $sequence->save();

            return 'TCK-'.$year.'-'.str_pad($sequence->last_number, 4, '0', STR_PAD_LEFT);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

    public function asset(): BelongsTo
    {
        return $this->belongsTo(UserAsset::class, 'user_asset_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class)->orderBy('created_at');
    }

    public function sparePartRequests(): HasMany
    {
        return $this->hasMany(SparePartRequest::class)->latest();
    }

    public function pendingSparePartRequest(): HasOne
    {
        return $this->hasOne(SparePartRequest::class)
            ->where('status', SparePartRequest::STATUS_PENDING)
            ->latest();
    }

    public function approvedSparePartRequest(): HasOne
    {
        return $this->hasOne(SparePartRequest::class)
            ->where('status', SparePartRequest::STATUS_APPROVED)
            ->latest();
    }

    public function requiresSparePart(): bool
    {
        return $this->damaged_spare_part_id !== null;
    }

    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeOrderByUrgency($query)
    {
        // Pakai CASE (bukan FIELD) agar kompatibel MySQL & SQLite (test :memory:).
        return $query
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'rejected' THEN 1 WHEN 'on_progress' THEN 2 WHEN 'done' THEN 3 ELSE 4 END")
            ->orderByDesc('created_at');
    }
}
