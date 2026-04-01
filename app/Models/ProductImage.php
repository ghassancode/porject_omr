<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{

    public static $file_scr_image_original = 'images/product/original/';
    public static $file_scr_image_thumbnail = 'images/product/thumbnail/';
    public static $file_scr_image_medium = 'images/product/medium/';
    public static $file_scr_image_large = 'images/product/large/';

    protected $fillable = [
        'product_id',
        'original_name',
        'filename',
        'path',
        'thumbnail_path',
        'medium_path',
        'large_path',
        'display_order',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function mediaPrimary()
    {
        return $this->where('is_primary' == 1);
    }



    // /**
    //  * الحصول على رابط الصورة بالحجم المطلوب
    //  */
    // public function getUrl($size = 'medium')
    // {
    //     $sizes = [
    //         'thumbnail' => 'thumbnail_path',
    //         'medium' => 'medium_path',
    //         'large' => 'large_path',
    //         'original' => 'path',
    //     ];

    //     $field = $sizes[$size] ?? 'medium_path';
    //     $path = $this->$field;

    //     if (!$path) {
    //         return asset('images/default-product.png');
    //     }

    //     return Storage::disk('public')->exists($path) 
    //         ? Storage::disk('public')->url($path)
    //         : asset('images/default-product.png');
    // }

    // /**
    //  * حذف الصور من التخزين
    //  */
    // public function deleteFiles()
    // {
    //     $paths = [
    //         $this->path,
    //         $this->thumbnail_path,
    //         $this->medium_path,
    //         $this->large_path,
    //     ];

    //     foreach ($paths as $path) {
    //         if ($path && Storage::disk('public')->exists($path)) {
    //             Storage::disk('public')->delete($path);
    //         }
    //     }

    //     return true;
    // }
}
