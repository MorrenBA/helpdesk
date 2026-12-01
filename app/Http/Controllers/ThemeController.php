<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'theme' => 'required|in:light,dark',
        ]);

        $request->user()->update([
            'theme' => $validated['theme'],
        ]);

        return response()->noContent();
    }
}
