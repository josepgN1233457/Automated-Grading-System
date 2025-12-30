<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rubric extends Model
{
    protected $fillable = ['subject_id', 'name', 'total_marks'];

    public function items()
    {
        return $this->hasMany(RubricItem::class)->orderBy('order');
    }
}
