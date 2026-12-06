<?php

namespace App\Models;

use App\Enums\CoupaOrderStatus;
use Database\Factories\CoupaOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'punchout_session_id',
    'punchout_connection_id',
    'order_id',
    'requisition_id',
    'payload_id',
    'deployment_mode',
    'order_date',
    'type',
    'status',
    'currency',
    'total',
    'shipping_amount',
    'payment_terms_days',
    'end_user_name',
    'end_user_email',
    'header_extrinsics',
    'customer_reference',
    'ship_to',
    'bill_to',
    'raw_request',
])]
class CoupaOrder extends Model
{
    /** @use HasFactory<CoupaOrderFactory> */
    use HasFactory;

    protected $attributes = [
        'type' => 'new',
        'status' => 'received',
        'currency' => 'IDR',
        'total' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => CoupaOrderStatus::class,
            'order_date' => 'datetime',
            'total' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'payment_terms_days' => 'integer',
            'header_extrinsics' => 'array',
            'ship_to' => 'array',
            'bill_to' => 'array',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(PunchoutSession::class, 'punchout_session_id');
    }

    public function connection(): BelongsTo
    {
        return $this->belongsTo(PunchoutConnection::class, 'punchout_connection_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(CoupaOrderLine::class)->orderBy('line_number');
    }

    public function shipNotices(): HasMany
    {
        return $this->hasMany(CoupaShipNotice::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(CoupaInvoice::class);
    }

    /**
     * Scope a query to only include orders in the given status.
     */
    public function scopeWithStatus(Builder $query, CoupaOrderStatus $status): Builder
    {
        return $query->where('status', $status);
    }
}
