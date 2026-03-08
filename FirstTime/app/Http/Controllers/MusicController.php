<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function index()
    {
        $allSongs = Song::all(); // Uses the OOP Model
        return view('music.index', compact('allSongs'));
    }

    public function create()
    {
        return view('music.create'); // Loads the form
    }

  public function store(Request $request)
    {
        Song::create($request->all());
        // Redirect with a success message
        return redirect()->route('music.index')->with('success', 'Song added to gallery!');
    }

    // --- NEW: SHOW THE EDIT FORM ---
    public function edit($id)
    {
        // Finds the song by ID or fails if not found
        $song = Song::findOrFail($id); 
        return view('music.edit', compact('song'));
    }

    // --- NEW: SAVE THE UPDATED DATA ---
    public function update(Request $request, $id)
    {
        $song = Song::findOrFail($id);
        $song->update($request->all());
        // Redirect with a success message
        return redirect()->route('music.index')->with('success', 'Song updated successfully!');
    }

    public function destroy($id)
    {
        $song = Song::findOrFail($id);
        $song->delete();
        // Redirect with a success message
        return redirect()->route('music.index')->with('success', 'Song removed from gallery.');
    }
}