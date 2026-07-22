<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestStatusLookup extends Model
{
    protected $table = 'request_status_lookup';
    protected $primaryKey = 'status_id';
    public $timestamps = false;

    protected $fillable = ['status_name'];
}