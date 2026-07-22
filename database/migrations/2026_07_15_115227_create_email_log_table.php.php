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
        Schema::create('email_log', function (Blueprint $table) {
    $table->id('email_id');
$table->foreignId('request_id');
$table->foreign('request_id')->references('request_id')->on('requests');
    $table->string('employee_id', 20);
    $table->string('sender', 100);
    $table->string('recipient', 100);
    $table->text('email_text');
    $table->timestamp('sent_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_log');
    }
};
