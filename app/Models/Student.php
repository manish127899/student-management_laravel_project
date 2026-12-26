<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    public const CLASSES = ['1','2','3','4','5','6','7','8','9','10','11','12'];
    public const SECTIONS = ['A','B','C','D'];
    public const STATUSES = ['Active','Inactive','Transferred','Passed Out'];

    protected $fillable = [
        'admission_number', 'name', 'class', 'section', 'date_of_birth',
        'guardian_name', 'guardian_contact', 'status', 'photo',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];
}