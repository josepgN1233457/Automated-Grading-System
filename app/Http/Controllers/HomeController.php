<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\SubjectModel;
use App\Models\ClassSubjectModel;
use App\Models\AssignClassTeacherModel;
use App\Models\VideoModel;

class HomeController extends Controller
{


    public function index()
    {
        $data['TotalTeacher'] = User::getTotalUser(2);
        $data['TotalStudent'] = User::getTotalUser(3);
        $data['TotalClass']   = ClassModel::getTotalClass();
        $data['TotalSubject'] = SubjectModel::getTotalSubject();

        $data['classes']  = ClassModel::getClass();
        $data['subjects'] = SubjectModel::getSubject();

        foreach ($data['subjects'] as $subject) {
            $subject->classes = ClassSubjectModel::getClassesBySubject($subject->id);
        }

        $data['instructors'] = User::where('user_type', 2)
            ->where('status', 0)
            ->where('is_delete', 0)
            ->with('classes')
            ->orderBy('name')
            ->get();


        return view('test', $data);
    }

}
