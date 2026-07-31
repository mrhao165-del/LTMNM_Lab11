<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TinTuc extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tin_tucs';
    protected $fillable = ['tieude', 'slug', 'tomtat', 'noidung', 'hinhanh_path', 'ngaydang', 'danhmuc_id', 'trang_thai'];
    protected $casts = ['ngaydang' => 'date'];

    public function danhMuc()
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id');
    }

    public function hinhAnhs()
    {
        return $this->hasMany(HinhAnhTinTuc::class, 'tin_id');
    }

    public function getThumbUrlAttribute()
    {
        return $this->hinhanh_path
            ? asset('storage/'.$this->hinhanh_path)
            : asset('images/news-placeholder.svg');
    }
}
