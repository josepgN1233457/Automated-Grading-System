<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\ClassSubjectModel;
use App\Models\SubjectModel;
use App\Models\WeekModel;
use App\Models\ClassSubjectTimetableModel;
use App\Models\User;

use Auth;

class ClassTimetableController extends Controller
{
    /**
     * Display the class timetable list.
     */
    public function list(Request $request)
    {
        // Fetch all classes
        $data['getClass'] = ClassModel::getClass();


        // If class_id is provided, fetch the subjects for that class
        if (!empty($request->class_id)) {
            $data['getSubject'] = ClassSubjectModel::MySubject($request->class_id);
        }

        $getWeek = WeekModel::getRecord();
        $week = array();
        foreach($getWeek as $value)
        {
            $dataW = array();
            $dataW['week_id'] = $value->id;
            $dataW['week_name'] = $value->name;

            if(!empty($request->class_id) && !empty($request->subject_id))
            {
                $ClassSubject = ClassSubjectTimetableModel::getRecordClassSubject($request->class_id,$request->subject_id,$value->id);
                if(!empty($ClassSubject))
                {
                    $dataW['start_time'] = $ClassSubject->start_time;
                    $dataW['end_time'] = $ClassSubject->end_time;
                    $dataW['room_number'] = $ClassSubject->room_number;
                }
                else
                {
                    $dataW['start_time'] = '';
                    $dataW['end_time'] = '';
                    $dataW['room_number'] = '';
                }
            }
            else
            {
                $dataW['start_time'] = '';
                $dataW['end_time'] = '';
                $dataW['room_number'] = '';
            }

            $week[] = $dataW;
        }

        //dd($week);
        $data['week'] = $week;

        // Set the header title
        $data['header_title'] = "Class Timetable List";

        // Return the view with the data
        return view('admin.class_timetable.list', $data);
    }

    /**
     * Fetch subjects for a given class and return as HTML options.
     */
    public function get_subject(Request $request)
    {
        // Fetch subjects for the given class_id
        $getSubject = ClassSubjectModel::MySubject($request->class_id);

        // Initialize the HTML string with a default option
        $html = "<option value=''>Select</option>";

        // Loop through each subject and add to the HTML string
        foreach ($getSubject as $value) {
            $html .= "<option value='{$value->subject_id}'>{$value->subject_name}</option>";
        }

        // Return the HTML in JSON format
        $json['html'] = $html;
        echo json_encode($json);
    }
    public function insert_update(Request $request)
    {
        //dd($request->all());
        ClassSubjectTimetableModel::where('class_id','=',$request->class_id)->where('subject_id','=',$request->subject_id)->delete();
        foreach ($request->timetable as $timetable) {
            if (!empty($timetable['week_id']) &&
                !empty($timetable['start_time']) &&
                !empty($timetable['end_time']) &&
                !empty($timetable['room_number']))
            {
                $save = new ClassSubjectTimetableModel();
                $save->class_id = $request->class_id;
                $save->subject_id = $request->subject_id;
                $save->week_id = $timetable['week_id'];
                $save->start_time = $timetable['start_time'];
                $save->end_time = $timetable['end_time'];
                $save->room_number = $timetable['room_number'];
                $save->save();
            }
        }

        return redirect()->back()->with('success', "Class Timetable Successfully Saved");

    }

    public function MyTimetable()
    {
        $result = array();
        $getRecord = ClassSubjectModel::MySubject(Auth::user()->class_id);
        // dd($getRecord);
        foreach($getRecord as $value)
        {
            $dataS['name'] = $value->subject_name;

            $getWeek = WeekModel::getRecord();
            $week = array();
            foreach($getWeek as $valueW)
            {
                $dataW = array();
                $dataW['week_name'] = $valueW->name;

                $ClassSubject = ClassSubjectTimetableModel::getRecordClassSubject($value->class_id,$value->subject_id,$valueW->id);
                if(!empty($ClassSubject))
                {
                    $dataW['start_time'] = $ClassSubject->start_time;
                    $dataW['end_time'] = $ClassSubject->end_time;
                    $dataW['room_number'] = $ClassSubject->room_number;
                }
                else
                {
                    $dataW['start_time'] = '';
                    $dataW['end_time'] = '';
                    $dataW['room_number'] = '';
                }
                $week[] = $dataW;
            }
            $dataS['week'] = $week;
            $result[] = $dataS;
        }
        $data['getRecord'] = $result;
        // Set the header title
        $data['header_title'] = "My Timetale";

        // Return the view with the data
        return view('student.my_timetable', $data);
    }

    public function MyTimetableTeacher($class_id,$subject_id)
    {
        $data['getClass'] = ClassModel::getSingle($class_id);
        $data['getSubject'] = SubjectModel::getSingle($subject_id);
        $getWeek = WeekModel::getRecord();
        $week = array();
        foreach($getWeek as $valueW)
        {
            $dataW = array();
            $dataW['week_name'] = $valueW->name;

            $ClassSubject = ClassSubjectTimetableModel::getRecordClassSubject($class_id,$subject_id,$valueW->id);
            if(!empty($ClassSubject))
            {
                $dataW['start_time'] = $ClassSubject->start_time;
                $dataW['end_time'] = $ClassSubject->end_time;
                $dataW['room_number'] = $ClassSubject->room_number;
            }
            else
            {
                $dataW['start_time'] = '';
                $dataW['end_time'] = '';
                $dataW['room_number'] = '';
            }
            $result[] = $dataW;
        }
        $dataS['week'] = $week;

        $data['getRecord'] = $result;
        // Set the header title
        $data['header_title'] = "My Timetale";
        // Return the view with the data
        return view('teacher.my_timetable', $data);
    }

    public function MyTimetableParent($class_id,$subject_id,$student_id)
    {
        $data['getClass'] = ClassModel::getSingle($class_id);
        $data['getSubject'] = SubjectModel::getSingle($subject_id);
        $data['getStudent'] = User::getSingle($student_id);
        $getWeek = WeekModel::getRecord();
        $week = array();
        foreach($getWeek as $valueW)
        {
            $dataW = array();
            $dataW['week_name'] = $valueW->name;

            $ClassSubject = ClassSubjectTimetableModel::getRecordClassSubject($class_id,$subject_id,$valueW->id);
            if(!empty($ClassSubject))
            {
                $dataW['start_time'] = $ClassSubject->start_time;
                $dataW['end_time'] = $ClassSubject->end_time;
                $dataW['room_number'] = $ClassSubject->room_number;
            }
            else
            {
                $dataW['start_time'] = '';
                $dataW['end_time'] = '';
                $dataW['room_number'] = '';
            }
            $result[] = $dataW;
        }
        $dataS['week'] = $week;

        $data['getRecord'] = $result;
        // Set the header title
        $data['header_title'] = "My Timetale";
        // Return the view with the data
        return view('parent.my_timetable', $data);
    }

    public function MyTimetableCompact()
{
    $subjects = ClassSubjectModel::MySubject(Auth::user()->class_id);
    $records = [];

    foreach ($subjects as $subject) {

        $slots = ClassSubjectTimetableModel::where('class_id', $subject->class_id)
            ->where('subject_id', $subject->subject_id)
            ->join('week', 'week.id', '=', 'class_subject_timetable.week_id')
            ->select(
                'week.name as week_name',
                'class_subject_timetable.start_time',
                'class_subject_timetable.end_time',
                'class_subject_timetable.room_number'
            )
            ->orderBy('week.id')
            ->get();

        if ($slots->count()) {
            $records[] = [
                'subject_id' => $subject->subject_id,
                'subject'    => $subject->subject_name,
                'slots'      => $slots
            ];
        }
    }

    $data['records'] = $records;
    $data['header_title'] = "My Timetable";

    return view('student.my_timetable_compact', $data);
}


    public function studentMyDetailClassTimetable($subject_id)
    {
        $class_id = Auth::user()->class_id;

        $getWeek = WeekModel::getRecord();
        $week = [];

        foreach ($getWeek as $valueW) {

            $dataW = [];
            $dataW['week_name'] = $valueW->name;

            $ClassSubject = ClassSubjectTimetableModel::getRecordClassSubject(
                $class_id,
                $subject_id,
                $valueW->id
            );

            if (!empty($ClassSubject)) {
                $dataW['start_time']  = $ClassSubject->start_time;
                $dataW['end_time']    = $ClassSubject->end_time;
                $dataW['room_number'] = $ClassSubject->room_number;
            } else {
                $dataW['start_time']  = '';
                $dataW['end_time']    = '';
                $dataW['room_number'] = '';
            }

            $week[] = $dataW;
        }

        $data['week'] = $week;
        $data['subject'] = SubjectModel::getSingle($subject_id);
        $data['header_title'] = "My Subject Timetable";

        return view('student.my_detail_class_timetable', $data);
    }


}
