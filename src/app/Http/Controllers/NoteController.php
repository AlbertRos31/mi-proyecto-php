<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function show(Note $note):View
    {
        return view('notes.show', compact('note'));
    }

    public function index():View
    {
        $notes = Note::all();
        return view('notes.index', compact('notes'));
    }

    public function create():View
    {
        return view('notes.create');
    }

    public function store(Request $request):RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['nullable', 'date'],
        ]);

        $data['done'] = $request->boolean('done');

        Note::create($data);

        return redirect()->route('note.index');
    }

    public function edit(Note $note):View
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note):RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['nullable', 'date'],
        ]);

        $data['done'] = $request->boolean('done');

        $note->update($data);

        return redirect()->route('note.index');
    }

    public function destroy(Note $note):RedirectResponse
    {
        $note->delete();

        return redirect()->route('note.index');
    }
}
