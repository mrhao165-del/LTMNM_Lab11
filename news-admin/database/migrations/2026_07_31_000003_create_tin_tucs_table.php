<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTinTucsTable extends Migration
{
    public function up()
    {
        Schema::create('tin_tucs', function (Blueprint $table) {
            $table->id();
            $table->string('tieude', 200);
            $table->string('slug', 220)->unique();
            $table->text('tomtat')->nullable();
            $table->longText('noidung');
            $table->string('hinhanh_path', 255)->nullable();
            $table->date('ngaydang')->nullable();
            $table->enum('trang_thai', ['draft', 'published'])->default('draft');
            $table->foreignId('danhmuc_id')->nullable()->constrained('danh_mucs')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tin_tucs');
    }
}
