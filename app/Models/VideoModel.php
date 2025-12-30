<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Request;

class VideoModel extends Model
{
    use HasFactory;

    protected $table = 'video';

    static public function getSingle($id)
    {
        return self::find($id);
    }

    static public function getRecord()
    {
        $return = self::select('video.*', 'users.name as created_name')
                      ->leftJoin('users', 'users.id', '=', 'video.created_by');

        if (!empty(Request::get('title'))) {
            $return = $return->where('video.title', 'like', '%' . Request::get('title') . '%');
        }

        if (!empty(Request::get('date'))) {
            $return = $return->whereDate('video.created_at', '=', Request::get('date'));
        }

        return $return->orderBy('video.id', 'desc')->paginate(20);
    }

    static public function getVideos()
    {
        return self::orderBy('id', 'desc')->get();
    }

    static public function getTotalVideos()
    {
        return self::count();
    }

    public static function getFrontVideos()
    {
        return self::orderBy('created_at', 'desc')
                    ->take(3)
                    ->get();
    }
}
