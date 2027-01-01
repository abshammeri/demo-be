<?php

use App\Models\Note;
use App\Support\AppInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home', [
    'info' => AppInfo::get(),
    'notes' => Note::latest('id')->limit(20)->get(['id', 'body', 'file_name']),
]));

Route::post('/notes', function (Request $request) {
    $request->validate([
        'body' => ['required', 'string', 'max:255'],
        'file' => ['nullable', 'file', 'max:1024'],
    ]);
    $file = $request->file('file');

    Note::create([
        'body' => $request->input('body'),
        'file_path' => $file?->store('notes'),
        'file_name' => $file?->getClientOriginalName(),
    ]);

    return back();
});

Route::get('/notes/{note}/file', function (Note $note) {
    abort_unless($note->file_path && Storage::exists($note->file_path), 404);

    return Storage::download($note->file_path, $note->file_name);
});
