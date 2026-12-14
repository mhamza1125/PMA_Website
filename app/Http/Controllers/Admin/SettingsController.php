<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['settings' => Setting::values()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_price' => ['required', 'integer', 'between:1,1000000'],
            'delivery_mode' => ['required', 'in:free,fixed'],
            'delivery_charge' => ['exclude_if:delivery_mode,free', 'required', 'integer', 'between:1,100000'],
            'meta_pixel_id' => ['nullable', 'string', 'regex:/^\d{5,20}$/'],
        ], [
            'meta_pixel_id.regex' => 'The Pixel ID is a number with 5 to 20 digits. Copy it from Meta Events Manager.',
        ]);

        Setting::store($data);

        return back()->with('success', 'Settings saved. New orders use these prices; existing orders keep theirs.');
    }
}
