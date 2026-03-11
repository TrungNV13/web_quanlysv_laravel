<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    //
     public function store(Request $request, $assignmentId)
    {
        $request->validate([
            'file' => 'required'
        ]);

        $filename = $request->file('file')->getClientOriginalName();
        $path = $request->file('file')->storeAs('public/submissions', $filename);

        Submission::create([
            'assignment_id' => $assignmentId,
            'student_id' => auth()->user()->id,
            'file_path' => $path
        ]);

        return back();
    }

    public function index($assignmentId)
    {
        $submissions = Submission::with('student')
        ->where('assignment_id', $assignmentId)
        ->get();

        return view('submissions.index', compact('submissions'));
    }
    public function download($submissionId)
    {
        $submission = Submission::findOrFail($submissionId);

        if (!Storage::exists($submission->file_path)) {
            abort(404, "File không tồn tại.");
        }

        return Storage::download($submission->file_path);
    }
}
