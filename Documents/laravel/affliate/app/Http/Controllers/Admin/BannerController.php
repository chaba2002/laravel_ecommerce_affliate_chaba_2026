<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('order')->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'image'  => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'link'   => 'nullable|url',
            'order'  => 'nullable|integer|min:1',
            'status' => 'required',
        ]);

        $path = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title'  => $request->title,
            'image'  => $path,
            'link'   => $request->link,
            'order'  => $request->order ?? 1,
            'status' => $request->status, // Inatuma 'active' au 'inactive' au 1/0 kulingana na select input yako
        ]);

        return redirect()->route('admin.banners.index')
                        ->with('success', 'Banner imeongezwa!');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'link'   => 'nullable|url',
            'order'  => 'nullable|integer|min:1',
            'status' => 'required',
        ]);

        $data = [
            'title'  => $request->title,
            'link'   => $request->link,
            'order'  => $request->order ?? 1,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')
                        ->with('success', 'Banner imesasishwa!');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return redirect()->back()->with('success', 'Banner imefutwa!');
    }
}