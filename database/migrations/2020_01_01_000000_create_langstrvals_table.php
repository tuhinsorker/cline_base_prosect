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
        if (!Schema::hasTable('langstrvals')) {
            Schema::create('langstrvals', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('localize_id');
                $table->unsignedBigInteger('langstring_id');
                $table->string('phrase_value')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('langstrvals');
    }
};
