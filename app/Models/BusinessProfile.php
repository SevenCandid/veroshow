<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessProfile extends Model
{
    use HasFactory;

    protected $fillable = ['business_name', 'business_description', 'logo_path', 'phone', 'whatsapp_number', 'email', 'address', 'city', 'region', 'social_links'];

    protected function casts(): array
    {
        return ['social_links' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function catalogues(): HasMany { return $this->hasMany(Catalogue::class); }
}
