<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Catalogue extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['business_profile_id','user_id','name','type','slug','description','cover_image_path','logo_override_path','whatsapp_number_override','publication_status','published_at','display_order'];
    protected function casts(): array { return ['published_at' => 'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function businessProfile(): BelongsTo { return $this->belongsTo(BusinessProfile::class); }
    public function categories(): HasMany { return $this->hasMany(Category::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
}
