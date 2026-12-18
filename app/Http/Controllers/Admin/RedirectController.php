<?php

namespace App\Http\Controllers\Admin;

use App\Models\Redirect;
use Illuminate\Http\Request;

class RedirectController extends AdminController
{
    public function index()
    {
        return view('admin.redirects.index', ['redirects' => Redirect::latest()->paginate(50)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'from_path' => ['required', 'string', 'max:255', 'regex:/^\/[^\s]*$/', 'different:to_path'],
            'to_path' => ['required', 'string', 'max:255', 'regex:/^\/[^\s]*$/'],
        ], ['from_path.regex' => 'Paths must start with "/" (e.g. /old-page).', 'to_path.regex' => 'Paths must start with "/".']);

        Redirect::record($data['from_path'], $data['to_path']);

        return back()->with('status', 'Redirect saved.');
    }

    public function destroy(Redirect $redirect)
    {
        $redirect->delete();

        return back()->with('status', 'Redirect removed.');
    }
}
