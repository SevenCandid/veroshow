<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $fillable = ['user_id', 'plan_id', 'provider', 'reference', 'status', 'amount_minor', 'currency', 'metadata', 'paid_at'];
    protected $casts = ['metadata' => 'array', 'paid_at' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }
}
