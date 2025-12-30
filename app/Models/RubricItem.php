<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RubricItem extends Model
{
    protected $fillable = ['rubric_id', 'key', 'title', 'max', 'order'];

    public function rubric()
    {
        return $this->belongsTo(Rubric::class);
    }
}
