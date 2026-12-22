<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['catalogue_id','name','slug','description','display_order'];
    public function catalogue(): BelongsTo { return $this->belongsTo(Catalogue::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
}
