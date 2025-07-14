<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('voyage_id')->constrained('voyages')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->enum('type', ['attribution', 'decrochage', 'reception_cmr'])->index();
            $table->string('original_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->integer('file_size');
            $table->timestamps();

            // Indexes for performance
            $table->index(['voyage_id', 'type']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
