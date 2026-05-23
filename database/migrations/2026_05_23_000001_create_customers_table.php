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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nik')->unique();
            $table->string('phone');
            $table->text('address');
            $table->string('ktp_image')->nullable();
            $table->string('sim_image')->nullable();
            $table->boolean('is_blacklisted')->default(false);
            $table->integer('late_count')->default(0);
            $table->enum('rating', ['baik', 'normal', 'risiko tinggi'])->default('normal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
