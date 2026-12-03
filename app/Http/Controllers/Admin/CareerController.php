<?php

namespace App\Http\Controllers\Admin;

use App\Career;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $careers = Career::orderBy('sort_order')->latest()->paginate(20);
        return view('admin.careers.index', compact('careers'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->uploadImage($request);

        Career::create($data);

        return redirect()->route('dashboard.admin.careers.index')->with('success', 'Career post created successfully.');
    }

    public function show(Career $career)
    {
        return redirect()->route('dashboard.admin.careers.edit', $career->id);
    }

    public function edit(Career $career)
    {
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($career->image);
            $data['image'] = $this->uploadImage($request);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($career->image);
            $data['image'] = null;
        }

        $career->update($data);

        return redirect()->route('dashboard.admin.careers.index')->with('success', 'Career post updated successfully.');
    }

    public function destroy(Career $career)
    {
        $this->deleteImage($career->image);
        $career->delete();

        return back()->with('success', 'Career post deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'job_type' => 'nullable|string|max:100',
            'vacancy' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'age_requirement' => 'nullable|string|max:100',
            'about' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'offers' => 'nullable|string',
            'apply_email' => 'nullable|email|max:255',
            'apply_subject' => 'nullable|string|max:255',
            'deadline' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        unset($data['image']);
        $data['status'] = $request->boolean('status');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function uploadImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $name = 'career_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/careers'), $name);

        return $name;
    }

    private function deleteImage(?string $image): void
    {
        if ($image && file_exists(public_path('uploads/careers/' . $image))) {
            unlink(public_path('uploads/careers/' . $image));
        }
    }
}
