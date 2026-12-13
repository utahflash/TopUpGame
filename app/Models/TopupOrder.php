<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopupOrder extends Model
{
    protected $fillable = [
        'user_id',
        'order_code',
        'game_id',
        'topup_package_id',
        'game_user_id',
        'game_server_id',
        'package_name',
        'quantity',
        'total_price',
        'status',
        'payment_status',
        'stock_reserved',
        'midtrans_snap_token',
        'midtrans_transaction_id',
        'midtrans_payment_type',
    ];

    protected function casts(): array
    {
        return [
            'stock_reserved' => 'boolean',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(
            TopupPackage::class,
            'topup_package_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
