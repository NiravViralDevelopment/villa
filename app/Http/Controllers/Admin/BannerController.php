<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    private function ensureDirectory(): void
    {
        $dir = public_path('banners');
        if (!file_exists($dir)) mkdir($dir, 0755, true);
    }

    public function index()
    {
        $banners = Banner::orderBy('position')->orderByDesc('id')->paginate(20);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $this->ensureDirectory();
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'link_url' => 'nullable|url|max:255',
            'is_active' => 'sometimes|boolean',
            'position' => 'nullable|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $fileName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('banners'), $fileName);
            $imagePath = 'banners/' . $fileName;
        }

        Banner::create([
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'image' => $imagePath,
            'link_url' => $validated['link_url'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'position' => $validated['position'] ?? 0,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner created successfully.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $this->ensureDirectory();
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'link_url' => 'nullable|url|max:255',
            'is_active' => 'sometimes|boolean',
            'position' => 'nullable|integer|min:0',
        ]);

        $imagePath = $banner->image;
        if ($request->hasFile('image')) {
            if ($banner->image && file_exists(public_path($banner->image))) unlink(public_path($banner->image));
            $fileName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('banners'), $fileName);
            $imagePath = 'banners/' . $fileName;
        }

        $banner->update([
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'image' => $imagePath,
            'link_url' => $validated['link_url'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'position' => $validated['position'] ?? 0,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image && file_exists(public_path($banner->image))) unlink(public_path($banner->image));
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully.');
    }
}
