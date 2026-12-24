<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 150)->nullable()->index();
            $table->string('category', 60)->default('Teman');
            $table->string('phone', 30)->nullable();
            $table->unsignedTinyInteger('max_pax')->nullable();
            $table->timestamp('invitation_sent_at')->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
