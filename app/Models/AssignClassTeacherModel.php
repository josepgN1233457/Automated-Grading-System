<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Request;
class AssignClassTeacherModel extends Model
{
    use HasFactory;
    protected $table = 'assign_class_teacher';

    static public function getSingle($id)
    {
        return self::find($id);
    }

    public static function getRecord()
    {
        $return = self::select('assign_class_teacher.*','class.name as class_name','teacher.name as teacher_name','users.name as created_by_name')
                        ->join('users as teacher', 'teacher.id', '=', 'assign_class_teacher.teacher_id')
                        ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
                        ->join('users', 'users.id', '=', 'assign_class_teacher.created_by')
                        ->where('assign_class_teacher.is_delete', '=', 0);

                        if(!empty(Request::get('class_name')))
                        {
                            $return = $return ->where('class.name','like','%'.Request::get('class_name').'%');
                        }

                        if(!empty(Request::get('teacher_name')))
                        {
                            $return = $return ->where('teacher.name','like','%'.Request::get('teacher_name').'%');
                        }

                        if(!empty(Request::get('date')))
                        {
                            $return = $return ->whereDate('class_subject.created_at','=',Request::get('date'));
                        }
                        if(!empty(Request::get('status'))) {
                            $status = (Request::get('status')== 100)? 0:1;
                            $return = $return->where('users.status', '=', Request::get('status'));
                        }

                        $return =$return->orderBy('assign_class_teacher.id', 'asc')
                                        ->paginate(50);

        return $return;
    }

    static public function getMyClassSubjectCount($teacher_id)
    {
        return AssignClassTeacherModel::select('assign_class_teacher.id')
        ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
        ->join('class_subject', 'class_subject.class_id', '=', 'class.id')
        ->join('subject', 'subject.id', '=', 'class_subject.subject_id')
        ->where('assign_class_teacher.is_delete', '=', 0)
        ->where('assign_class_teacher.status', '=', 0)
        ->where('subject.status', '=', 0)
        ->where('subject.is_delete', '=', 0)
        ->where('class_subject.status', '=', 0)
        ->where('class_subject.is_delete', '=', 0)
        ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
        ->count();
    }

    static public function getMyClassSubject($teacher_id)
    {
        return AssignClassTeacherModel::select(
            'assign_class_teacher.*',
            'class.name as class_name',
            'subject.name as subject_name',
            'subject.type as subject_type',
            'class.id as class_id',
            'subject.id as subject_id'
        )
        ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
        ->join('class_subject', 'class_subject.class_id', '=', 'class.id')
        ->join('subject', 'subject.id', '=', 'class_subject.subject_id')
        ->where('assign_class_teacher.is_delete', '=', 0)
        ->where('assign_class_teacher.status', '=', 0)
        ->where('subject.status', '=', 0)
        ->where('subject.is_delete', '=', 0)
        ->where('class_subject.status', '=', 0)
        ->where('class_subject.is_delete', '=', 0)
        ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
        ->get();
    }

    static public function getMyClassSubjectGroup($teacher_id)
    {
        return AssignClassTeacherModel::select(
            'assign_class_teacher.*',
            'class.name as class_name',
            'class.id as class_id'

        )
        ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
        ->where('assign_class_teacher.is_delete', '=', 0)
        ->where('assign_class_teacher.status', '=', 0)
        ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
        ->groupBy('assign_class_teacher.class_id')
        ->get();
    }

    static public function getMyClassSubjectGroupCount($teacher_id)
    {
        return AssignClassTeacherModel::select(
            'assign_class_teacher.id',
            'class.name as class_name',
            'class.id as class_id'

        )
        ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
        ->where('assign_class_teacher.is_delete', '=', 0)
        ->where('assign_class_teacher.status', '=', 0)
        ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
        // ->groupBy('assign_class_teacher.class_id')
        ->count();
    }

    static public function getCalendarTeacher($teacher_id)
    {
        return AssignClassTeacherModel::select('class_subject_timetable.*', 'class.name as class_name', 'subject.name as subject_name', 'week.name as week_name', 'week.full_calendar as fullcalendar_day')
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->join('class_subject', 'class_subject.class_id', '=', 'class.id')
            ->join('class_subject_timetable', 'class_subject_timetable.subject_id', '=', 'class_subject.subject_id')
            ->join('subject', 'subject.id', '=', 'class_subject_timetable.subject_id')
            ->join('week', 'week.id', '=', 'class_subject_timetable.week_id')
            ->where('assign_class_teacher.teacher_id', '=', $teacher_id)
            ->where('assign_class_teacher.status', '=', 0)
            ->where('assign_class_teacher.is_delete', '=', 0)
            ->get();
    }

    static public function getCalendarStudent($student_id)
{
    return self::select(
            'class_subject_timetable.*',
            'class.name as class_name',
            'subject.name as subject_name',
            'week.name as week_name',
            'week.full_calendar as fullcalendar_day'
        )
        ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
        ->join('student', 'student.class_id', '=', 'class.id')
        ->join('class_subject', 'class_subject.class_id', '=', 'class.id')
        ->join('class_subject_timetable', 'class_subject_timetable.subject_id', '=', 'class_subject.subject_id')
        ->join('subject', 'subject.id', '=', 'class_subject_timetable.subject_id')
        ->join('week', 'week.id', '=', 'class_subject_timetable.week_id')
        ->where('student.id', '=', $student_id)
        ->where('assign_class_teacher.status', '=', 0)
        ->where('assign_class_teacher.is_delete', '=', 0)
        ->get();
}


    static public function getAlreadyFirst($class_id, $teacher_id)
    {
        return self::where('class_id', '=', $class_id)->where('teacher_id', '=', $teacher_id)->first();
    }

    static public function getAssignTeacherID($teacher_id)
    {
        return self::where('class_id', '=', $teacher_id)->where('is_delete','=',0)->get();
    }

    static public function deleteTeacher($class_id)
    {
        return self::where('class_id','=',$class_id)->delete();
    }

    static public function getMyTimeTable($class_id,$subject_id)
    {
        //return date('l');
        //$getWeek = WeekModel::getWeekUsingName(date('l'));
       // return ClassSubjectTimetableModel::getRecordClassSubject($class_id,$subject_id,$getWeek->id);
    }

    static public function getFeaturedTeachers()
    {
        return self::select(
                'users.id',
                'users.name',
                'users.last_name',
                'users.profile_pic'
            )
            ->join('users', 'users.id', '=', 'assign_class_teacher.teacher_id')
            ->where('users.user_type', 2)
            ->where('users.status', 0)
            ->where('users.is_delete', 0)
            ->where('assign_class_teacher.status', 0)
            ->where('assign_class_teacher.is_delete', 0)
            ->distinct()
            ->orderBy('users.name', 'asc')
            ->get();
    }

    public function getProfile()
    {
        if(!empty($this->profile_pic )&& file_exists('upload/profile/'.$this->profile_pic))
        {
            return url('upload/profile/'.$this->profile_pic);
        }
        else
        {
            return '';
        }
    }

    public function getProfileDirect()
    {
        if(!empty($this->profile_pic )&& file_exists('upload/profile/'.$this->profile_pic))
        {
            return url('upload/profile/'.$this->profile_pic);
        }
        else
        {
            return url('upload/profile/user.jpg');
        }
    }

}
