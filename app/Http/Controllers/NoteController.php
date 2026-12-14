<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        return view('notes.index', compact('notes'));
    }

    public function show($id)
    {
        return view('notes.show', compact('id'));
    }

    public function create()
    {

        return view('notes.create');
    }

    

}
