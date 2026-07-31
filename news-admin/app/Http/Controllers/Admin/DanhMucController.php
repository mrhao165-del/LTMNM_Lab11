<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DanhMucRequest;
use App\Models\DanhMuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DanhMucController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim($request->get('kw', ''));
        $rows = DanhMuc::withCount('tins')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($nested) use ($keyword) {
                    $nested->where('ten', 'like', "%{$keyword}%")
                        ->orWhere('slug', 'like', "%{$keyword}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.danh_muc.index', ['rows' => $rows, 'kw' => $keyword]);
    }

    public function create()
    {
        return view('admin.danh_muc.create');
    }

    public function store(DanhMucRequest $request)
    {
        DanhMuc::create($this->data($request));

        return redirect()->route('admin.danhmuc.index')->with('ok', 'Thêm danh mục thành công.');
    }

    public function edit(DanhMuc $danhmuc)
    {
        return view('admin.danh_muc.edit', compact('danhmuc'));
    }

    public function update(DanhMucRequest $request, DanhMuc $danhmuc)
    {
        $danhmuc->update($this->data($request, $danhmuc->id));

        return redirect()->route('admin.danhmuc.index')->with('ok', 'Cập nhật danh mục thành công.');
    }

    public function destroy(DanhMuc $danhmuc)
    {
        if ($danhmuc->tins()->exists()) {
            return back()->withErrors(['Không thể xóa danh mục đang có bài viết.']);
        }

        $danhmuc->delete();

        return back()->with('ok', 'Đã xóa danh mục.');
    }

    private function data(DanhMucRequest $request, $ignoreId = null)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['ten'], $ignoreId);

        return $data;
    }

    private function uniqueSlug($base, $ignoreId = null)
    {
        $root = Str::slug($base) ?: Str::random(8);
        $slug = $root;
        $suffix = 2;

        while (DanhMuc::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))
            ->exists()) {
            $slug = $root.'-'.$suffix++;
        }

        return $slug;
    }
}
