<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('site_title', 200)->nullable();
            $table->string('tagline', 255)->nullable();
            $table->string('logo', 255)->nullable();
            $table->string('resume_file', 255)->nullable();
            $table->string('primary_email', 200)->nullable();
            $table->string('phone', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('footer_text', 255)->nullable();
            $table->string('timezone', 50)->default('Asia/Dhaka');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};

