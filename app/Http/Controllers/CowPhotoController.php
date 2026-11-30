<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Support\CowPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CowPhotoController extends Controller
{
    public function store(Request $request, Cow $cow): RedirectResponse
    {
        $request->validate(['photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']]);

        $path = CowPhoto::store($request->file('photo'));

        if ($path === false) {
            return back()->withErrors(['photo' => CowPhoto::failedMessage()]);
        }

        $old = $cow->photo;
        $cow->update(['photo' => $path]);
        CowPhoto::delete($old);

        return back()->with('status', __('Photo saved.'));
    }

    public function destroy(Cow $cow): RedirectResponse
    {
        CowPhoto::delete($cow->photo);
        $cow->update(['photo' => null]);

        return back()->with('status', __('Photo removed.'));
    }
}
