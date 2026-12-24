<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('rsvp_id')->nullable()->constrained('rsvps')->nullOnDelete();
            $table->string('name', 120);
            $table->string('attendance_status', 20)->nullable(); // hadir | tidak_hadir | ragu
            $table->text('message');
            $table->boolean('is_approved')->default(true);
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();

            $table->index(['is_approved', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishes');
    }
};
