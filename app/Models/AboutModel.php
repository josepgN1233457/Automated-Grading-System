<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutModel extends Model
{
    use HasFactory;

    protected $table = 'about';

    protected $fillable = [
        'school_name',
        'image',
        'description'
    ];

    public static function getSingle()
    {
        return self::first();
    }

    public function getImage()
    {
        if (!empty($this->image) && file_exists('upload/about/'.$this->image)) {
            return url('upload/about/'.$this->image);
        }
        return '';
    }
}
