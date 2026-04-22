<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    public const STATUS_PENDING  = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_PAID     = 'paid';
    public const STATUS_REVERSED = 'reversed';

    public const ROLE_AFFILIATE = 'affiliate';
    public const ROLE_RM        = 'rm';
    public const ROLE_MANAGER   = 'manager';

    protected $fillable = [
        'order_id',
        'beneficiary_user_id',
        'beneficiary_role',
        'base_amount',
        'percentage',
        'amount',
        'status',
        'paid_at',
        'payout_ref',
        'notes',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'percentage'  => 'decimal:2',
        'amount'      => 'decimal:2',
        'paid_at'     => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function beneficiary()
    {
        return $this->belongsTo(User::class, 'beneficiary_user_id');
    }

    public function scopePending($q)  { return $q->where('status', self::STATUS_PENDING); }
    public function scopeApproved($q) { return $q->where('status', self::STATUS_APPROVED); }
    public function scopePaid($q)     { return $q->where('status', self::STATUS_PAID); }
}
