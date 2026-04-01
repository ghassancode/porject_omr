<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class Section extends Model
{

    use HasRecursiveRelationships;
    protected $fillable = ['name','title','photo', 'parent_id', 'slug'];

    public $file_scr_image_orginal = 'images/sections/orginal/';

    public $file_scr_image_thumbnail = 'images/sections/thumbnail/';
    // علاقة الأب
    public function parent()
    {
        return $this->belongsTo(Section::class, 'parent_id');
    }

    // علاقة الأبناء
    public function children()
    {
        return $this->hasMany(Section::class, 'parent_id');
    }

     public function products()
    {
        return $this->hasMany(Product::class);
    }
    
    /**
     * الحصول على الأقسام الرئيسية (بدون أب)
     */
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * الحصول على الأقسام الفرعية فقط
     */
    public function scopeSubsections($query)
    {
        return $query->whereNotNull('parent_id');
    }

}
