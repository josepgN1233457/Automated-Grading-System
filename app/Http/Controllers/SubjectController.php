<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassSubjectModel;
use App\Models\SubjectModel;
use App\Models\User;
use Illuminate\Support\Str;
use Auth;

class SubjectController extends Controller
{
    public function list()
    {
        $data['getRecord'] = SubjectModel::getRecord();
        $data['header_title'] = "Subject List";
        return view('admin.subject.list',$data);
    }

    public function add()
    {
        $data['header_title'] = "Add New Subject";
        return view('admin.subject.add',$data);
    }

    public function insert(Request $request)
    {

        $save = new SubjectModel;
        $save->name = trim($request->name);
        $save->type = trim($request->type);
        $save->description = trim($request->description);
        if (!empty($request->file('profile_pic'))) {
            if (!empty($save->getProfile()))
            {
                unlink('upload/subject/'.$save->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis').Str::random(30);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move('upload/subject/',$filename);

            $save->profile_pic = $filename;
        }
        $save->status = trim($request->status);
        $save->created_by = Auth::user()->id;
        $save->save();

        return redirect('admin/subject/list')->with ('success',"Subject Successfully Created");
    }

    public function edit($id)
    {
        $data['getRecord'] = SubjectModel::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['header_title'] = "Edit Subject";
            return view('admin.subject.edit', $data);
        } else {
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        $save = SubjectModel::getSingle($id);
        $save->name = trim($request->name);
        $save->type = trim($request->type);
        $save->description = trim($request->description);
        if (!empty($request->file('profile_pic'))) {
            if (!empty($save->getProfile()))
            {
                unlink('upload/subject/'.$save->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis').Str::random(30);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move('upload/subject/',$filename);

            $save->profile_pic = $filename;
        }
        $save->status = trim($request->status);
        $save->save();

        return redirect('admin/subject/list')->with ('success',"Subject Successfully Created");
    }

    public function delete($id)
    {
        $user = SubjectModel::getSingle($id);
        $user->is_delete =1;
        $user->save();

        return redirect('admin/subject/list')->with('success', "Subject successfully deleted");
    }


    public function MySubject()
    {
        $data['getRecord'] = ClassSubjectModel::MySubject(Auth::user()->class_id);
        $data['header_title'] = "My Subject";
        return view('student.my_subject',$data);
    }

    public function ParentStudentSubject($student_id)
    {
        $user = User::getSingle($student_id);
        $data['getUser'] = $user;
        $data['getRecord'] = ClassSubjectModel::MySubject($user->class_id);
        $data['header_title'] = "My Subject";
        return view('parent.my_student_subject',$data);
    }

    public function view($id)
    {
        $subject = SubjectModel::getSingle($id);

        if (!$subject) {
            abort(404);
        }

        return view('subjects.viewsubject', [
            'subject' => $subject
        ]);
    }

    public function index()
    {
        $subjects = SubjectModel::getSubject();
        return view('subjects.index', compact('subjects'));
    }

}
