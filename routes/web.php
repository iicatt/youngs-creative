<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Inquiry;

Route::get('/', function () {
    $projects = Project::where('is_featured', true)->latest()->take(6)->get();
    return view('home', compact('projects'));
});

Route::get('/work', function () {
    $projects = Project::latest()->get();
    return view('portfolio', compact('projects'));
});

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'service' => 'nullable|array',
        'description' => 'nullable|string',
        'budget' => 'nullable|string',
        'timeline' => 'nullable|string',
        'website' => 'nullable|string',
        'source' => 'nullable|string',
    ]);

    Inquiry::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'services' => $validated['service'] ?? null, 
        'description' => $validated['description'],
        'budget' => $validated['budget'],
        'timeline' => $validated['timeline'],
        'website' => $validated['website'],
        'source' => $validated['source'],
    ]);

    return redirect('/contact')->with('success', 'Inquiry sent! We will craft the unexpected together soon.');
});