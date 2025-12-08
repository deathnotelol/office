<?php

namespace App\Http\Controllers;

use App\Models\FacebookPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacebookPostController extends Controller
{
    public function index()
    {
        $posts = FacebookPost::latest()->paginate(10);
        return view('pages.news.index', compact('posts'));
    }

    public function create()
    {
        return view('pages.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'logo' => 'nullable|image',
            'image' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'content']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        FacebookPost::create($data);

        return redirect()->route('facebook-posts.index')->with('success', 'Post created successfully.');
    }

    public function show(FacebookPost $facebookPost)
    {
        return view('pages.news.show', compact('facebookPost'));
    }

    public function edit(FacebookPost $facebookPost)
    {
        return view('pages.news.edit', compact('facebookPost'));
    }

    public function update(Request $request, FacebookPost $facebookPost)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'logo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            if ($facebookPost->logo)
                Storage::disk('public')->delete($facebookPost->logo);
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('image')) {
            if ($facebookPost->image)
                Storage::disk('public')->delete($facebookPost->image);
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $facebookPost->update($data);

        return redirect()->route('facebook-posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(FacebookPost $facebookPost)
    {
        if ($facebookPost->logo)
            Storage::disk('public')->delete($facebookPost->logo);
        if ($facebookPost->image)
            Storage::disk('public')->delete($facebookPost->image);
        $facebookPost->delete();

        return redirect()->route('facebook-posts.index')->with('success', 'Post deleted successfully.');
    }
}

