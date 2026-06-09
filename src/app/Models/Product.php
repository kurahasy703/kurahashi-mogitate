<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    // ソースのテーブル仕様書 [1] に基づくカラム指定
    protected $fillable = [
        'name',
        'price',
        'image',
        'description',
    ];

    /**
     * 季節（Season）との多対多のリレーション設定
     * 応用要件 FN0012, FN0016 [2] に対応
     */
    public function seasons()
    {
        return $this->belongsToMany(Season::class, 'product_season');
    }
}
