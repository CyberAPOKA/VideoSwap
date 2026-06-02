<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_job_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('video_job_id')->constrained()->cascadeOnDelete();

            $table->string('type');
            $table->string('path');
            $table->string('disk')->default('local');
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['video_job_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_job_files');
    }
};

