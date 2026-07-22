<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->string('employee_id', 20);
            $table->foreign('employee_id')->references('employee_id')->on('user_roles');
            $table->unsignedBigInteger('request_id')->nullable();
            $table->foreign('request_id')->references('request_id')->on('requests');
            $table->string('action', 255);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};