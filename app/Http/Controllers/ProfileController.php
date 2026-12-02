<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index() {
        $user = Auth::user();

        return view('pages.profile.index', ['user' => $user]);
    }

    public function modal()
    {
        $user = Auth::user();

        return view('pages.profile.edit', ['user' => $user]);
    }

    public function edit(ProfileRequest $request)
    {
        $user = Auth::user();

        $user->FIO = $request->FIO;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->route('profile');
    }
}
