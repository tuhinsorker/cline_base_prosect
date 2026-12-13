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
        if (!Schema::hasTable('sms_configs')) {
            Schema::create('sms_configs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('api_key');
                $table->string('sender_id')->nullable();
                $table->string('type')->default('text');
                $table->string('label')->default('transactional');
                $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('sms_configs');
    }
};
