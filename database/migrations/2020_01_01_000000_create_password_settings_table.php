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
        if (!Schema::hasTable('password_settings')) {
            Schema::create('password_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('uuid');
                $table->integer('min_length');
                $table->integer('max_lifetime');
                $table->string('password_complexcity');
                $table->string('password_history');
                $table->string('lock_out_duration');
                $table->string('session_idle_logout_time');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_settings');
    }
};
