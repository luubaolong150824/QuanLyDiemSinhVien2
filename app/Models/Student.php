<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
    'ma_sv','ten_sv','lop','ngay_sinh','email'
];
}