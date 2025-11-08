<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile(Request $request)
    {
        if ($request->ajax()) {
            return view('dashboard.user.profile-modal')->render();
        }
        return view('dashboard.user.profile');
    }

    public function settings(Request $request)
    {
        if ($request->ajax()) {
            return view('dashboard.user.settings-modal')->render();
        }
        return view('dashboard.user.settings');
    }

    public function notifications(Request $request)
    {
        if ($request->ajax()) {
            return view('dashboard.user.notifications-modal')->render();
        }
        return view('dashboard.user.notifications');
    }
}
