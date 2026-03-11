<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Challenge;
use Illuminate\Support\Facades\Storage;

class ChallengeController extends Controller
{
    //
    public function index()
    {
        $challenges = Challenge::all();
        return view('challenges.index', compact('challenges'));
    }

    public function create()
    {
        return view('challenges.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hint' => 'required',
            'file' => 'required|mimes:txt'
        ]);

        $originalName = pathinfo($request->file('name'), PATHINFO_FILENAME);

        $filename = $request->file('file')->getClientOriginalName();
        $path = $request->file('file')->storeAs('public/challenges', $filename);

        Challenge::create([
            'hint' => $request->hint,
            'file_path' => $path
        ]);

        return redirect()->route('challenges.index')->with('success', 'Challenge đã được tạo!');
    }

    public function play($id)
    {
        $challenge = Challenge::findOrFail($id);
        return view('challenges.play', compact('challenge'));
    }

    public function answer(Request $request, $id)
    {
        $challenge = Challenge::findOrFail($id);

        $request->validate([
            'answer' => 'required'
        ]);

        $filename = basename($challenge->file_path, '.txt'); 

        if (trim(strtolower($request->answer)) === strtolower($filename)) {

            $content = Storage::get($challenge->file_path);

            return view('challenges.correct', compact('content'));
        }

        return back()->with('error', 'Sai đáp án!');
    }
    public function destroy($id)
{
    $challenge = Challenge::findOrFail($id);

    if(file_exists(public_path($challenge->file_path))) {
        unlink(public_path($challenge->file_path));
    }

    $challenge->delete();

    return redirect()->route('challenges.index')
                     ->with('success', 'Challenge đã được xóa!');
}
}
