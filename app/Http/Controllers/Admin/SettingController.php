<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings', [
            'title' => __('Settings'),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'target_email' => ['required'],
        ]);

        setting()->put('target_email', $request->target_email);

        return back()->with('success', __('Settings updated successfully.'));
    }
}
