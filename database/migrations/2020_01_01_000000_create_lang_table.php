<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('lang')) {
            Schema::create('lang', function (Blueprint $table) {
                $table->integer('id')->primary();
                $table->string('name', 64);
                $table->string('short_code', 256)->nullable();
                $table->string('value', 64);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lang');
    }
};
