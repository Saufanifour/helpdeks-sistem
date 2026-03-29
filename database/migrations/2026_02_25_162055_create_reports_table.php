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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // Nomor ticket unik
     $table->string('ticket')->unique()->nullable();

            // Customer yang membuat laporan
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Tujuan laporan (department & division)
            $table->foreignId('department_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('division_id')
                ->constrained()
                ->cascadeOnDelete();

            // Staff yang menangani (boleh null sebelum diambil)
            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Detail laporan
            $table->string('title');
            $table->string('category');
            $table->text('description');
            $table->string('attachment')->nullable();

            // Status laporan
            $table->enum('status', ['pending', 'process', 'done', 'cancel'])
                ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
