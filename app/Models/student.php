<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $table = 'table_student';
    protected $fillable = ['nis', 'nama', 'kelas', 'jenis_kelamin', 'status'];
}
