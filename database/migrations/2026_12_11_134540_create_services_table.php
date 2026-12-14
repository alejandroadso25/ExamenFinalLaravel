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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->date('fecha');

            $table->unsignedBigInteger('soldier_id');
            $table->unsignedBigInteger('cuartel_id');

            $table->foreign('soldier_id')->references('id')
            ->on('soldiers')->onDelete('cascade');

            $table->foreign('cuartel_id')->references('id')
            ->on('cuartels')->onDelete('cascade');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};