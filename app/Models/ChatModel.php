<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Carbon\Carbon;
use Request;
use Illuminate\Support\Facades\DB;
use Auth;


class ChatModel extends Model
{
    use HasFactory;
    protected $table = 'chat';

    static public function getChat($receiver_id, $sender_id)
    {
        $query = self::select('chat.*')
            ->where(function($q) use ($receiver_id, $sender_id) {
                $q->where('receiver_id', $sender_id)
                ->where('sender_id', $receiver_id)
                ->where('status', '!=', '-1');
            })
            ->orWhere(function($q) use ($receiver_id, $sender_id) {
                $q->where('receiver_id', $receiver_id)
                ->where('sender_id', $sender_id);
            })
            ->where('message', '!=', '')
            ->orderBy('id', 'desc')
            ->get();

        return $query;
    }

    static public function getAllChatUserCount()
    {
        $user_id = Auth::user()->id;

        $return = self::select('chat.id')
            ->join('users as sender', 'sender.id', '=', 'chat.sender_id')
            ->join('users as receiver', 'receiver.id', '=', 'chat.receiver_id')
            ->where(function($query) use ($user_id) {
                $query->where('chat.sender_id', $user_id)
                    ->orWhere('chat.receiver_id', $user_id);
            })
            ->where('chat.status', '!=', 0)
            ->count();

        return $return;
    }


    static public function getChatUser($user_id)
    {
        $getuserchat = self::select('chat.*', DB::raw("(CASE WHEN chat.sender_id = '".$user_id."'
            THEN chat.receiver_id ELSE chat.sender_id END) AS connect_user_id"))
            ->join('users as sender', 'sender.id', '=', 'chat.sender_id')
            ->join('users as receiver', 'receiver.id', '=', 'chat.receiver_id');

        if (!empty(Request::get('search'))) {

        $search = Request::get('search');

        $getuserchat = $getuserchat->where(function($query) use($search) {

            $query->where('sender.name', 'like', '%' . $search . '%')
                ->orWhere('receiver.name', 'like', '%' . $search . '%');

        });
    }


        $getuserchat = $getuserchat->whereIn('chat.id', function($query) use ($user_id) {
            $query->selectRaw('max(chat.id)')->from('chat')
                ->where('chat.status', '<>', '2')
                ->where(function($query) use($user_id) {
                    $query->where('chat.sender_id', '=', $user_id)
                        ->orWhere('chat.receiver_id', '=', $user_id);
                })
                ->where(function($query) use($user_id) {
                    $query->where('chat.sender_id', '=', $user_id)
                        ->orWhere('chat.receiver_id', '=', $user_id)
                        ->where('chat.status', '!=', '-1');
                })
                ->groupBy(DB::raw("CASE WHEN chat.sender_id = '".$user_id."' THEN chat.receiver_id
                                ELSE sender_id END"));
        })
        ->orderBy('chat.id', 'desc')
        ->get();

        $result = array();

        foreach($getuserchat as $value){

            $data = array();
            $data['id'] = $value->id;
            $data['message'] = $value->message;
            $data['created_date'] = $value->created_date;
            $data['user_id'] = $value->connect_user_id;
            $data['name'] = $value->getConnectUser->name . ' ' . $value->getConnectUser->last_name;
            $data['is_online'] = $value->getConnectUser->OnlineUser();
            $data['profile_pic'] = $value->getConnectUser->getProfileDirect();
            $data['messagecount'] = $value->CountMessage($value->connect_user_id, $user_id);

            $result[] = $data;
        }

        return $result;
    }

    public function getConnectUser()
    {
        return $this->belongsTo(User::class, 'connect_user_id');
    }

    static public function CountMessage($connect_user_id, $user_id)
    {
        return self::where('sender_id', '=', $connect_user_id)
            ->where('receiver_id', '=', $user_id)
            ->where('status', '=', 0)
            ->count();
    }

    static public function updateCount($sender_id, $receiver_id)
    {
        self::where('sender_id', '=', $receiver_id)
            ->where('receiver_id', '=', $sender_id)
            ->where('status', '=', 0)
            ->update(['status' => '1']);
    }



    public function getSender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function getReceiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function getFile()
    {
        if (!empty($this->file) && file_exists('upload/chat/' . $this->file)) {
            return url('upload/chat/' . $this->file);
        } else {
            return "";
        }
    }

}
