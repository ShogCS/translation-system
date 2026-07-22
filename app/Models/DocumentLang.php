<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentLang extends Model
{
    protected $table = 'document_lang';
    protected $primaryKey = 'lang_id';
    public $timestamps = false;

    protected $fillable = ['lang_name'];
}