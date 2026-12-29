<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Real file storage for audio CDs (and file-size metadata for PDFs).
     * Existing hard-copy / PDF / CD rows are untouched: every new column is nullable.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('audio_path')->nullable()->after('pdf_name');   // private storage path
            $table->string('audio_name')->nullable()->after('audio_path'); // original filename
            $table->string('audio_mime', 80)->nullable()->after('audio_name');
            $table->unsignedBigInteger('audio_size')->nullable()->after('audio_mime'); // bytes
            $table->unsignedBigInteger('pdf_size')->nullable()->after('audio_size');  // bytes
            $table->index('format');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['format']);
            $table->dropColumn(['audio_path', 'audio_name', 'audio_mime', 'audio_size', 'pdf_size']);
        });
    }
};
