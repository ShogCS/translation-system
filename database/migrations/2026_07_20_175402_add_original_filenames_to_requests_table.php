<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->string('original_file_name', 255)->nullable()->after('original_file_path');
            $table->string('translated_file_name', 255)->nullable()->after('translated_file_path');
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['original_file_name', 'translated_file_name']);
        });
    }
};