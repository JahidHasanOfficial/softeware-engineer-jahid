<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('email', 255)->unique();
            $table->string('name', 200)->nullable();
            $table->boolean('is_confirmed')->default(false);
            $table->timestamp('subscribed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};

