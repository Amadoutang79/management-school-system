<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
     protected $fillable = ['name', 'code'];

    public function grade()
    {
        return $this->hasMany(Classroom::class);
    }
}

