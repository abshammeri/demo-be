<?php

use App\Models\Note;
use App\Support\AppInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home', [
    'info' => AppInfo::get(),
    'notes' => Note::latest('id')->limit(20)->get(['id', 'body']),
]));

Route::post('/notes', function (Request $request) {
    Note::create($request->validate(['body' => ['required', 'string', 'max:255']]));

    return back();
});
