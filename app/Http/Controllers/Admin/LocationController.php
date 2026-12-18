<?php

namespace App\Http\Controllers\Admin;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends AdminController
{
    public function index()
    {
        return view('admin.locations.index', ['locations' => Location::orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.locations.form', ['location' => new Location(['city' => 'Faisalabad', 'is_published' => true])]);
    }

    public function store(Request $request)
    {
        $l = new Location;
        $this->persist($request, $l);

        return redirect()->route('admin.locations.index')->with('status', 'Location saved.');
    }

    public function edit(Location $location)
    {
        return view('admin.locations.form', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $this->persist($request, $location);

        return redirect()->route('admin.locations.index')->with('status', 'Location saved.');
    }

    public function destroy(Location $location)
    {
        $location->delete();

        return back()->with('status', 'Location deleted.');
    }

    private function persist(Request $request, Location $l): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:80'],
            'days' => ['nullable', 'string', 'max:255'],
            'hours' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'map_query' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            ...$this->imageRules(),
        ]);
        $l->fill(collect($data)->except(['image', 'image_alt', 'sort_order'])->all());
        $l->sort_order = (int) ($data['sort_order'] ?? 0);
        $l->is_published = $request->boolean('is_published');
        $l->fill($this->handleImage($request, $l, 'locations'));
        $l->save();
    }
}
