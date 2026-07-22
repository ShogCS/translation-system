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
        Schema::create('user_roles', function (Blueprint $table) {
$table->string('employee_id', 20)->primary();
$table->string('full_name', 100);
$table->string('email', 100)->unique();
$table->string('password'); 
$table->foreignId('role_id');
$table->foreign('role_id')->references('role_id')->on('user_role_lookups');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_roles');
    }
};
