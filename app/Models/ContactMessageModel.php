<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Request;

class ContactMessageModel extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'class_id',
        'message',
        'status',
    ];

    // Helper
    public function getStatusText()
    {
        return $this->status == 1 ? 'Resolved' : 'Pending';
    }

     static public function getRecord()
    {
        $return = self::select(
                'contact_messages.*',
                'class.name as class_name'
            )
            ->leftJoin('class', 'class.id', '=', 'contact_messages.class_id');

        if (!empty(Request::get('name'))) {
            $return = $return->where('contact_messages.name', 'like', '%' . Request::get('name') . '%');
        }

        if (!empty(Request::get('email'))) {
            $return = $return->where('contact_messages.email', 'like', '%' . Request::get('email') . '%');
        }

        if (Request::has('status') && Request::get('status') !== '') {
            $return = $return->where('contact_messages.status', Request::get('status'));
        }

        if (!empty(Request::get('date'))) {
            $return = $return->whereDate('contact_messages.created_at', Request::get('date'));
        }

        $return = $return->orderBy('contact_messages.id', 'desc')
                         ->paginate(10);

        return $return;
    }

}
