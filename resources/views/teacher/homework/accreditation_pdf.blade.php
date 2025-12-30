<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; }
    </style>
</head>
<body>

<h2 align="center">Accreditation Grading Report</h2>

<h4>Student Information</h4>
<p>
Name: {{ $submission->student->name ?? 'N/A' }} <br>
Submission ID: {{ $submission->id }}
</p>

<h4>Rubric & Scores</h4>

<table>
<tr>
    <th>Criterion</th>
    <th>Score</th>
    <th>Confidence</th>
</tr>

@foreach(collect($submission->ai_sections ?? []) as $key => $s)
<tr>
    <td>{{ ucfirst(str_replace('_',' ',$key)) }}</td>
    <td>{{ $s['teacher_score'] ?? $s['score'] ?? 0 }}</td>
    <td>
        {{ isset($s['confidence']) ? round($s['confidence'] * 100) . '%' : '-' }}
    </td>
</tr>
@endforeach
</table>

<h4>Final Score</h4>
<p>
<strong>
{{ $submission->final_score ?? $submission->ai_score }}/100
</strong>
</p>

<p>
This report was generated using an AI-assisted rubric-based grading system
with lecturer approval.
</p>

</body>
</html>
