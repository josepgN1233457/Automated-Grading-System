<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\ClassModel;
use App\Models\ClassSubjectModel;
use App\Models\SubjectModel;
use App\Models\AssignClassTeacherModel;
use Illuminate\Support\Str;

class ClassController extends Controller
{
    public function list()
    {
        $data['getRecord'] = ClassModel::getRecord();
        $data['header_title'] = "Class List";
        return view('admin.class.list',$data);
    }

    public function add()
    {
        $data['header_title'] = "Add New Class";
        return view('admin.class.add',$data);
    }

    public function insert(Request $request)
    {

        $save = new ClassModel;
        $save->name = $request->name;
        $save->amount = $request->amount;
        $save->description = $request->description;
        $save->status = $request->status;
        if (!empty($request->file('profile_pic'))) {
            if (!empty($save->getProfile()))
            {
                unlink('upload/class/'.$save->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis').Str::random(30);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move('upload/class/',$filename);

            $save->profile_pic = $filename;
        }
        $save->created_by = Auth::user()->id;
        $save->save();

        return redirect('admin/class/list')->with ('success',"Class Successfully Created");
    }

    public function edit($id)
    {
        $data['getRecord'] = ClassModel::getSingle($id);
        if (!empty($data['getRecord'])) {
            $data['header_title'] = "Edit Class";
            return view('admin.class.edit', $data);
        } else {
            abort(404);
        }
    }

    public function update($id, Request $request)
    {
        $save = ClassModel::getSingle($id);
        $save->name = $request->name;
        $save->amount = $request->amount;
        $save->description = $request->description;
        $save->status = $request->status;
        if (!empty($request->file('profile_pic'))) {
            if (!empty($save->getProfile()))
            {
                unlink('upload/class/'.$save->profile_pic);
            }
            $ext = $request->file('profile_pic')->getClientOriginalExtension();
            $file = $request->file('profile_pic');
            $randomStr = date('Ymdhis').Str::random(30);
            $filename = strtolower($randomStr).'.'.$ext;
            $file->move('upload/class/',$filename);

            $save->profile_pic = $filename;
        }
        $save->save();

        return redirect('admin/class/list')->with ('success',"Class Successfully Updated");
    }

    public function delete($id)
    {
        $user = ClassModel::getSingle($id);
        $user->is_delete =1;
        $user->save();

        return redirect('admin/class/list')->with('success', "Subject successfully deleted");
    }

    public function view($id)
    {
        $class = ClassModel::getSingle($id);

        if (!$class) {
            abort(404);
        }

        // Subjects assigned to THIS class only
        $subjects = ClassSubjectModel::MySubject($id);

        return view('classes.view', compact('class', 'subjects'));
    }

    public function all()
    {
        $classes = ClassModel::getClass(); // already exists in your model

        return view('classes.index', compact('classes'));
    }

    public function teachers($id)
    {
        $class = ClassModel::getSingle($id);

        if (!$class) {
            abort(404);
        }

        $teachers = AssignClassTeacherModel::select(
                'users.id',
                'users.name',
                'users.last_name',
                'users.profile_pic'
            )
            ->join('users', 'users.id', '=', 'assign_class_teacher.teacher_id')
            ->where('assign_class_teacher.class_id', $id)
            ->where('assign_class_teacher.status', 0)
            ->where('assign_class_teacher.is_delete', 0)
            ->where('users.status', 0)
            ->where('users.is_delete', 0)
            ->get();

        return view('classes.teachers', compact('class', 'teachers'));
    }

}
