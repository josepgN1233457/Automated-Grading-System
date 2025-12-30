<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Request;
use Cache;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    static public function getTotalUser($user_type)
    {
        $return = self::select('users.id*')
                        ->where('user_type','=',$user_type)
                        ->where('is_delete','=',0)
                        ->count();

        return $return;
    }

    static public function getSingle($id)
    {
        return self::find($id);
    }

    static public function getSingleClass($id)
    {
        return self::select('users.*','class.amount','class.name as class_name')
                    ->join('class','class.id','=','users.class_id')
                    ->where('users.id','=',$id)
                    ->first();
    }

    public function OnlineUser()
    {
        return Cache::has('OnlineUser' . $this->id);
    }


    static public function SearchUser($search)
    {
        $return = self::select('users.*')
            ->where(function($query) use ($search) {
                $query->where('users.name', 'like', '%'.$search.'%')
                    ->orWhere('users.last_name', 'like', '%'.$search.'%');
            })
            ->limit(10)
            ->get();

        return $return;
    }

    static public function getUser($user_type)
    {
        return self::select('users.*')
            ->where('user_type', '=', $user_type)
            ->where('is_delete', '=', 0)
            ->get();
    }

    static public function getAdmin()
    {
        $return = self::select('users.*')
                        ->where('user_type','=',1)
                        ->where('is_delete','=',0);
        if(!empty(Request::get('name')))
        {
            $return = $return ->where('name','like','%'.Request::get('name').'%');
        }

        if(!empty(Request::get('email')))
        {
            $return = $return ->where('email','like','%'.Request::get('email').'%');
        }

        if(!empty(Request::get('date')))
        {
            $return = $return ->whereDate('created_at','=',Request::get('date'));
        }




        $return = $return->orderBy('id','asc')
        ->paginate(2);

        return $return;
    }

    static public function getParent()
    {
        $return = self::select('users.*')
        ->where('user_type','=',4)
        ->where('is_delete','=',0);
        if (!empty(Request::get('name'))) {
            $return = $return->where('users.name', 'like', '%' . Request::get('name') . '%');
        }

        if (!empty(Request::get('last_name'))) {
            $return = $return->where('users.last_name', 'like', '%' . Request::get('last_name') . '%');
        }

        if (!empty(Request::get('email'))) {
            $return = $return->where('users.email', 'like', '%' . Request::get('email') . '%');
        }

        if (!empty(Request::get('admission_number'))) {
            $return = $return->where('users.admission_number', '=', Request::get('admission_number'));
        }

        if (!empty(Request::get('roll_number'))) {
            $return = $return->where('users.roll_number', '=', Request::get('roll_number'));
        }

        if (!empty(Request::get('class_id'))) {
            $return = $return->where('class', '=', Request::get('class'));
        }

        if (!empty(Request::get('gender'))) {
            $return = $return->where('users.gender', '=', Request::get('gender'));
        }

        if (!empty(Request::get('occupation'))) {
            $return = $return->where('users.occupation', 'like', '%' . Request::get('occupation') . '%');
        }

        if (!empty(Request::get('address'))) {
            $return = $return->where('users.address', 'like', '%' . Request::get('address') . '%');
        }

        if (!empty(Request::get('mobile_number'))) {
            $return = $return->where('users.mobile_number', '=', Request::get('mobile_number'));
        }


        if(!empty(Request::get('date')))
        {
            $return = $return ->whereDate('users.created_at','=',Request::get('date'));
        }

        if (!empty(Request::get('status'))) {
            $status = (Request::get('status')== 100)? 0:1;
            $return = $return->where('users.status', '=', Request::get('status'));
        }
        $return = $return->orderBy('id','asc')
        ->paginate(2);

        return $return;
    }

    static public function getStudent()
    {
        $return = self::select('users.*','class.name as class_name','parent.name as parent_name','parent.last_name as parent_last_name')
        ->join('users as parent','parent.id','=','users.parent_id','left')
        ->join('class','class.id','=','users.class_id','left')
        ->where('users.user_type','=',3)
        ->where('users.is_delete','=',0);

        if (!empty(Request::get('name'))) {
            $return = $return->where('users.name', 'like', '%' . Request::get('name') . '%');
        }

        if (!empty(Request::get('last_name'))) {
            $return = $return->where('users.last_name', 'like', '%' . Request::get('last_name') . '%');
        }

        if (!empty(Request::get('email'))) {
            $return = $return->where('users.email', 'like', '%' . Request::get('email') . '%');
        }

        if (!empty(Request::get('admission_number'))) {
            $return = $return->where('users.admission_number', '=', Request::get('admission_number'));
        }

        if (!empty(Request::get('roll_number'))) {
            $return = $return->where('users.roll_number', '=', Request::get('roll_number'));
        }

        if (!empty(Request::get('class_id'))) {
            $return = $return->where('class', '=', Request::get('class'));
        }

        if (!empty(Request::get('gender'))) {
            $return = $return->where('users.gender', '=', Request::get('gender'));
        }

        if (!empty(Request::get('mobile_number'))) {
            $return = $return->where('users.mobile_number', '=', Request::get('mobile_number'));
        }

        if (!empty(Request::get('admission_date'))) {
            $return = $return->whereDate('users.admission_date', '=', Request::get('admission_date'));
        }

        if (!empty(Request::get('blood_group'))) {
            $return = $return->where('users.blood_group', 'like', '%' . Request::get('blood_group') . '%');
        }

        if (!empty(Request::get('height'))) {
            $return = $return->where('users.height', '=', Request::get('height'));
        }

        if (!empty(Request::get('weight'))) {
            $return = $return->where('users.weight', '=', Request::get('weight'));
        }

        if(!empty(Request::get('date')))
        {
            $return = $return ->whereDate('users.created_at','=',Request::get('date'));
        }

        if (!empty(Request::get('status'))) {
            $status = (Request::get('status')== 100)? 0:1;
            $return = $return->where('users.status', '=', Request::get('status'));
        }

        $return = $return->orderBy('id','asc')
        ->paginate(20);

        return $return;
    }

    static public function getCollectFeesStudent()
    {
        $return = self::select('users.*','class.name as class_name','class.amount')
                        ->join('class','class.id','=','users.class_id')
                        ->where('users.user_type','=',3)
                        ->where('users.is_delete','=',0);
        if (!empty(Request::get('class_id'))) {
             $return = $return->where('users.roll_number', '=', Request::get('roll_number'));
        }
        if (!empty(Request::get('student_id'))) {
            $return = $return->where('users.id', '=', Request::get('student_id') );
        }

        if (!empty(Request::get('first_name'))) {
            $return = $return->where('users.name', 'like', '%' . Request::get('first_name') . '%');
        }

        if (!empty(Request::get('last_name'))) {
            $return = $return->where('users.last_name', 'like', '%' . Request::get('last_name') . '%');
        }




        $return = $return->orderBy('users.name','asc')
        ->paginate(20);

        return $return;
    }

    static public function getSearchStudent()
    {
        if (
            !empty(Request::get('roll_number')) ||
            !empty(Request::get('name')) ||
            !empty(Request::get('last_name')) ||
            !empty(Request::get('email'))
        ) {

            $return = self::select('users.*','class.name as class_name','parent.name as parent_name')
                ->join('users as parent','parent.id','=','users.parent_id','left')
                ->join('class','class.id','=','users.class_id','left')
                ->where('users.user_type','=',3)
                ->where('users.is_delete','=',0);

            if (!empty(Request::get('roll_number'))) {
                $return = $return->where('users.id', '=', Request::get('roll_number'));
            }

            if (!empty(Request::get('name'))) {
                $return = $return->where('users.name', 'like', '%' . Request::get('name') . '%');
            }

            if (!empty(Request::get('last_name'))) {
                $return = $return->where('users.last_name', 'like', '%' . Request::get('last_name') . '%');
            }

            if (!empty(Request::get('email'))) {
                $return = $return->where('users.email', 'like', '%' . Request::get('email') . '%');
            }

            return $return->orderBy('users.id','asc')
                ->limit(50)
                ->get();
        }

        return collect(); // return empty collection if no search
    }

    static public function getMyStudent($parent_id)
    {
        $return = self::select('users.*','class.name as class_name','parent.name as parent_name')
                        ->join('users as parent','parent.id','=','users.parent_id')
                        ->join('class','class.id','=','users.class_id','left')
                        ->where('users.user_type','=',3)
                        ->where('users.parent_id','=',$parent_id)
                        ->where('users.is_delete','=',0)
                        ->orderBy('users.id','asc')
                        ->get();

        return $return;
    }

    static public function getMyStudentCount($parent_id)
    {
        $return = self::select('usersid')
                        ->join('users as parent','parent.id','=','users.parent_id')
                        ->join('class','class.id','=','users.class_id','left')
                        ->where('users.user_type','=',3)
                        ->where('users.parent_id','=',$parent_id)
                        ->where('users.is_delete','=',0)
                        ->count();

        return $return;
    }

    static public function getMyStudentIds($parent_id)
    {
        $return = self::select('users.id')
                        ->join('users as parent','parent.id','=','users.parent_id')
                        ->join('class','class.id','=','users.class_id','left')
                        ->where('users.user_type','=',3)
                        ->where('users.parent_id','=',$parent_id)
                        ->where('users.is_delete','=',0)
                        ->orderBy('users.id','asc')
                        ->get();

        $student_ids = [];

        foreach ($return as $value) {
            $student_ids[] = $value->id;  // ✅ correct variable name
        }

        return $student_ids;
    }

    public static function getParentStudentTeacher($student_id)
    {
        return self::select(
                'users.id',
                'users.name',
                'users.last_name',
                'users.email',
                'users.mobile_number',
                'class.name as class_name'
            )
            ->join('assign_class_teacher', 'assign_class_teacher.teacher_id', '=', 'users.id')
            ->join('class', 'class.id', '=', 'assign_class_teacher.class_id')
            ->join('users as student', 'student.class_id', '=', 'class.id')
            ->where('student.id', $student_id)
            ->where('users.user_type', 2)
            ->where('users.status', 0)
            ->where('users.is_delete', 0)
            ->where('assign_class_teacher.status', 0)
            ->where('assign_class_teacher.is_delete', 0)
            ->groupBy(
                'users.id',
                'users.name',
                'users.last_name',
                'users.email',
                'users.mobile_number',
                'class.name'
            )
            ->paginate(10);
    }


    static public function getMyStudentClassIds($parent_id)
    {
        $return = self::select('users.id')
                        ->join('users as parent','parent.id','=','users.parent_id')
                        ->join('class','class.id','=','users.class_id','left')
                        ->where('users.user_type','=',3)
                        ->where('users.parent_id','=',$parent_id)
                        ->where('users.is_delete','=',0)
                        ->orderBy('users.id','asc')
                        ->get();
        $class_ids = array();
        foreach($return as $value)
        {
            $class_ids[] = $value->class_id;
        }
        return $class_ids;
    }

    static public function getTeacher()
    {
        $return = self::select('users.*')
                      ->where('users.user_type','=',2)
                      ->where('users.is_delete','=',0);

                      if (!empty(Request::get('name'))) {
                        $return = $return->where('users.name', 'like', '%' . Request::get('name') . '%');
                    }

                    if (!empty(Request::get('last_name'))) {
                        $return = $return->where('users.last_name', 'like', '%' . Request::get('last_name') . '%');
                    }

                    if (!empty(Request::get('email'))) {
                        $return = $return->where('users.email', 'like', '%' . Request::get('email') . '%');
                    }

                    if (!empty(Request::get('gender'))) {
                        $return = $return->where('users.gender', '=', Request::get('gender'));
                    }

                    if (!empty(Request::get('marital_status'))) {
                        $return = $return->where('users.marital_status', 'like', '%' . Request::get('marital_status') . '%');
                    }

                    if (!empty(Request::get('mobile_number'))) {
                        $return = $return->where('users.mobile_number', '=', Request::get('mobile_number'));
                    }

                    if (!empty(Request::get('admission_date'))) {
                        $return = $return->whereDate('users.admission_date', '=', Request::get('admission_date'));
                    }

                    if(!empty(Request::get('date')))
                     {
                        $return = $return ->whereDate('users.created_at','=',Request::get('date'));
                    }

                    if (!empty(Request::get('status'))) {
                        $status = (Request::get('status')== 100)? 0:1;
                        $return = $return->where('users.status', '=', Request::get('status'));
                    }

        $return = $return->orderBy('users.id','asc')
                         ->paginate(20);

        return $return;
    }

    static public function getStudentClass($class_id)
    {
        return self::select('users.*','users.name','users.last_name')
        ->where('users.user_type','=',3)
        ->where('users.is_delete','=',0)
        ->where('users.class_id','=',$class_id)
        ->orderBy('id','asc')
        ->get();

        return $return;
    }

    static public function getTeacherStudent($teacher_id)
    {
        $return = self::select('users.*','class.name as class_name')

        ->join('class','class.id','=','users.class_id')
        ->join('assign_class_teacher','assign_class_teacher.class_id','=','class.id')
        ->where('assign_class_teacher.teacher_id','=',$teacher_id)
        ->where('assign_class_teacher.status','=',0)
        ->where('users.user_type','=',3)
        ->where('users.is_delete','=',0);


        $return = $return->orderBy('users.id','asc')
        ->groupBy('users.id')
        ->paginate(5);

        return $return;
    }



    static public function getTeacherStudentCount($teacher_id)
    {
        $return = self::select('users.id')
                        ->join('class','class.id','=','users.class_id')
                        ->join('assign_class_teacher','assign_class_teacher.class_id','=','class.id')
                        ->where('assign_class_teacher.teacher_id','=',$teacher_id)
                        ->where('assign_class_teacher.status','=',0)
                        ->where('users.user_type','=',3)
                        ->where('users.is_delete','=',0)
                        ->orderBy('users.id','asc')

                        ->count();

        return $return;
    }

    static public function getStudentTeacher($student_id)
    {
        $student = self::find($student_id);

        if (!$student || empty($student->class_id)) {
            return self::whereRaw('1 = 0')->paginate(10); // empty paginator
        }

        return self::select('users.*')
            ->join('assign_class_teacher', 'assign_class_teacher.teacher_id', '=', 'users.id')
            ->where('assign_class_teacher.class_id', '=', $student->class_id)
            ->where('assign_class_teacher.status', '=', 0)
            ->where('assign_class_teacher.is_delete', '=', 0)
            ->where('users.user_type', '=', 2)
            ->where('users.is_delete', '=', 0)
            ->orderBy('users.name', 'asc')
            ->paginate(5);
    }

    static public function getTeacherClass()
    {
        return self::select('users.*')
                      ->where('users.user_type','=',2)
                      ->where('users.is_delete','=',0)
                      ->orderBy('users.id','asc')
                      ->get();

        return $return;
    }

    static public function getEmailSingle($email)
    {
        return User::where('email','=',$email)->first();
    }

    static public function getTokenSingle($remember_token)
    {
        return User::where('remember_token', '=', $remember_token)->first();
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

    static public function getAttendance($student_id, $class_id, $attendance_date)
    {
        return StudentAttendanceModel::CheckAlreadyAttendance($student_id, $class_id, $attendance_date);
    }

    static public function getPaidAmount($student_id, $class_id)
    {
        return StudentAddFeesModel::getPaidAmount($student_id, $class_id);
    }

    public function classes()
    {
        return $this->belongsToMany(
            ClassModel::class,
            'assign_class_teacher',
            'teacher_id',
            'class_id'
        )
        ->where('assign_class_teacher.status', 0)
        ->where('assign_class_teacher.is_delete', 0);
    }
}
