<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    use HasFactory;

    public const SOURCE_LINK   = 'link';
    public const SOURCE_MANUAL = 'manual_code';

    protected $fillable = [
        'referrer_user_id',
        'referred_user_id',
        'referral_code',
        'source',
        'ip',
        'user_agent',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_user_id');
    }

    public function referred()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }
}
