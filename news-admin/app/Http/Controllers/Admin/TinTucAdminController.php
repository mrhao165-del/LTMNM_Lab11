<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TinTucRequest;
use App\Models\DanhMuc;
use App\Models\HinhAnhTinTuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TinTucAdminController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['kw', 'danhmuc_id', 'trang_thai', 'from', 'to']);

        $query = TinTuc::with('danhMuc')
            ->when($request->boolean('trash'), fn ($builder) => $builder->onlyTrashed())
            ->when($filters['kw'] ?? null, function ($builder, $keyword) {
                $builder->where(function ($nested) use ($keyword) {
                    $nested->where('tieude', 'like', "%{$keyword}%")
                        ->orWhere('slug', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['danhmuc_id'] ?? null, fn ($builder, $value) => $builder->where('danhmuc_id', $value))
            ->when($filters['trang_thai'] ?? null, fn ($builder, $value) => $builder->where('trang_thai', $value))
            ->when($filters['from'] ?? null, fn ($builder, $value) => $builder->whereDate('ngaydang', '>=', $value))
            ->when($filters['to'] ?? null, fn ($builder, $value) => $builder->whereDate('ngaydang', '<=', $value));

        return view('admin.tin.index', [
            'rows' => $query->latest('id')->paginate(10)->withQueryString(),
            'dm' => DanhMuc::orderBy('ten')->get(),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('admin.tin.create', ['dm' => DanhMuc::orderBy('ten')->get()]);
    }

    public function store(TinTucRequest $request)
    {
        $tin = TinTuc::create($this->data($request));
        $this->saveGallery($request, $tin);

        return redirect()->route('admin.tin.index')->with('ok', 'Đã thêm bài viết.');
    }

    public function edit(TinTuc $tin)
    {
        $tin->load('hinhAnhs');

        return view('admin.tin.edit', [
            'tin' => $tin,
            'dm' => DanhMuc::orderBy('ten')->get(),
        ]);
    }

    public function update(TinTucRequest $request, TinTuc $tin)
    {
        $tin->update($this->data($request, $tin));
        $this->saveGallery($request, $tin);

        return redirect()->route('admin.tin.index')->with('ok', 'Đã cập nhật bài viết.');
    }

    public function destroy(TinTuc $tin)
    {
        $tin->delete();

        return back()->with('ok', 'Đã đưa bài viết vào thùng rác.');
    }

    public function restore($id)
    {
        TinTuc::withTrashed()->findOrFail($id)->restore();

        return back()->with('ok', 'Đã khôi phục bài viết.');
    }

    public function forceDelete($id)
    {
        $tin = TinTuc::withTrashed()->with('hinhAnhs')->findOrFail($id);
        $paths = $tin->hinhAnhs->pluck('duongdan')->all();

        if ($tin->hinhanh_path) {
            $paths[] = $tin->hinhanh_path;
        }

        Storage::disk('public')->delete($paths);
        $tin->forceDelete();

        return back()->with('ok', 'Đã xóa vĩnh viễn bài viết và các tệp ảnh.');
    }

    public function destroyImage(HinhAnhTinTuc $image)
    {
        Storage::disk('public')->delete($image->duongdan);
        $image->delete();

        return back()->with('ok', 'Đã xóa ảnh trong thư viện.');
    }

    private function data(TinTucRequest $request, TinTuc $tin = null)
    {
        $data = $request->validated();
        unset($data['hinhanh_up'], $data['gallery']);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['tieude'], optional($tin)->id);

        if ($data['trang_thai'] === 'published' && empty($data['ngaydang'])) {
            $data['ngaydang'] = now()->toDateString();
        }

        if ($request->hasFile('hinhanh_up')) {
            $newPath = $request->file('hinhanh_up')->store('news', 'public');
            if ($tin && $tin->hinhanh_path) {
                Storage::disk('public')->delete($tin->hinhanh_path);
            }
            $data['hinhanh_path'] = $newPath;
        }

        return $data;
    }

    private function saveGallery(TinTucRequest $request, TinTuc $tin)
    {
        foreach ($request->file('gallery', []) as $file) {
            $tin->hinhAnhs()->create([
                'duongdan' => $file->store('news/gallery', 'public'),
            ]);
        }
    }

    private function uniqueSlug($base, $ignoreId = null)
    {
        $root = Str::slug($base) ?: Str::random(8);
        $slug = $root;
        $suffix = 2;

        while (TinTuc::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))
            ->exists()) {
            $slug = $root.'-'.$suffix++;
        }

        return $slug;
    }
}
