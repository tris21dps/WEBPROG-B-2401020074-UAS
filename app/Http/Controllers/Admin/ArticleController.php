<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();
        return view('admin.article.index', compact('news'));
    }

    public function create()
    {
            $categories = \App\Models\News::select('category')
                    ->distinct()
                    ->get();

            return view('admin.article.create', compact('categories'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'title' => 'required',
        'category' => 'required',
        'content' => 'required',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    // simpan gambar
    $imageName = time() . '.' . $request->image->extension();
    $request->image->move(public_path('images'), $imageName);

    // simpan database
    News::create([
        'title' => $request->title,
        'category' => strtolower($request->category),
        'slug' => Str::slug($request->title),
        'content' => $request->content,
        'image' => $imageName,
        'featured' => $request->featured == "Yes" ? 1 : 0,
    ]);

    return redirect()->route('admin.article.index')->with('success','Article created successfully');
    }

    public function edit($id)
    {
        $article = News::findOrFail($id);
        return view('admin.article.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'content' => 'required',
        ]);

        $article = News::findOrFail($id);

        // kalau gambar baru diupload
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $article->image = $imageName;
        }

        $article->title = $request->title;
        $article->slug = \Illuminate\Support\Str::slug($request->title);
        $article->category = $request->category;
        $article->featured = $request->featured == "Yes" ? 1 : 0;
        $article->content = $request->content;
        $article->save();

        return redirect()->route('admin.article.index')->with('success','Article updated');
    }

    public function destroy($id)
    {
        $article = News::findOrFail($id);

        // hapus gambar kalau mau
        if ($article->image && file_exists(public_path('images/'.$article->image))) {
            unlink(public_path('images/'.$article->image));
        }

        $article->delete();

        return redirect()->route('admin.article.index')->with('success','Article deleted');
    }
}
