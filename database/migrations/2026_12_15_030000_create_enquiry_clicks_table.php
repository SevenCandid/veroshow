<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('enquiry_clicks', function (Blueprint $table) { $table->id(); $table->foreignId('catalogue_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $table->string('source')->default('whatsapp'); $table->string('ip_hash',64)->nullable(); $table->timestamps(); $table->index(['catalogue_id','product_id']); }); } public function down(): void { Schema::dropIfExists('enquiry_clicks'); } };
