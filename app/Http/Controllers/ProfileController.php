<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // Kuhaon ang profiles gikan sa session (empty array kung wala pa)
        $profiles = session('profiles', []);
        return view('profile', compact('profiles'));
    }

    public function store(Request $request)
{
    // 1. I-validate ang basic fields
    $request->validate([
        'name'    => 'required',
        'age'     => 'required|numeric',
        'program' => 'required',
        'email'   => 'required|email',
        'gender'  => 'required',
        'hobbies' => 'required',
        'bio'     => 'required'
    ]);

    // 2. Custom check para sa hobbies (at least 5)
    // Gi-split nato ang string pinaagi sa comma
    $hobbiesArray = explode(',', $request->hobbies);
    
    // I-filter para matangtang ang extra spaces o empty inputs
    $filteredHobbies = array_filter(array_map('trim', $hobbiesArray));

    if (count($filteredHobbies) < 5) {
        return back()->withErrors(['hobbies' => 'Please enter at least 5 hobbies (separated by commas).'])->withInput();
    }

    // 3. I-save na sa session kung pasado sa 5 hobbies
    $profiles = session('profiles', []);
    $profiles[] = $request->all();
    session(['profiles' => $profiles]);

    return back()->with('success', 'Profile added!');
    }

    public function clear()
    {
        // Tangtangon tanan sulod sa 'profiles' session
        session()->forget('profiles');
        return back();
    }
}