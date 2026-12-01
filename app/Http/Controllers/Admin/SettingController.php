<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'timeoutMinutes' => Setting::assignmentTimeoutMinutes(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'assignment_timeout_minutes' => 'required|integer|min:1|max:10080',
        ]);

        Setting::set(
            Setting::ASSIGNMENT_TIMEOUT_MINUTES,
            $validated['assignment_timeout_minutes'],
        );

        return back()->with('success', 'Batas waktu respons teknisi berhasil diperbarui.');
    }
}
