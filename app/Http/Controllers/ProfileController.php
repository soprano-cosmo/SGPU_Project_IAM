<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user()->load('role', 'classe', 'matiereAsProfesseur');
        return view('profile.show', compact('user'));
    }
}
