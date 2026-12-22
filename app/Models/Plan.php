<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = ['name', 'slug', 'price_minor', 'currency', 'billing_interval', 'catalogue_limit', 'product_limit', 'image_limit', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
}
