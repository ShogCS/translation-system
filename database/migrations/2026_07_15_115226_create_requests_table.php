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
        Schema::create('requests', function (Blueprint $table) {
    $table->id('request_id');
    $table->string('employee_id', 20);
    $table->foreign('employee_id')->references('employee_id')->on('user_roles');

    $table->string('EmployeeName', 100)->nullable();
    $table->string('EmployeeEmail', 100)->nullable();

    $table->string('Submited_by', 20);
    $table->foreign('Submited_by')->references('employee_id')->on('user_roles');

    $table->foreignId('status_id');
    $table->foreign('status_id')->references('status_id')->on('request_status_lookup');

    $table->foreignId('source_lang_id');
    $table->foreign('source_lang_id')->references('lang_id')->on('document_lang');

    $table->foreignId('target_lang_id');
    $table->foreign('target_lang_id')->references('lang_id')->on('document_lang');

    $table->string('original_file_path', 255);
    $table->string('file_extension', 10);
    $table->decimal('file_size_mb', 5, 2);

    $table->string('translated_file_path', 255)->nullable();

    $table->string('Translated_by', 20)->nullable();
    $table->foreign('Translated_by')->references('employee_id')->on('user_roles');

    $table->boolean('Is_approved')->nullable();
    $table->text('ManagerNote')->nullable();

    $table->string('Manager_id', 20)->nullable();
    $table->foreign('Manager_id')->references('employee_id')->on('user_roles');

    $table->timestamp('Action_Date')->nullable();
    $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
