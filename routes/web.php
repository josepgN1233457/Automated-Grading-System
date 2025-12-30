<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AssignClassTeacherController;
use App\Http\Controllers\ClassTimetableController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CommunicateController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FeesCollectionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SlideController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\RubricController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Front Page
Route::get('/', [HomeController::class, 'index']);
Route::get('classes/{id}', [ClassController::class, 'view']);
Route::get('subject/{id}', [SubjectController::class, 'view']);
Route::get('classes', [ClassController::class, 'all']);
Route::get('classes/{id}/teachers', [ClassController::class, 'teachers']);
Route::get('teachers', [TeacherController::class, 'index']);
Route::get('teachers/{id}', [TeacherController::class, 'view']);
Route::get('subjects', [SubjectController::class, 'index']);
//Contact Us
Route::get('contact-us', [ContactUsController::class, 'index']);
Route::post('contact-us', [ContactUsController::class, 'submit']);

Route::get('notice-board/view/{id}', [CommunicateController::class, 'viewNotice']);


// FRONTEND
Route::get('about-us', [AboutController::class, 'index']);


Route::get('/phpinfo', fn() => phpinfo());

//Authentication
Route::get('/login',[AuthController::class,'login']);
Route::post('login',[AuthController::class,'AuthLogin']);
Route::get('logout',[AuthController::class,'logout']);
Route::get('forgot-password',[AuthController::class,'forgotpassword']);
Route::post('forgot-password',[AuthController::class,'PostForgotPassword']);
Route::get('reset/{token}',[AuthController::class,'reset']);
Route::post('reset/{token}',[AuthController::class,'PostReset']);

Route::group(['middleware' => 'common'], function (){
    Route::get('chat',[ChatController::class,'chat']);
    Route::post('submit_message', [ChatController::class, 'submit_message']);
    Route::post('get_chat_windows', [ChatController::class, 'get_chat_windows']);
    Route::post('get_chat_search_user', [ChatController::class, 'get_chat_search_user']);
    });

//Admin Middleware//
Route::group(['middleware' => 'admin'], function (){
    //Admin Dashboard and Admin Management URL
    Route::get('admin/dashboard',[DashboardController::class,'Dashboard']);
    Route::get('admin/admin/list',[AdminController::class,'list']);
    Route::get('admin/admin/add',[AdminController::class,'add']);
    Route::post('admin/admin/add',[AdminController::class,'insert']);
    Route::get('admin/admin/edit/{id}',[AdminController::class,'edit']);
    Route::post('admin/admin/edit/{id}',[AdminController::class,'update']);
    Route::get('admin/admin/delete/{id}',[AdminController::class,'delete']);

    Route::get('admin/about', [AboutController::class, 'edit']);
    Route::post('admin/about', [AboutController::class, 'update']);

    //Video URL
    Route::get('admin/video/list', [VideoController::class, 'list']);
    Route::get('admin/video/add', [VideoController::class, 'add']);
    Route::post('admin/video/insert', [VideoController::class, 'insert']);
    Route::get('admin/video/edit/{id}', [VideoController::class, 'edit']);
    Route::post('admin/video/update/{id}', [VideoController::class, 'update']);
    Route::get('admin/video/delete/{id}', [VideoController::class, 'delete']);

    //Contact Messages
    Route::get('admin/contact-messages', [ContactMessageController::class, 'index']);
    Route::get('admin/contact-messages/resolve/{id}', [ContactMessageController::class, 'resolve']);

    //Rubric Routes
    Route::get('admin/rubric/list', [RubricController::class, 'list']);
    Route::get('admin/rubric/add', [RubricController::class, 'add']);
    Route::post('admin/rubric/insert', [RubricController::class, 'insert']);
    Route::get('admin/rubric/edit/{id}', [RubricController::class, 'edit']);
    Route::post('admin/rubric/update/{id}', [RubricController::class, 'update']);
    Route::get('admin/rubric/delete/{id}', [RubricController::class, 'delete']);
    Route::post('admin/rubric/reorder', [RubricController::class, 'reorder']);
    Route::get('admin/rubric/item/delete/{id}', [RubricController::class, 'deleteItem']);

    Route::get('admin/homework/ai-grade/{id}',
    [HomeworkController::class,'aiGradePdfHomework']);

    Route::post('admin/homework/approve-grade/{id}',
        [HomeworkController::class,'approveAiGrade']);


        Route::get(
        'admin/homework/accreditation-export/{id}',
        [HomeworkController::class, 'exportAccreditationPdf']
    );

    Route::get(
        'admin/homework/ai-grade-view/{id}',
        [HomeworkController::class, 'showAiGrade']
    );
    Route::post(
        'admin/homework/delete-ai-grade/{id}',
        [HomeworkController::class, 'deleteAiGrade']
    );



    //Slide URL
    Route::get('admin/slide/list', [SlideController::class, 'list']);
    Route::get('admin/slide/add', [SlideController::class, 'add']);
    Route::post('admin/slide/insert', [SlideController::class, 'insert']);
    Route::get('admin/slide/edit/{id}', [SlideController::class, 'edit']);
    Route::post('admin/slide/update/{id}', [SlideController::class, 'update']);
    Route::get('admin/slide/delete/{id}', [SlideController::class, 'delete']);

    //Student url
    Route::get('admin/student/list',[StudentController::class,'list']);
    Route::get('admin/student/add',[StudentController::class,'add']);
    Route::post('admin/student/add',[StudentController::class,'insert']);
    Route::get('admin/student/edit/{id}',[StudentController::class,'edit']);
    Route::post('admin/student/edit/{id}',[StudentController::class,'update']);
    Route::get('admin/student/delete/{id}',[StudentController::class,'delete']);

    //Teacher url
    Route::get('admin/teacher/list',[TeacherController::class,'list']);
    Route::get('admin/teacher/add',[TeacherController::class,'add']);
    Route::post('admin/teacher/add',[TeacherController::class,'insert']);
    Route::get('admin/teacher/edit/{id}',[TeacherController::class,'edit']);
    Route::post('admin/teacher/edit/{id}',[TeacherController::class,'update']);
    Route::get('admin/teacher/delete/{id}',[TeacherController::class,'delete']);

    //Parent url
    Route::get('admin/parent/list',[ParentController::class,'list']);
    Route::get('admin/parent/add',[ParentController::class,'add']);
    Route::post('admin/parent/add',[ParentController::class,'insert']);
    Route::get('admin/parent/edit/{id}',[ParentController::class,'edit']);
    Route::post('admin/parent/edit/{id}',[ParentController::class,'update']);
    Route::get('admin/parent/delete/{id}',[ParentController::class,'delete']);
    Route::get('admin/parent/my-student/{id}',[ParentController::class,'myStudent']);
    Route::get('admin/parent/assign_student_parent/{student_id}/{parent_id}',[ParentController::class,'AssignStudentParent']);
    Route::get('admin/parent/assign_student_parent_delete/{student_id}',[ParentController::class,'AssignStudentParentDelete']);

    //Password url
    Route::get('admin/change_password',[UserController::class,'change_password']);
    Route::post('admin/change_password',[UserController::class,'update_change_password']);
    Route::get('admin/account',[UserController::class,'MyAccount']);
    Route::post('admin/account',[UserController::class,'UpdateMyAccountAdmin']);
     Route::get('admin/setting',[UserController::class,'Setting']);
    Route::post('admin/setting',[UserController::class,'UpdateSetting']);

    //class url
    Route::get('admin/class/list',[ClassController::class,'list']);
    Route::get('admin/class/add',[ClassController::class,'add']);
    Route::post('admin/class/add',[ClassController::class,'insert']);
    Route::get('admin/class/edit/{id}',[ClassController::class,'edit']);
    Route::post('admin/class/edit/{id}',[ClassController::class,'update']);
    Route::get('admin/class/delete/{id}',[ClassController::class,'delete']);

    //subject url
    Route::get('admin/subject/list',[SubjectController::class,'list']);
    Route::get('admin/subject/add',[SubjectController::class,'add']);
    Route::post('admin/subject/add',[SubjectController::class,'insert']);
    Route::get('admin/subject/edit/{id}',[SubjectController::class,'edit']);
    Route::post('admin/subject/edit/{id}',[SubjectController::class,'update']);
    Route::get('admin/subject/delete/{id}',[SubjectController::class,'delete']);

    //Assign Subject url
    Route::get('admin/assign_subject/list',[ClassSubjectController::class,'list']);
    Route::get('admin/assign_subject/add',[ClassSubjectController::class,'add']);
    Route::post('admin/assign_subject/add',[ClassSubjectController::class,'insert']);
    Route::get('admin/assign_subject/edit/{id}',[ClassSubjectController::class,'edit']);
    Route::post('admin/assign_subject/edit/{id}',[ClassSubjectController::class,'update']);
    Route::get('admin/assign_subject/delete/{id}',[ClassSubjectController::class,'delete']);
    Route::get('admin/assign_subject/edit_single/{id}',[ClassSubjectController::class,'edit_single']);
    Route::post('admin/assign_subject/edit_single/{id}',[ClassSubjectController::class,'update_single']);

    //AssignClass to Teacher
    Route::get('admin/assign_class_teacher/list',[AssignClassTeacherController::class,'list']);
    Route::get('admin/assign_class_teacher/add',[AssignClassTeacherController::class,'add']);
    Route::post('admin/assign_class_teacher/add',[AssignClassTeacherController::class,'insert']);
    Route::get('admin/assign_class_teacher/edit/{id}',[AssignClassTeacherController::class,'edit']);
    Route::post('admin/assign_class_teacher/edit/{id}',[AssignClassTeacherController::class,'update']);
    Route::get('admin/assign_class_teacher/edit_single/{id}',[AssignClassTeacherController::class,'edit_single']);
    Route::post('admin/assign_class_teacher/edit_single/{id}',[AssignClassTeacherController::class,'update_single']);
    Route::get('admin/assign_class_teacher/delete/{id}',[AssignClassTeacherController::class,'delete']);

    //Class Timetable
    Route::get('admin/class_timetable/list',[ClassTimetableController::class,'list']);
    Route::post('admin/class_timetable/get_subject',[ClassTimetableController::class,'get_subject']);
    Route::post('admin/class_timetable/add',[ClassTimetableController::class,'insert_update']);

    //Examination
    Route::get('admin/examination/exam/list',[ExaminationController::class,'exam_list']);
    Route::get('admin/examination/exam/add',[ExaminationController::class,'exam_add']);
    Route::post('admin/examination/exam/add',[ExaminationController::class,'exam_insert']);
    Route::get('admin/examination/exam/edit/{id}',[ExaminationController::class,'exam_edit']);
    Route::post('admin/examination/exam/edit/{id}',[ExaminationController::class,'exam_update']);
    Route::get('admin/examination/exam/delete/{id}',[ExaminationController::class,'exam_delete']);
    Route::get('admin/my_exam_result/print', [ExaminationController::class, 'myExamResultPrint']);


    //Exam Schedule
    Route::get('admin/examination/exam_schedule',[ExaminationController::class,'exam_schedule']);
    Route::post('admin/examination/exam_schedule_insert',[ExaminationController::class,'exam_schedule_insert']);
    Route::get('admin/examination/marks_register',[ExaminationController::class,'marks_register']);
    Route::post('admin/examination/submit_marks_register',[ExaminationController::class,'submit_marks_register']);
    Route::post('admin/examination/single_submit_marks_register',[ExaminationController::class,'single_submit_marks_register']);

    // Marks Grade
    Route::get('admin/examination/marks_grade',[ExaminationController::class,'marks_grade']);
    Route::get('admin/examination/marks_grade/add',[ExaminationController::class,'marks_grade_add']);
    Route::post('admin/examination/marks_grade/add',[ExaminationController::class,'marks_grade_insert']);
    Route::get('admin/examination/marks_grade/edit/{id}',[ExaminationController::class,'marks_grade_edit']);
    Route::post('admin/examination/marks_grade/edit/{id}',[ExaminationController::class,'marks_grade_update']);
    Route::get('admin/examination/marks_grade/delete/{id}',[ExaminationController::class,'marks_grade_delete']);

    //Attendance
    Route::get('admin/attendance/student',[AttendanceController::class,'AttendanceStudent']);
    Route::post('admin/attendance/student/save', [AttendanceController::class, 'AttendanceStudentSubmit']);
    Route::get('admin/attendance/report',[AttendanceController::class,'AttendanceReport']);
    Route::post('admin/attendance/report_export_excel',[AttendanceController::class, 'AttendanceReportExportExcel']);

    //Communicate
    Route::get('admin/communicate/notice_board',[CommunicateController::class,'NoticeBoard']);
    Route::get('admin/communicate/notice_board/add',[CommunicateController::class,'AddNoticeBoard']);
    Route::post('admin/communicate/notice_board/add',[CommunicateController::class,'InsertNoticeBoard']);
    Route::get('admin/communicate/notice_board/edit/{id}',[CommunicateController::class,'EditNoticeBoard']);
    Route::post('admin/communicate/notice_board/edit/{id}',[CommunicateController::class,'UpdateNoticeBoard']);
    Route::get('admin/communicate/notice_board/delete/{id}',[CommunicateController::class,'DeleteNoticeBoard']);
    Route::get('admin/communicate/send_email',[CommunicateController::class,'SendEmail']);
    Route::post('admin/communicate/send_email',[CommunicateController::class,'SendEmailUser']);
    Route::get('admin/communicate/search_user',[CommunicateController::class,'SearchUser']);

    //Homework
    Route::get('admin/homework/homework',[HomeworkController::class,'homework']);
    Route::get('admin/homework/homework/add',[HomeworkController::class,'add']);
    Route::post('admin/homework/homework/add',[HomeworkController::class,'insert']);
    Route::post('admin/ajax_get_subject',[HomeworkController::class,'ajax_get_subject']);
    Route::get('admin/homework/homework/edit/{id}',[HomeworkController::class,'edit']);
    Route::post('admin/homework/homework/edit/{id}',[HomeworkController::class,'update']);
    Route::get('admin/homework/homework/delete/{id}',[HomeworkController::class,'delete']);
    Route::get('admin/homework/homework/submitted/{id}',[HomeworkController::class,'submitted']);
    Route::get('admin/homework/homework_report',[HomeworkController::class,'homework_report']);

    //Fees Collection
    Route::get('admin/fees_collection/collect_fees',[FeesCollectionController::class,'collect_fees']);
    Route::get('admin/fees_collection/collect_fees/add_fees/{student_id}',[FeesCollectionController::class,'collect_fees_add']);
    Route::post('admin/fees_collection/collect_fees/add_fees/{student_id}',[FeesCollectionController::class,'collect_fees_insert']);
    Route::get('admin/fees_collection/collect_fees_report',[FeesCollectionController::class,'collect_fees_report']);
    Route::post('admin/fees_collection/export_collect_fees_report',[FeesCollectionController::class, 'export_collect_fees_report']);

});

Route::group(['middleware' => 'teacher'], function (){
    //Dashboard
    Route::get('teacher/dashboard',[DashboardController::class,'Dashboard']);

    //Password
    Route::get('teacher/change_password',[UserController::class,'change_password']);
    Route::post('teacher/change_password',[UserController::class,'update_change_password']);

    //Subject
    Route::get('teacher/my_class_subject',[AssignClassTeacherController::class,'MyClassSubject']);

    //Timetable
    Route::get('teacher/my_class_subject/class_timetable/{class_id}/{subject_id}',[ClassTimetableController::class,'MyTimetableTeacher']);
    Route::get('teacher/my_exam_timetable',[ExaminationController::class,'MyExamTimetableTeacher']);

    //Account
    Route::get('teacher/account',[UserController::class,'MyAccount']);
    Route::post('teacher/account',[UserController::class,'UpdateMyAccount']);

    //Student and Calendar
    Route::get('teacher/my_student',[StudentController::class,'MyStudent']);
    Route::get('teacher/my_calendar',[CalendarController::class,'MyCalendarTeacher']);

    //Examination Mark Register
    Route::get('teacher/marks_register',[ExaminationController::class,'marks_register_teacher']);
    Route::post('teacher/submit_marks_register',[ExaminationController::class,'submit_marks_register']);
    Route::post('teacher/single_submit_marks_register',[ExaminationController::class,'single_submit_marks_register']);
    Route::get('teacher/my_exam_result/print', [ExaminationController::class, 'myExamResultPrint']);

    //Attendance
    Route::get('teacher/attendance/student',[AttendanceController::class,'AttendanceStudentTeacher']);
    Route::post('teacher/attendance/student/save', [AttendanceController::class, 'AttendanceStudentSubmit']);
    Route::get('teacher/attendance/report',[AttendanceController::class,'AttendanceReportTeacher']);

    //Notice Board
    Route::get('teacher/my_notice_board',[CommunicateController::class,'MyNoticeBoardTeacher']);

    //Homework
    Route::get('teacher/homework/homework',[HomeworkController::class,'HomeworkTeacher']);
    Route::get('teacher/homework/homework/add',[HomeworkController::class,'addTeacher']);
    Route::post('teacher/ajax_get_subject',[HomeworkController::class,'ajax_get_subject']);
    Route::post('teacher/homework/homework/add',[HomeworkController::class,'insertTeacher']);
    Route::get('teacher/homework/homework/edit/{id}',[HomeworkController::class,'editTeacher']);
    Route::post('teacher/homework/homework/edit/{id}',[HomeworkController::class,'updateTeacher']);
    Route::get('teacher/homework/homework/delete/{id}',[HomeworkController::class,'deleteTeacher']);
    Route::get('teacher/homework/homework/submitted/{id}',[HomeworkController::class,'submittedTeacher']);
     Route::get(
        'teacher/homework/ai-grade/{id}',
        [HomeworkController::class,'teacherAiGradePdfHomework']
    );

    Route::get(
        'teacher/homework/ai-view/{id}',
        [HomeworkController::class,'teacherShowAiGrade']
    );

    Route::post(
        'teacher/homework/ai-delete/{id}',
        [HomeworkController::class,'teacherDeleteAiGrade']
    );

    Route::get(
        'teacher/homework/accreditation-export/{id}',
        [HomeworkController::class,'teacherExportAccreditationPdf']
    );

    Route::post(
        'teacher/homework/ai-approve/{id}',
        [HomeworkController::class,'teacherApproveAiGrade']
    );

    Route::get('teacher/rubric/list', [RubricController::class, 'rubricTeacherList']);
    Route::get('teacher/rubric/add', [RubricController::class, 'rubricTeacherAdd']);
    Route::post('teacher/rubric/insert', [RubricController::class, 'rubricTeacherInsert']);
    Route::get('teacher/rubric/edit/{id}', [RubricController::class, 'rubricTeacherEdit']);
    Route::post('teacher/rubric/update/{id}', [RubricController::class, 'rubricTeacherUpdate']);
    Route::get('teacher/rubric/delete/{id}', [RubricController::class, 'rubricTeacherDelete']);
    Route::post('teacher/rubric/reorder', [RubricController::class, 'rubricTeacherReorder']);
    Route::get('teacher/rubric/item/delete/{id}', [RubricController::class, 'teacherDeleteItem']);
});

Route::group(['middleware' => 'student'], function (){
    //Dashboard
    Route::get('student/dashboard',[DashboardController::class,'Dashboard']);

    //Password
    Route::get('student/change_password',[UserController::class,'change_password']);
    Route::post('student/change_password',[UserController::class,'update_change_password']);

    //Subject and Timetable
    Route::get('student/my_subject',[SubjectController::class,'MySubject']);
    Route::get('student/my_timetable',[ClassTimetableController::class,'MyTimetable']);
    Route::get('student/my_timetable_compact', [ClassTimetableController::class, 'MyTimetableCompact']);
    Route::get('student/my-detail-class-timetable/{subject_id}',[ClassTimetableController::class, 'studentMyDetailClassTimetable'])->name('student.my_detail_class_timetable');



    //Exam Timetable and Result
    Route::get('student/my_exam_timetable',[ExaminationController::class,'MyExamTimetable']);
    Route::get('student/my_exam_result',[ExaminationController::class,'MyExamResult']);
    Route::get('student/my_exam_result/print', [ExaminationController::class, 'myExamResultPrint']);


    //Calendar and Attendance
    Route::get('student/my_calendar',[CalendarController::class,'MyCalendar']);
    Route::get('student/my_attendance',[AttendanceController::class,'MyAttendanceStudent']);

    //Notice Board
    Route::get('student/my_notice_board',[CommunicateController::class,'MyNoticeBoardStudent']);

    //Account
    Route::get('student/account',[UserController::class,'MyAccount']);
    Route::post('student/account',[UserController::class,'UpdateMyAccountStudent']);
    //My Teacher
    Route::get('student/my_teacher',[TeacherController::class,'MyTeacher']);

    //Homework
    Route::get('student/my_homework',[HomeworkController::class,'HomeworkStudent']);
    Route::get('student/my_homework/submit_homework/{homework_id}',[HomeworkController::class,'SubmitHomework']);
    Route::post('student/my_homework/submit_homework/{homework_id}',[HomeworkController::class,'SubmitHomeworkInsert']);
    Route::get('student/my_submitted_homework',[HomeworkController::class,'HomeworkSubmittedStudent']);

    //Fees Collection
    Route::get('student/fees_collection',[FeesCollectionController::class,'CollectFeesStudent']);
    Route::post('student/fees_collection',[FeesCollectionController::class,'CollectFeesStudentPayment']);
    Route::post('student/fees_collection', [FeesCollectionController::class, 'CollectFeesStudentPayment']);
    Route::get('student/paypal/payment-error',[FeesCollectionController::class, 'PaymentError']);
    Route::get('student/paypal/payment-success',[FeesCollectionController::class, 'PaymentSuccess']);
    Route::get('student/stripe/payment-error', [FeesCollectionController::class, 'PaymentError']);
    Route::get('student/stripe/payment-success', [FeesCollectionController::class, 'PaymentSuccessStripe']);
});

Route::group(['middleware' => 'parent'], function (){
    //Dashboard
    Route::get('parent/dashboard',[DashboardController::class,'Dashboard']);

    //Password
    Route::get('parent/change_password',[UserController::class,'change_password']);
    Route::post('parent/change_password',[UserController::class,'update_change_password']);

    //Account
    Route::get('parent/account',[UserController::class,'MyAccount']);
    Route::post('parent/account',[UserController::class,'UpdateMyAccountParent']);

    //Student Subject and Timetable
    Route::get('parent/my_student',[ParentController::class,'myStudentParent']);
    Route::get('parent/my_student/subject/class_timetable/{class_id}/{subject_id}/{student_id}',[ClassTimetableController::class,'MyTimetableParent']);
    Route::get('parent/my_student/subject/{student_id}',[SubjectController::class,'ParentStudentSubject']);
    Route::get('parent/my_student/my_calendar/{student_id}',[CalendarController::class,'MyCalendarParent']);

    //Exam Timetable and Result
    Route::get('parent/my_student/exam_timetable/{student_id}',[ExaminationController::class,'ParentMyExamTimetable']);
    Route::get('parent/my_student/my_exam_result/{student_id}',[ExaminationController::class,'ParentMyExamResult']);
    Route::get('parent/my_exam_result/print', [ExaminationController::class, 'myExamResultPrint']);

    Route::get('parent/my_student/my_teacher/{student_id}', [TeacherController::class, 'MyTeacherParent']);



    //Notice Board
    Route::get('parent/my_notice_board',[CommunicateController::class,'MyNoticeBoardParent']);
    Route::get('parent/my_student_notice_board',[CommunicateController::class,'MyStudentNoticeBoardParent']);

    //Attendance
    Route::get('parent/my_student/attendance/{student_id}',[AttendanceController::class,'MyAttendanceParent']);

    //Homework
    Route::get('parent/my_student/homework/{id}',[HomeworkController::class,'HomeworkStudentParent']);
    Route::get('parent/my_student/submitted_homework/{id}',[HomeworkController::class,'SubmittedHomeworkStudentParent']);

    //Fee Collection
    Route::get('parent/my_student/fees_collection/{student_id}',[FeesCollectionController::class,'CollectFeesStudentParent']);
    Route::post('parent/my_student/fees_collection/{student_id}',[FeesCollectionController::class,'CollectFeesStudentPaymentParent']);
    Route::get('parent/paypal/payment-error/{student_id}',[FeesCollectionController::class,'PaymentErrorParent']);
    Route::get('parent/paypal/payment-success/{student_id}',[FeesCollectionController::class,'PaymentSuccessParent']);
    Route::get('parent/stripe/payment-error/{student_id}',[FeesCollectionController::class,'PaymentErrorParent']);
    Route::get('parent/stripe/payment-success/{student_id}',[FeesCollectionController::class,'PaymentSuccessStripeParent']);

});

