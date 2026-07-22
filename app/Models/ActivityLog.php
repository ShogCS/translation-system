<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'log_id';
    public $timestamps = false;

    protected $fillable = [
        'employee_id',
        'request_id',
        'action',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(UserRole::class, 'employee_id', 'employee_id');
    }

    public function request()
    {
        return $this->belongsTo(TranslationRequest::class, 'request_id', 'request_id');
    }
}