<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhMuc;
use App\Models\TinTuc;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'totalPost' => TinTuc::count(),
            'publishedPost' => TinTuc::where('trang_thai', 'published')->count(),
            'draftPost' => TinTuc::where('trang_thai', 'draft')->count(),
            'trashPost' => TinTuc::onlyTrashed()->count(),
            'totalCat' => DanhMuc::count(),
            'recentPosts' => TinTuc::with('danhMuc')->latest('id')->limit(5)->get(),
        ]);
    }
}
