<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class TinTucController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim($request->get('q', ''));
        $category = $request->get('category');

        $featured = null;
        if (!$keyword && !$category) {
            $featured = TinTuc::with('danhMuc')
                ->where('trang_thai', 'published')
                ->latest('ngaydang')
                ->latest('id')
                ->first();
        }

        $posts = TinTuc::with('danhMuc')
            ->where('trang_thai', 'published')
            ->when($featured, fn ($query) => $query->whereKeyNot($featured->id))
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($nested) use ($keyword) {
                    $nested->where('tieude', 'like', "%{$keyword}%")
                        ->orWhere('tomtat', 'like', "%{$keyword}%");
                });
            })
            ->when($category, function ($query) use ($category) {
                $query->whereHas('danhMuc', fn ($categoryQuery) => $categoryQuery->where('slug', $category));
            })
            ->latest('ngaydang')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categories = DanhMuc::withCount([
            'tins' => fn ($query) => $query->where('trang_thai', 'published'),
        ])->orderBy('ten')->get();

        return view('news.index', compact('posts', 'featured', 'categories', 'keyword', 'category'));
    }

    public function show($slug)
    {
        $tin = TinTuc::with(['danhMuc', 'hinhAnhs'])
            ->where('trang_thai', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = TinTuc::with('danhMuc')
            ->where('trang_thai', 'published')
            ->whereKeyNot($tin->id)
            ->when($tin->danhmuc_id, fn ($query) => $query->where('danhmuc_id', $tin->danhmuc_id))
            ->latest('ngaydang')
            ->limit(3)
            ->get();

        return view('news.show', compact('tin', 'relatedPosts'));
    }
}
