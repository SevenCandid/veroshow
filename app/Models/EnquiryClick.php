<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EnquiryClick extends Model { protected $fillable=['catalogue_id','product_id','source','ip_hash']; }
