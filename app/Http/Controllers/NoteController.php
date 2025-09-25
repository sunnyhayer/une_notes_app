<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NoteController extends Controller
{
    
    public function index()
    {
        $notes = Note::forUser(Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

  
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:now',
            'status' => 'in:Pending,Processing,Completed,Cancelled',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $note = Note::create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'status' => $request->status ?? 'Pending',
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Note created successfully!');
    }

 
    public function show(Note $note)
    {
        // Ensure user can only view their own notes
        if ($note->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to note.');
        }

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        // Ensure user can only edit their own notes
        if ($note->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to note.');
        }

        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        // Ensure user can only update their own notes
        if ($note->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to note.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'status' => 'in:Pending,Processing,Completed,Cancelled',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $note->update([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'status' => $request->status,
        ]);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Note updated successfully!');
    }

    /**
     * delete note
     */
    public function destroy(Note $note)
    {
        // Ensure user can only delete their own notes
        if ($note->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to note.');
        }

        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Note deleted successfully!');
    }
}