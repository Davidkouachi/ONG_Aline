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
        Schema::create('message_clients', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->unique()->index();
            $table->string('nom')->index();
            $table->string('contact')->index();
            $table->string('email')->index()->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_clients');
    }
};
