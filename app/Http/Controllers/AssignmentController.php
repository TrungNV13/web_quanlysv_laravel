<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::all();
        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        return view('assignments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file' => 'required|file|max:10240' 
        ]);

        $filename = $request->file('file')->getClientOriginalName();
        $path = $request->file('file')->storeAs('public/assignments', $filename);

        Assignment::create([
            'title' => $request->title,
            'file_path' => $path,
            'teacher_id' => auth()->user()->id
        ]);

        return redirect()->route('assignments.index')->with('success', 'Bài tập đã được tải lên.');
    }

    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);

        if ($assignment->file_path) {
            Storage::delete($assignment->file_path);
        }

        $assignment->delete();

        return back()->with('success', 'Bài tập đã bị xóa.');
    }

    public function download($id)
    {
        $assignment = Assignment::findOrFail($id);

        return Storage::download($assignment->file_path);
    }
}
