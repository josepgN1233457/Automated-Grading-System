<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\NoticeBoardModel;
use App\Models\NoticeBoardMessageModel;
use App\Mail\SendEmailUserMail;
use App\Models\SettingModel;
use Str;
use Mail;
use Auth;

class CommunicateController extends Controller
{
    public function SendEmail(Request $request)
    {
        $data['header_title'] = 'Send Email';
        return view('admin.communicate.send_email',$data);
    }

    public function SearchUser(Request $request)
    {
        $json = array();
        if (!empty($request->search)) {
            $getUser = User::SearchUser($request->search);
            foreach ($getUser as $value) {
                $type = '';
                if ($value->user_type == 1) {
                    $type = 'Admin';
                } elseif ($value->user_type == 2) {
                    $type = 'Teacher';
                } elseif ($value->user_type == 3) {
                    $type = 'Student';
                } elseif ($value->user_type == 4) {
                    $type = 'Parent';
                }

                $name = $value->name . ' ' . $value->last_name . '-' . $type;
                $json[] = ['id' => $value->id, 'text' => $name];
            }
        }

       echo json_encode($json);
    }

    public function SendEmailUser(Request $request)
    {
        // validate (optional but recommended)
        $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'event_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'table_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // upload images
        $eventImage = null;
        $tableImage = null;

        if ($request->hasFile('event_image')) {
            $ext = $request->file('event_image')->getClientOriginalExtension();
            $eventImage = date('Ymdhis') . '_event.' . $ext;
            $request->file('event_image')->move('upload/email/', $eventImage);
        }

        if ($request->hasFile('table_image')) {
            $ext = $request->file('table_image')->getClientOriginalExtension();
            $tableImage = date('Ymdhis') . '_table.' . $ext;
            $request->file('table_image')->move('upload/email/', $tableImage);
        }

        // SEND TO SINGLE USER
        if (!empty($request->user_id)) {
            $user = User::getSingle($request->user_id);
            $user->send_subject = $request->subject;
            $user->send_message = $request->message;
            $user->event_image = $eventImage;
            $user->table_image = $tableImage;

            Mail::to($user->email)->send(new SendEmailUserMail($user));
        }

        // SEND TO GROUP
        if (!empty($request->message_to)) {
            foreach ($request->message_to as $user_type) {
                $getUser = User::getUser($user_type);
                foreach ($getUser as $user) {
                    $user->send_subject = $request->subject;
                    $user->send_message = $request->message;
                    $user->event_image = $eventImage;
                    $user->table_image = $tableImage;

                    Mail::to($user->email)->send(new SendEmailUserMail($user));
                }
            }
        }

        return redirect()->back()->with('success', 'Email successfully sent.');
    }

    //Notice Board
    public function NoticeBoard(Request $request)
    {
        $data['getRecord'] = NoticeBoardModel::getRecord();
        $data['header_title'] = 'Notice Board';
        return view('admin.communicate.noticeboard.list',$data);
    }

    public function AddNoticeBoard(Request $request)
    {
        $data['header_title'] = 'Add New Notice Board';
        return view('admin.communicate.noticeboard.add',$data);
    }

    public function InsertNoticeBoard(Request $request)
    {
        $save = new NoticeBoardModel;
        $save->title = $request->title;
        $save->notice_date = $request->notice_date;
        $save->publish_date = $request->publish_date;
        $save->message = $request->message;
        $save->created_by = Auth::user()->id;

        // EVENT IMAGE
        if (!empty($request->file('event_image'))) {
            $ext = $request->file('event_image')->getClientOriginalExtension();
            $file = $request->file('event_image');
            $randomStr = date('Ymdhis') . Str::random(30);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/noticeboard/', $filename);

            $save->event_image = $filename;
        }

        // TABLE IMAGE
        if (!empty($request->file('table_image'))) {
            $ext = $request->file('table_image')->getClientOriginalExtension();
            $file = $request->file('table_image');
            $randomStr = date('Ymdhis') . Str::random(30);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/noticeboard/', $filename);

            $save->table_image = $filename;
        }

        $save->save();

        if (!empty($request->message_to)) {
            foreach ($request->message_to as $message_to) {
                $msg = new NoticeBoardMessageModel;
                $msg->notice_board_id = $save->id;
                $msg->message_to = $message_to;
                $msg->save();
            }
        }

        return redirect('admin/communicate/notice_board')
            ->with('success', 'Notice Board successfully created.');
    }

    public function EditNoticeBoard($id, Request $request)
    {
        $data['getRecord'] = NoticeBoardModel::getSingle($id);
        $data['header_title'] = 'Edit Notice Board';
        return view('admin.communicate.noticeboard.edit',$data);
    }

        public function UpdateNoticeBoard($id, Request $request)
        {
            $save = NoticeBoardModel::getSingle($id);

            $save->title = $request->title;
            $save->notice_date = $request->notice_date;
            $save->publish_date = !empty($request->publish_date)
                ? $request->publish_date
                : date('Y-m-d');

            $save->message = $request->message;

            // EVENT IMAGE
            if (!empty($request->file('event_image'))) {
                if (!empty($save->event_image) && file_exists('upload/noticeboard/'.$save->event_image)) {
                    unlink('upload/noticeboard/'.$save->event_image);
                }

                $ext = $request->file('event_image')->getClientOriginalExtension();
                $file = $request->file('event_image');
                $randomStr = date('Ymdhis') . Str::random(30);
                $filename = strtolower($randomStr) . '.' . $ext;
                $file->move('upload/noticeboard/', $filename);

                $save->event_image = $filename;
            }

            // TABLE IMAGE
            if (!empty($request->file('table_image'))) {
                if (!empty($save->table_image) && file_exists('upload/noticeboard/'.$save->table_image)) {
                    unlink('upload/noticeboard/'.$save->table_image);
                }

                $ext = $request->file('table_image')->getClientOriginalExtension();
                $file = $request->file('table_image');
                $randomStr = date('Ymdhis') . Str::random(30);
                $filename = strtolower($randomStr) . '.' . $ext;
                $file->move('upload/noticeboard/', $filename);

                $save->table_image = $filename;
            }

            $save->save();

            NoticeBoardMessageModel::DeleteRecord($id);

            if (!empty($request->message_to)) {
                foreach ($request->message_to as $message_to) {
                    $msg = new NoticeBoardMessageModel;
                    $msg->notice_board_id = $save->id;
                    $msg->message_to = $message_to;
                    $msg->save();
                }
            }

            return redirect('admin/communicate/notice_board')->with('success', 'Notice Board successfully updated.');
        }


    public function DeleteNoticeBoard($id, Request $request)
    {
        $save = NoticeBoardModel::getSingle($id);
        $save->delete();

        NoticeBoardMessageModel::DeleteRecord($id);

        return redirect('admin/communicate/notice_board')
            ->with('success', 'Notice Board successfully deleted.');
    }

    //Student Notice Board
    public function MyNoticeBoardStudent()
    {
        $data['getRecord'] = NoticeBoardModel::getRecordUser(Auth::user()->user_type);
        $data['header_title'] = 'My Notice Board';
        return view('student.my_notice_board',$data);
    }

    //Teacher Notice Board
    public function MyNoticeBoardTeacher()
    {
        $data['getRecord'] = NoticeBoardModel::getRecordUser(Auth::user()->user_type);
        $data['header_title'] = 'My Notice Board';
        return view('teacher.my_notice_board',$data);
    }

    //Parent Notice Board
    public function MyNoticeBoardParent()
    {
        $data['getRecord'] = NoticeBoardModel::getRecordUser(Auth::user()->user_type);
        $data['header_title'] = 'My Notice Board';
        return view('parent.my_notice_board',$data);
    }
    public function MyStudentNoticeBoardParent()
    {
        $data['getRecord'] = NoticeBoardModel::getRecordUser(3);
        $data['header_title'] = 'My  Notice Board';
        return view('parent.my_student_notice_board',$data);
    }

    public function viewNotice($id)
    {
        $data['header_title'] = 'My Notice Board';
        $setting = SettingModel::getSingle();
        $notice = NoticeBoardModel::findOrFail($id);
        return view('notice_board.view',$data)->with('notice',$notice)->with('setting',$setting);
    }

}
