<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['catalogue_id','category_id','name','slug','short_description','description','price_minor','currency','availability_status','visibility_status','display_order'];
    protected function casts(): array { return ['price_minor' => 'integer']; }
    public function catalogue(): BelongsTo { return $this->belongsTo(Catalogue::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class)->orderBy('display_order'); }
}
