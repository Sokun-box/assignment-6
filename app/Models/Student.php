<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'age',
        'department_id',
        'image'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
