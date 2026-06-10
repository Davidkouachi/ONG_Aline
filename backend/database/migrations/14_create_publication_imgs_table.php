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
        Schema::create('publication_imgs', function (Blueprint $table) {
            $table->id();

            $table->string('image')->nullable();

            $table->foreignId('publication_id')
                ->nullable()
                ->references('id')
                ->on('publications')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publication_imgs');
    }
};
