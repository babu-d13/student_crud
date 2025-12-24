<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    
    // Table name should match the migration (plural)
    protected $table = 'students';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'course',
        'city',
    ];
}
