<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranslationRequest extends Model
{
    protected $table = 'requests';
    protected $primaryKey = 'request_id';
    public $timestamps = false;

    protected $fillable = [
        'employee_id',
        'EmployeeName',
        'EmployeeEmail',
        'Submited_by',
        'status_id',
        'source_lang_id',
        'target_lang_id',
        'original_file_path',
        'original_file_name',
        'file_extension',
        'file_size_mb',
        'translated_file_path',
        'translated_file_name',
        'Translated_by',
        'Is_approved',
        'ManagerNote',
        'Manager_id',
        'Action_Date',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'Action_Date' => 'datetime',
    ];

    public function status()
    {
        return $this->belongsTo(RequestStatusLookup::class, 'status_id', 'status_id');
    }

    public function submitter()
    {
        return $this->belongsTo(UserRole::class, 'employee_id', 'employee_id');
    }

    public function sourceLang()
    {
        return $this->belongsTo(DocumentLang::class, 'source_lang_id', 'lang_id');
    }

    public function targetLang()
    {
        return $this->belongsTo(DocumentLang::class, 'target_lang_id', 'lang_id');
    }
}