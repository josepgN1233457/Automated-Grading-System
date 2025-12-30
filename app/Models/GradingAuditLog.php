<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradingAuditLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'homework_submit_id',
        'action',
        'before_score',
        'after_score',
        'changed_by',
        'reason'
    ];
}
