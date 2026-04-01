<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

use function Symfony\Component\String\s;

class SectionController extends Controller
{

    public $file_scr_image_orginal = 'images/sections/';

    public $file_scr_image_thumbnail = 'images/sections/thumbnail/';

    // عرض جميع الأقسام بشكل شجري
    public function index()
    {
        $sections = Section::with('parent')->get();
        // foreach ($sections as $section) {
        //     // Load parent section if exists
        //     echo $section->parent ? $section->parent->name : 'قسم رئيسي';
        //     echo "<br>";
        // }
        // dd($sections->where('id', 3)->parent->name);
        // dd($sections->where('parent_id','!=', null));
        // dd($sections->where('parent_id', null)->toTree()->isNotEmpty());
        return view('backend.sections.index', compact('sections'));
    }
    // عرض نموذج إنشاء قسم
    public function create()
    {
        $sections = Section::all(); // لاختيار ال parent
        return view('backend.sections.create', compact('sections'));
    }
    // حفظ القسم الجديد
    public function store(Request $request)
    {
        try {
            // dd($request->all());
            $request->validate([
                'name' => 'required|string|max:255|unique:sections,name',
                'title' => 'nullable|string|max:255',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'parent_id' => 'nullable|exists:sections,id'
            ]);
            $section = Section::create($request->only(['name', 'title', 'parent_id']));

            if ($request->hasFile('photo')) {
                $imageName = time() . rand(1, 10000) . '-' . $request->file('photo')->getClientOriginalName();
                saveImageReturnName($request->file('photo'), $section->file_scr_image_thumbnail, $imageName, 150, 150);
                saveImageReturnName($request->file('photo'), $section->file_scr_image_orginal, $imageName);
                if ($section) {
                    $section->update(['photo' => $imageName]);
                    $section->save();
                }
            }


            return redirect()->route('sections.index')
                ->with('success', 'تم إنشاء القسم بنجاح');
        } catch (\Throwable $e) {
            dd($e->getMessage());
        }
    }
    // عرض قسم معين
    public function show(Section $section)
    {
        return view('sections.show', compact('section'));
    }
    // نموذج تعديل قسم
    public function edit(Section $section)
    {
        // dd($section->id); 
        $sections = Section::where('id', '!=', $section->id)->get(); // لمنع اختيار القسم الحالي ك parent
        return view('backend.sections.edit', compact('section', 'sections'));
    }
    // تحديث القسم
    public function update(Request $request, Section $section)
    {
        // dd($section->name, $request->all());
        $messages = [
            'name.required' => 'حقل الاسم مطلوب.',
            'name.max' => 'الاسم يجب أن لا يتجاوز 255 حرف.',
            'name.unique' => 'اسم القسم ":input" موجود مسبقاً.',
            'parent_id.exists' => 'القسم الرئيسي المحدد غير موجود.',
            'parent_id.not_in' => 'خطأ: لا يمكن للقسم أن يكون أباً لنفسه.'
        ];

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sections')->ignore($section->id)
            ],
            'title' => 'nullable|string|max:255',
            'parent_id' => [
                'nullable',
                'exists:sections,id',
                'not_in:' . $section->id
            ]
        ], $messages);
        $section->update($request->all());
        return redirect()->route('sections.index')
            ->with('success', 'تم تحديث القسم بنجاح');
    }
    // تحديث القسم
    public function updatePhoto(Request $request, Section $section)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            if ($request->hasFile('photo')) {
                removePhotofiles($section->file_scr_image_orginal . $section->photo);
                removePhotofiles($section->file_scr_image_thumbnail . $section->photo);
                $imageName = time() . rand(1, 10000) . '-' . $request->file('photo')->getClientOriginalName();
                saveImageReturnName($request->file('photo'), $section->file_scr_image_orginal, $imageName);
                saveImageReturnName($request->file('photo'), $section->file_scr_image_thumbnail, $imageName, 150, 150);
                if ($section) {
                    $section->update(['photo' => $imageName]);
                    $section->save();
                }
            }
        } catch (\Throwable $th) {
            return redirect()->route('sections.edit', $section)->withFragment('messages7')
                ->with('error', 'يوجد خطأ في الصور');
        }

        return redirect()->route('sections.edit', $section)->withFragment('messages7')
            ->with('success', 'تم تحديث القسم بنجاح');
    }
    // تحديث القسم
    public function removePhoto(Request $request, Section $section)
    {
        removePhotofiles($section->file_scr_image_orginal . $section->photo);
        removePhotofiles($section->file_scr_image_thumbnail . $section->photo);

        $section->update(['photo' => null]);

        return redirect()->route('sections.edit', $section)->withFragment('messages7')
            ->with('success', 'تم تحديث القسم بنجاح');
    }
    // حذف قسم
    public function destroy(Section $section)
    {
        if ($section->delete()) {
            removePhotofiles($section->file_scr_image_orginal . $section->photo);
            removePhotofiles($section->file_scr_image_thumbnail . $section->photo);
        }
        return redirect()->route('sections.index')
            ->with('success', 'تم حذف القسم بنجاح');
    }
}
