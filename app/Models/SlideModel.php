<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Request;

class SlideModel extends Model
{
    use HasFactory;

    protected $table = 'slides';

    static public function getSingle($id)
    {
        return self::find($id);
    }

    static public function getRecord()
    {
        $return = self::select('slides.*', 'users.name as created_name')
                      ->leftJoin('users', 'users.id', '=', 'slides.created_by');

        if (!empty(Request::get('name'))) {
            $return = $return->where('slides.name', 'like', '%' . Request::get('name') . '%');
        }

        if (!empty(Request::get('date'))) {
            $return = $return->whereDate('slides.created_at', '=', Request::get('date'));
        }

        return $return->orderBy('slides.id', 'asc')->paginate(5);
    }

    static public function getSlides()
    {
        return self::orderBy('id', 'asc')->get();
    }

    static public function getTotalSlides()
    {
        return self::count();
    }
}
