<?php

// app/Http/Controllers/AnnouncementController.php
namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderByDesc('date')->paginate(12);
        return view('admin.announcement', compact('announcements'));
    }

    public function create()
    {
        return view('admin.create_announcement'); // your provided HTML as a Blade view
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'date'        => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'file'        => ['nullable', 'image', 'max:5120'], // 5MB
        ]);

        // Handle file upload (optional)
        $imagePath = null;
        if ($request->hasFile('file')) {
            // stores under storage/app/public/announcements
            $imagePath = $request->file('file')->store('announcements', 'public');
        }

        Announcement::create([
            'title'       => $data['title'],
            'date'        => $data['date'],
            'description' => $data['description'] ?? null,
            'image_path'  => $imagePath,
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement created.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.edit_announcement', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'date'        => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'file'        => ['nullable', 'image', 'max:5120'],
        ]);

        // If a new file is uploaded, delete old one and replace
        if ($request->hasFile('file')) {
            if ($announcement->image_path && Storage::disk('public')->exists($announcement->image_path)) {
                Storage::disk('public')->delete($announcement->image_path);
            }
            $announcement->image_path = $request->file('file')->store('announcements', 'public');
        }

        $announcement->fill([
            'title'       => $data['title'],
            'date'        => $data['date'],
            'description' => $data['description'] ?? null,
        ])->save();

        return redirect()->route('announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->image_path && Storage::disk('public')->exists($announcement->image_path)) {
            Storage::disk('public')->delete($announcement->image_path);
        }
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted.');
    }

    public function show(Announcement $announcement)
    {
        return view('announcements.show', compact('announcement'));
    }
}
