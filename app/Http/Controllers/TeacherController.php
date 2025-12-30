<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Hash;
use App\Models\AssignClassTeacherModel;
use Str;

class TeacherController extends Controller
{
    public function list()
    {
        $data['getRecord'] = User::getTeacher();
        $data['header_title']= "Teacher List";
        return view('admin.teacher.list',$data);
    }

    public function add()
    {

        $data['header_title']= "Add New Teacher";
        return view('admin.teacher.add',$data);
    }

    public function insert(Request $request) {

        request()->validate([
            'email' => 'required|email|unique:users',
            'mobile_number' => 'max:15|min:8',
            'marital_status' => 'max:50',


        ]);

        $teacher = new User();

        $teacher->name = trim($request->name);
        $teacher->last_name = trim($request->last_name);
        $teacher->gender = trim($request->gender);

        if (!empty($request->date_of_birth)) {
            $teacher->date_of_birth = trim($request->date_of_birth);
        }

        if (!empty($request->admission_date)) {
            $teacher->admission_date = trim($request->admission_date);
        }

        if (!empty($request->file('profile_pic'))) {
            if (!empty($teacher->getProfile()))
            {
                unlink('upload/profile/'.$teacher->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis').Str::random(30);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move('upload/profile/',$filename);

            $teacher->profile_pic = $filename;
        }

        $teacher->marital_status = trim($request->marital_status);
        $teacher->address = trim($request->address);
        $teacher->mobile_number = trim($request->mobile_number);
        $teacher->permanent_address = trim($request->permanent_address);
        $teacher->qualification = trim($request->qualification);
        $teacher->work_experience = trim($request->work_experience);
        $teacher->note = trim($request->note);
        $teacher->status = trim($request->status);
        $teacher->email = trim($request->email);
        $teacher->password = Hash::make($request->password);
        $teacher->user_type = 2;
        $teacher->save();

        return redirect('admin/teacher/list')->with('success', 'Teacher Successfully Created');
    }

    public function edit($id)
    {
        $data['getRecord'] = User::getSingle($id);
        if (!empty($data['getRecord']))
        {
            $data['header_title'] = "Edit Teacher";
            return view('admin.teacher.edit', $data);
        }
        else
        {
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        request()->validate([
            'email' => 'required|email|unique:users,email,'.$id,
            'mobile_number' => 'max:15|min:8',
            'marital_status' => 'max:50',


        ]);

        $teacher = User::getSingle($id);

        $teacher->name = trim($request->name);
        $teacher->last_name = trim($request->last_name);
        $teacher->gender = trim($request->gender);
        $teacher->address = trim($request->address);

        if (!empty($request->date_of_birth)) {
            $teacher->date_of_birth = trim($request->date_of_birth);
        }

        if (!empty($request->admission_date)) {
            $teacher->admission_date = trim($request->admission_date);
        }

        if (!empty($request->file('profile_pic'))) {
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis').Str::random(30);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move('upload/profile/',$filename);

            $teacher->profile_pic = $filename;
        }
        $teacher->mobile_number = trim($request->mobile_number);
        $teacher->marital_status = trim($request->marital_status);
        $teacher->address = trim($request->address);
        $teacher->mobile_number = trim($request->mobile_number);
        $teacher->permanent_address = trim($request->permanent_address);
        $teacher->qualification = trim($request->qualification);
        $teacher->work_experience = trim($request->work_experience);
        $teacher->note = trim($request->note);
        $teacher->status = trim($request->status);
        $teacher->email = trim($request->email);
        if(!empty($request->password))
        {
            $teacher->password = Hash::make($request->password);
        }
        $teacher->save();

        return redirect('admin/teacher/list')->with('success', 'Teacher Successfully Edited');
    }

    public function delete($id)
    {
        $getRecord = User::getSingle($id);
        if(!empty($getRecord))
        {
            $getRecord->is_delete =1;
            $getRecord->save();

            return redirect('admin/teacher/list')->with('success', "Teacher successfully Deleted");
        }
        else{
            abort(404);
        }
    }

    public function index()
    {
        $teachers = User::where('user_type', 2)
            ->where('status', 0)
            ->where('is_delete', 0)
            ->orderBy('name', 'asc')
            ->get();

        // Attach classes to each teacher
        foreach ($teachers as $teacher) {
            $teacher->classes = AssignClassTeacherModel::select(
                    'class.id',
                    'class.name'
                )
                ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
                ->where('assign_class_teacher.teacher_id', $teacher->id)
                ->where('assign_class_teacher.status', 0)
                ->where('assign_class_teacher.is_delete', 0)
                ->groupBy('class.id', 'class.name')
                ->get();
        }

        return view('teachers.index', compact('teachers'));
    }

    public function view($id)
    {
        $teacher = User::where('id', $id)
            ->where('user_type', 2)
            ->where('is_delete', 0)
            ->first();

        if (!$teacher) {
            abort(404);
        }

        // Classes assigned to this teacher
        $classes = AssignClassTeacherModel::select(
                'class.id',
                'class.name'
            )
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->where('assign_class_teacher.teacher_id', $id)
            ->where('assign_class_teacher.status', 0)
            ->where('assign_class_teacher.is_delete', 0)
            ->groupBy('class.id', 'class.name')
            ->get();

        return view('teachers.view', compact('teacher', 'classes'));
    }

    public function MyTeacher()
    {
        $data['getRecord'] = User::getStudentTeacher(Auth::user()->id);
        $data['header_title'] = 'My Teacher List';
        return view('student.my_teacher', $data);
    }

    public function MyTeacherParent($student_id)
    {
        $data['getStudent'] = User::getSingle($student_id);
        $data['getRecord'] = User::getParentStudentTeacher($student_id);
        $data['header_title'] = 'My Child Teacher List';

        return view('parent.my_student_teacher', $data);
    }



}
