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
        Schema::create('publication_blocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('publication_id')
                ->nullable()
                ->references('id')
                ->on('publications')
                ->nullOnDelete();

            // $table->enum('type', [
            //     'title',
            //     'text',
            //     'list'
            // ]);

            $table->string('type');

            $table->longText('contenu')->nullable();

            $table->integer('ordre')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publication_blocks');
    }
};
