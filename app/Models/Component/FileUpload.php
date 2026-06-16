<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileUpload extends Model
{
    use HasFactory;
    protected $table = 'tb_documents';
    protected $fillable = ['id','filename', 'file_type', 'file_data', 'uploadable_type', 'uploadable_id','spo_id'];


    public function uploadable()
    {
        return $this->morphTo();
    }
}
