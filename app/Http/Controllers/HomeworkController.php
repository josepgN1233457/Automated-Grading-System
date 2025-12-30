<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\ClassSubjectModel;
use App\Models\HomeworkModel;
use App\Models\AssignClassTeacherModel;
use App\Models\HomeworkSubmitModel;
use App\Models\User;
use App\Services\OcrTextService;
use App\Services\AiGradingService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\RubricFactory;
use App\Models\GradingAuditLog;
use Illuminate\Support\Facades\Auth;
use App\Models\RubricItem;
use App\Models\Rubric;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class HomeworkController extends Controller
{
    public function homework_report()
    {
        $data['getRecord'] = HomeworkSubmitModel::getHomeworkReport();
        $data['header_title'] = "Homework Report";
        return view('admin.homework.report', $data);
    }

    public function homework()
    {
        return view('admin.homework.list', [
            'getRecord' => HomeworkModel::getRecord(),
            'header_title' => 'Homework'
        ]);
    }

    public function add()
    {
        return view('admin.homework.add', [
            'getClass' => ClassModel::getClass(),
            'rubrics'  => Rubric::orderBy('name')->get(),
            'header_title' => 'Add New Homework'
        ]);
    }

    public function ajax_get_subject(Request $request)
    {
        $class_id = $request->class_id;
        $getSubject = ClassSubjectModel::MySubject($class_id);
        $html = '';
        $html = '<option value="">Select Subject</option>';
        foreach ($getSubject as $value) {
            $html .= '<option value="'.$value->subject_id.'">'.$value->subject_name.'</option>';
        }

        $json['success'] = $html;
        echo json_encode($json);
    }

    public function insert(Request $request)
    {
        $homework = new HomeworkModel();

        $homework->class_id        = $request->class_id;
        $homework->subject_id      = $request->subject_id;
        $homework->rubric_id       = $request->rubric_id;   // 🔴 IMPORTANT
        $homework->homework_date   = $request->homework_date;
        $homework->submission_date = $request->submission_date;
        $homework->description     = $request->description;
        $homework->created_by      = Auth::id();

        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filename = strtolower(date('Ymd') . Str::random(20)) . '.' .
                        $file->getClientOriginalExtension();
            $file->move('upload/homework/', $filename);
            $homework->document_file = $filename;
        }

        $homework->save();

        return redirect('admin/homework/homework')
            ->with('success','Homework successfully created');
    }

    public function edit($id)
    {
        $record = HomeworkModel::getSingle($id);

        return view('admin.homework.edit', [
            'getRecord' => $record,
            'getClass'  => ClassModel::getClass(),
            'getSubject'=> ClassSubjectModel::MySubject($record->class_id),
            'rubrics'   => Rubric::orderBy('name')->get(),
            'header_title' => 'Edit Homework'
        ]);
    }

    public function update(Request $request, $id)
    {
        $homework = HomeworkModel::getSingle($id);

        $homework->class_id        = $request->class_id;
        $homework->subject_id      = $request->subject_id;
        $homework->rubric_id       = $request->rubric_id;
        $homework->homework_date   = $request->homework_date;
        $homework->submission_date = $request->submission_date;
        $homework->description     = $request->description;

        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filename = strtolower(date('Ymd') . Str::random(20)) . '.' .
                        $file->getClientOriginalExtension();
            $file->move('upload/homework/', $filename);
            $homework->document_file = $filename;
        }

        $homework->save();

        return redirect('admin/homework/homework')
            ->with('success','Homework successfully updated');
    }

    public function delete($id)
    {
        $homework = HomeworkModel::getSingle($id);
        $homework->is_delete = 1;
        $homework->save();

        return back()->with('success','Homework successfully deleted');
    }

    /* =========================================================
       SECTION 2: ADMIN – SUBMISSIONS
    ========================================================= */

    public function submitted($homework_id)
    {
        return view('admin.homework.submitted', [
            'homework_id' => $homework_id,
            'getRecord'   => HomeworkSubmitModel::getRecord($homework_id),
            'header_title'=> 'Submitted Homework'
        ]);
    }


    //Teacher Homework
    public function HomeworkTeacher()
    {
        $class_ids = array();
        $getClass = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::user()->id);
        foreach ($getClass as $class)
        {
            $class_ids[] = $class->class_id;
        }

        $data['getRecord'] = HomeworkModel::getRecordTeacher($class_ids);
        $data['header_title'] = "Homework";
        return view('teacher.homework.list', $data);
    }

    public function addTeacher()
    {
        $data['getClass'] = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::user()->id);
        $data['rubrics'] = Rubric::orderBy('name')->get();
        $data['header_title'] = "add Homework";
        return view('teacher.homework.add', $data);
    }

    public function insertTeacher(Request $request)
    {
        $homework = new HomeworkModel();
        $homework->class_id = trim($request->class_id);
        $homework->subject_id = trim($request->subject_id);
        $homework->rubric_id       = $request->rubric_id;
        $homework->homework_date = trim($request->homework_date);
        $homework->submission_date = trim($request->submission_date);
        $homework->description = trim($request->description);
        $homework->created_by = Auth::user()->id;

        if (!empty($request->file('document_file'))) {
            $ext = $request->file('document_file')->getClientOriginalExtension();
            $file = $request->file('document_file');
            $randomStr = date('Ymd') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/homework/', $filename);

            $homework->document_file = $filename;
        }

        $homework->save();

        return redirect('teacher/homework/homework')->with('success', 'Homework successfully created');
    }

    public function editTeacher($id)
    {
        $getRecord = HomeworkModel::getSingle($id);
        $data['getClass'] = AssignClassTeacherModel::getMyClassSubjectGroup(Auth::user()->id);
        $data['rubrics'] = Rubric::orderBy('name')->get();
        $data['getRecord'] = $getRecord;
        $data['getSubject'] = ClassSubjectModel::MySubject($getRecord->class_id);
        $data['header_title'] = "Edit Homework";
        return view('teacher.homework.edit', $data);
    }


    public function updateTeacher(Request $request, $id)
    {
        $homework = HomeworkModel::getSingle($id);

        $homework->class_id = trim($request->class_id);
        $homework->subject_id = trim($request->subject_id);
        $homework->rubric_id       = $request->rubric_id;
        $homework->homework_date = trim($request->homework_date);
        $homework->submission_date = trim($request->submission_date);
        $homework->description = trim($request->description);

        if (!empty($request->file('document_file'))) {
            $ext = $request->file('document_file')->getClientOriginalExtension();
            $file = $request->file('document_file');
            $randomStr = date('Ymd') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/homework/', $filename);

            $homework->document_file = $filename;
        }

        $homework->save();

        return redirect('teacher/homework/homework')->with('success', 'Homework successfully updated');
    }

    public function deleteTeacher($id)
    {
        $homework = HomeworkModel::getSingle($id);
        $homework->is_delete = 1;
        $homework->save();

        return redirect()->back()->with('success', 'Homework successfully deleted');
    }

    public function submittedTeacher($homework_id)
    {
        $homework = HomeworkModel::getSingle($homework_id);

        if ($homework) {
            $data['homework_id'] = $homework_id;
            $data['getRecord'] = HomeworkSubmitModel::getRecord($homework_id); // ← maybe you meant submitted records?
            $data['header_title'] = "Submitted Homework for ";
            return view('teacher.homework.submitted', $data);
        }

        return redirect()->back()->with('error', 'Homework not found');
    }

    //Student Homework
    public function HomeworkStudent()
    {
        $data['getRecord'] = HomeworkModel::getRecordStudent(Auth::user()->class_id, Auth::user()->id);
        $data['header_title'] = "My Homework";
        return view('student.homework.list', $data);
    }


    public function SubmitHomework($homework_id)
    {
        $data['getRecord'] = HomeworkModel::getSingle($homework_id);
        $data['header_title'] = "Submit My Homework";
        return view('student.homework.submit', $data);
    }

    public function SubmitHomeworkInsert($homework_id, Request $request)
    {
        $homework = new HomeworkSubmitModel();
        $homework->homework_id = $homework_id;
        $homework->student_id = Auth::user()->id;
        $homework->description = trim($request->description);

        if (!empty($request->file('document_file'))) {
            $ext = $request->file('document_file')->getClientOriginalExtension();
            $file = $request->file('document_file');
            $randomStr = date('Ymd') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move('upload/homework/', $filename);

            $homework->document_file = $filename;
        }

        $homework->save();

        return redirect('student/my_homework')->with('success', 'Homework successfully submitted');
    }

    public function HomeworkSubmittedStudent(Request $request)
    {
        $data['getRecord'] = HomeworkSubmitModel::getRecordStudent( Auth::user()->id);
        $data['header_title'] = "My Submitted Homework";
        return view('student.homework.submitted_list', $data);
    }

    public function HomeworkStudentParent($student_id)
    {
        $getStudent = User::getSingle($student_id);
        $data['getRecord'] = HomeworkModel::getRecordStudent($getStudent->class_id,$getStudent->id);
        $data['header_title'] = "My Student Homework";
        $data['getStudent'] = $getStudent;
        return view('parent.homework.list', $data);
    }

    public function SubmittedHomeworkStudentParent($student_id)
    {
        $getStudent = User::getSingle($student_id);
        $data['getRecord'] = HomeworkSubmitModel::getRecordStudent( $getStudent->id);
        $data['header_title'] = "My Student Submitted Homework";
        $data['getStudent'] = $getStudent;
        return view('parent.homework.submitted_list', $data);
    }

   public function aiGradePdfHomework($id)
{
    set_time_limit(180);

     $submission = HomeworkSubmitModel::findOrFail($id);
     $homework   = HomeworkModel::findOrFail($submission->homework_id);


    if (!$homework->rubric_id) {
        return back()->with('error', 'No rubric assigned to this homework.');
    }

    // 1️⃣ OCR extraction (PDF → TEXT + DIAGRAM MARKERS)
    $content = OcrTextService::extractText(
        public_path('upload/homework/' . $submission->document_file)
    );

    if (!$content) {
        return back()->with('error', 'Unable to read PDF content.');
    }

    // 2️⃣ Load rubric from DB
    $rubric = RubricItem::where('rubric_id', $homework->rubric_id)
                ->orderBy('order')
                ->get();

    if ($rubric->isEmpty()) {
        return back()->with('error', 'Rubric has no criteria.');
    }

    // 3️⃣ Build rubric text
    $rubricText = $rubric->map(function ($r) {
        return "- {$r->key}: {$r->title} (max {$r->max})";
    })->implode("\n");

    // 4️⃣ FINAL PROMPT (DIAGRAM-AWARE)
$prompt = "
You are a university lecturer grading a project.

STRICT RULES:
- Use ONLY the rubric below
- Use KEYS exactly as written
- Missing section = score 0
- Score must NOT exceed max
- For diagram/image-based sections (Gantt, WBS, Network Diagram),
  infer meaning from structure and labels
- Return JSON ONLY

JSON FORMAT:
{
  \"sections\": {
    \"group_information\": { \"score\": 8, \"confidence\": 0.9 }
  },
  \"total\": 85
}

RUBRIC:
{$rubricText}

CONTENT:
".substr($content, 0, 12000);

    // 5️⃣ Call OpenAI
    try {
        $ai = collect(AiGradingService::gradeWithRubric($prompt));
    } catch (\Throwable $e) {
        return back()->with('error', 'AI grading failed: '.$e->getMessage());
    }

    // 6️⃣ Normalize results
    $aiSections = collect($ai->get('sections', []));
    $finalSections = [];
    $total = 0;

    foreach ($rubric as $r) {
        $rawScore = (int) ($aiSections[$r->key]['score'] ?? 0);
        $score = min($rawScore, $r->max);

        $finalSections[$r->key] = [
            'title'      => $r->title,
            'score'      => $score,
            'confidence' => (float) ($aiSections[$r->key]['confidence'] ?? 1.0),
            'max'        => $r->max,
        ];

        $total += $score;
    }

    // 7️⃣ Save + Audit (SAFE)
    DB::transaction(function () use ($submission, $finalSections, $total) {

        $before = $submission->ai_score;

        $submission->update([
            'ai_score'    => $total,
            'ai_sections' => $finalSections,
            'ai_graded'   => true,
        ]);

        GradingAuditLog::create([
            'homework_submit_id' => $submission->id,
            'action'             => 'AI_GRADED',
            'before_score'       => $before,
            'after_score'        => $total,
            'changed_by'         => 'AI',
            'reason'             => 'OpenAI OCR + diagram-aware rubric grading',
        ]);
    });

    return back()->with('success', 'AI grading completed successfully.');
}
    /* =========================================================
       SECTION 4: AI REVIEW / APPROVAL
    ========================================================= */

    public function showAiGrade($id)
    {
        $submission = HomeworkSubmitModel::findOrFail($id);
        $homework   = HomeworkModel::findOrFail($submission->homework_id);

        $rubric = RubricItem::where('rubric_id',$homework->rubric_id)
                    ->orderBy('order')
                    ->get();

        return view('admin.homework.ai_grade', compact('submission','rubric'));
    }

    public function approveAiGrade(Request $request, $id)
    {
        $submission = HomeworkSubmitModel::findOrFail($id);

        $sections = collect($submission->ai_sections ?? []);
        $teacherScores = collect($request->teacher_score ?? []);
        $final = 0;

        $sections = $sections->map(function ($section, $key) use ($teacherScores, &$final) {
            if ($teacherScores->has($key)) {
                $section['teacher_score'] = (int)$teacherScores[$key];
                $final += (int)$teacherScores[$key];
            }
            return $section;
        });

        DB::transaction(function () use ($submission,$sections,$final) {
            GradingAuditLog::create([
                'homework_submit_id'=>$submission->id,
                'action'=>'TEACHER_EDITED',
                'before_score'=>$submission->ai_score,
                'after_score'=>$final,
                'changed_by'=>auth()->user()->name,
                'reason'=>'Lecturer adjustment'
            ]);

            $submission->update([
                'final_score'=>$final,
                'ai_sections'=>$sections->toArray(),
                'ai_approved'=>true,
            ]);
        });

        return back()->with('success','Grade approved');
    }

    /* =========================================================
       SECTION 5: DELETE AI GRADE
    ========================================================= */

    public function deleteAiGrade($id)
    {
        $submission = HomeworkSubmitModel::findOrFail($id);

        DB::transaction(function () use ($submission) {
            GradingAuditLog::create([
                'homework_submit_id'=>$submission->id,
                'action'=>'AI_GRADE_DELETED',
                'before_score'=>$submission->ai_score,
                'after_score'=>null,
                'changed_by'=>auth()->user()->name,
                'reason'=>'AI grade manually removed'
            ]);

            $submission->update([
                'ai_score'=>null,
                'final_score'=>null,
                'ai_sections'=>null,
                'ai_graded'=>false,
                'ai_approved'=>false,
            ]);
        });

        return back()->with('success','AI grade removed');
    }

    public function exportAccreditationPdf($id)
    {
        $submission = HomeworkSubmitModel::with('student')->findOrFail($id);
        $homework   = HomeworkModel::findOrFail($submission->homework_id);

        if (!$homework->rubric_id) {
            return back()->with('error', 'No rubric assigned to this homework.');
        }

        // Load rubric from DB (same as AI grading)
        $rubric = RubricItem::where('rubric_id', $homework->rubric_id)
                    ->orderBy('order')
                    ->get();

        // Safety: ensure AI grading exists
        if (!$submission->ai_sections) {
            return back()->with('error', 'AI grading not available for this submission.');
        }

        $pdf = Pdf::loadView(
            'admin.homework.accreditation_pdf',
            [
                'submission' => $submission,
                'rubric'     => $rubric,
            ]
        )->setPaper('A4');

        return $pdf->download(
            'Accreditation_Report_'.$submission->id.'.pdf'
        );
    }

    public function teacherAiGradePdfHomework($id)
{
    set_time_limit(180);

    // Load submission + homework
    $submission = HomeworkSubmitModel::with('homework')->findOrFail($id);

    // 🔐 Ownership check (teacher must own class)
    if (!$this->teacherOwnsSubmission($submission)) {
        abort(403, 'Unauthorized AI grading access');
    }

    $homework = $submission->homework;

    if (!$homework || !$homework->rubric_id) {
        return back()->with('error', 'No rubric assigned to this homework.');
    }

    // OCR extract from PDF
    $content = OcrTextService::extractText(
        public_path('upload/homework/' . $submission->document_file)
    );

    if (!$content) {
        return back()->with('error', 'Unable to read PDF content.');
    }

    // Load rubric items
    $rubric = RubricItem::where('rubric_id', $homework->rubric_id)
        ->orderBy('order')
        ->get();

    if ($rubric->isEmpty()) {
        return back()->with('error', 'Rubric has no criteria.');
    }

    // Build rubric text
    $rubricText = $rubric->map(function ($r) {
        return "- {$r->key}: {$r->title} (max {$r->max})";
    })->implode("\n");

    // Strict grading prompt
    $prompt = "
You are a university lecturer grading a project.

STRICT RULES:
- Use ONLY the rubric below
- Use KEYS exactly as written
- Missing section = score 0
- Score must NOT exceed max
- For diagram/image-based sections (Gantt, WBS, Network Diagram),
  infer meaning from structure and labels
- Return JSON ONLY

JSON FORMAT:
{
  \"sections\": {
    \"group_information\": { \"score\": 8, \"confidence\": 0.9 }
  },
  \"total\": 85
}

RUBRIC:
{$rubricText}

CONTENT:
" . substr($content, 0, 12000);

    try {
        $ai = collect(AiGradingService::gradeWithRubric($prompt));
    } catch (\Throwable $e) {
        return back()->with('error', 'AI grading failed: ' . $e->getMessage());
    }

    $aiSections = collect($ai->get('sections', []));
    $finalSections = [];
    $total = 0;

    foreach ($rubric as $r) {
        $rawScore = (int) ($aiSections[$r->key]['score'] ?? 0);
        $score = min($rawScore, $r->max);

        $finalSections[$r->key] = [
            'title'      => $r->title,
            'score'      => $score,
            'confidence' => (float) ($aiSections[$r->key]['confidence'] ?? 1.0),
            'max'        => $r->max,
        ];

        $total += $score;
    }

    // Save results + audit
    DB::transaction(function () use ($submission, $finalSections, $total) {

        $before = $submission->ai_score;

        $submission->update([
            'ai_score'    => $total,
            'ai_sections' => $finalSections,
            'ai_graded'   => true,
        ]);

        GradingAuditLog::create([
            'homework_submit_id' => $submission->id,
            'action'             => 'AI_GRADED',
            'before_score'       => $before,
            'after_score'        => $total,
            'changed_by'         => auth()->user()->name,
            'reason'             => 'Teacher AI rubric grading',
        ]);
    });

    return back()->with('success', 'AI grading completed successfully.');
}

public function teacherShowAiGrade($id)
{
    $submission = HomeworkSubmitModel::findOrFail($id);
    $submission->load('homework');

    if (!$this->teacherOwnsSubmission($submission)) {
        abort(403);
    }

    $rubric = RubricItem::where(
        'rubric_id',
        $submission->homework->rubric_id
    )->orderBy('order')->get();

    return view('teacher.homework.ai_grade', compact('submission','rubric'));
}
public function teacherDeleteAiGrade($id)
{
    $submission = HomeworkSubmitModel::findOrFail($id);
    $submission->load('homework');

    if (!$this->teacherOwnsSubmission($submission)) {
        abort(403);
    }

    DB::transaction(function () use ($submission) {
        GradingAuditLog::create([
            'homework_submit_id' => $submission->id,
            'action' => 'AI_GRADE_DELETED',
            'changed_by' => auth()->user()->name,
            'reason' => 'Teacher removed AI grade',
        ]);

        $submission->update([
            'ai_score' => null,
            'final_score' => null,
            'ai_sections' => null,
            'ai_graded' => false,
            'ai_approved' => false,
        ]);
    });

    return back()->with('success', 'AI grade removed.');
}
public function teacherExportAccreditationPdf($id)
{
    $submission = HomeworkSubmitModel::with('student')->findOrFail($id);
    $submission->load('homework');

    if (!$this->teacherOwnsSubmission($submission)) {
        abort(403);
    }

    if (!$submission->ai_sections) {
        return back()->with('error', 'AI grading not available.');
    }

    $rubric = RubricItem::where(
        'rubric_id',
        $submission->homework->rubric_id
    )->orderBy('order')->get();

    $pdf = Pdf::loadView('teacher.homework.accreditation_pdf', [
        'submission' => $submission,
        'rubric' => $rubric,
    ]);

    return $pdf->download(
        'Accreditation_Report_'.$submission->id.'.pdf'
    );
}
public function teacherApproveAiGrade(Request $request, $id)
{
    $submission = HomeworkSubmitModel::findOrFail($id);
    $submission->load('homework');

    // 🔐 Ownership check
    if (!$this->teacherOwnsSubmission($submission)) {
        abort(403, 'Unauthorized approval access');
    }

    if (!$submission->ai_sections) {
        return back()->with('error', 'AI grading not available.');
    }

    $sections = collect($submission->ai_sections);
    $teacherScores = collect($request->teacher_score ?? []);
    $finalScore = 0;

    // 🧮 Apply teacher adjustments
    $sections = $sections->map(function ($section, $key) use ($teacherScores, &$finalScore) {

        if ($teacherScores->has($key)) {
            $score = (int) $teacherScores[$key];

            // Safety clamp
            $score = min($score, $section['max']);

            $section['teacher_score'] = $score;
            $finalScore += $score;
        } else {
            $finalScore += (int) $section['score'];
        }

        return $section;
    });

    DB::transaction(function () use ($submission, $sections, $finalScore) {

        GradingAuditLog::create([
            'homework_submit_id' => $submission->id,
            'action'             => 'TEACHER_APPROVED',
            'before_score'       => $submission->ai_score,
            'after_score'        => $finalScore,
            'changed_by'         => auth()->user()->name,
            'reason'             => 'Teacher approval',
        ]);

        $submission->update([
            'final_score' => $finalScore,
            'ai_sections' => $sections->toArray(),
            'ai_approved' => true,
        ]);
    });

     return back()->with ('success', 'Grade approved.');
}
private function teacherOwnsSubmission($submission)
{
    $classIds = AssignClassTeacherModel::getMyClassSubjectGroup(auth()->id())
        ->pluck('class_id')
        ->toArray();

    if (!$submission->relationLoaded('homework')) {
        $submission->load('homework');
    }

    return in_array($submission->homework->class_id, $classIds);
}

}
