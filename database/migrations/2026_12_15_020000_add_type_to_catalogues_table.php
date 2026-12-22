<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::table('catalogues', function (Blueprint $table) { $table->string('type')->default('catalogue')->after('name'); }); } public function down(): void { Schema::table('catalogues', function (Blueprint $table) { $table->dropColumn('type'); }); } };
