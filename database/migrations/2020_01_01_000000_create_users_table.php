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
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('uuid');
                $table->string('google_id', 250)->nullable();
                $table->string('country', 10)->nullable();
                $table->tinyInteger('is_verified')->nullable()->default(0);
                $table->unsignedBigInteger('user_type_id');
                $table->string('full_name')->nullable();
                $table->string('user_name')->nullable();
                $table->string('contact', 12)->nullable();
                $table->string('profile_image')->nullable();
                $table->string('cover_image')->nullable();
                $table->string('email')->nullable()->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->string('attempt')->nullable();
                $table->string('recovery_code')->nullable();
                $table->boolean('is_active')->default(true);
                $table->string('referal_code', 250)->nullable();
                $table->boolean('self')->default(false);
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
        Schema::dropIfExists('users');
    }
};
