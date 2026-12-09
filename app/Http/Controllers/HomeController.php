<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Display all homes
    public function index()
    {
        $homes = Home::latest()->get();

        return view('homes.index', compact('homes'));
    }

    // Show create form
    public function create()
    {
        return view('homes.create');
    }

    // Store home
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Home::create($validated);

        return redirect()->route('homes.index')
            ->with('success', 'Home created successfully!');
    }

    // Show single home
    public function show(Home $home)
    {
        return view('homes.show', compact('home'));
    }

    // Show edit form
    public function edit(Home $home)
    {
        return view('homes.edit', compact('home'));
    }

    // Update home
    public function update(Request $request, Home $home)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $home->update($validated);

        return redirect()->route('homes.index')
            ->with('success', 'Home updated successfully!');
    }

    // Delete home
    public function destroy(Home $home)
    {
        $home->delete();

        return redirect()->route('homes.index')
            ->with('success', 'Home deleted successfully!');
    }
}
