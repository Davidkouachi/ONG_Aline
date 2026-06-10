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
        Schema::create('publication_paiements', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('publication_id')
                ->nullable()
                ->references('id')
                ->on('publications')
                ->nullOnDelete();

            $table->foreignId('paiement_id')
                ->nullable()
                ->references('id')
                ->on('mode_paiements')
                ->nullOnDelete();
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publication_paiements');
    }
};
