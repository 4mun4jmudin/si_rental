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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['bensin', 'servis', 'pajak', 'gaji', 'cuci kendaraan', 'parkir', 'lain-lain'])->default('lain-lain');
            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->string('description');
            $table->unsignedBigInteger('reference_id')->nullable(); // misal ke service_id, dll
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
