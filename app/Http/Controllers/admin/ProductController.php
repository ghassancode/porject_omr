<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\UploadedFile;

use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;


class ProductController extends Controller
{
public function home(Request $request)
{
    $baseQuery = Product::where('is_show', 1);

    $query = Product::with(['section', 'media' => function ($q) {
        $q->orderBy('is_primary', 'desc');
    }])->where('is_show', 1);

    $max_product = max((float) ($baseQuery->max('price_b') ?? 1), 1);
    $min_product = max((float) ($baseQuery->min('price_b') ?? 1), 1);

    if ($request->filled('search')) {
        $search = trim($request->search);
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($request->filled('section_id') && $request->section_id !== 'all') {
        $query->where('section_id', $request->section_id);
    }

    $minPrice = $request->filled('min_price') ? (float) $request->min_price : $min_product;
    $maxPrice = $request->filled('max_price') ? (float) $request->max_price : $max_product;

    if ($maxPrice < $minPrice) {
        [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
    }

    if ($request->filled('min_price') || $request->filled('max_price')) {
        $query->where(function ($q) use ($minPrice, $maxPrice) {
            $q->whereBetween('price_b', [$minPrice, $maxPrice])
                ->orWhere(function ($offerQuery) use ($minPrice, $maxPrice) {
                    $offerQuery->whereNotNull('price_offer_b')
                        ->whereBetween('price_offer_b', [$minPrice, $maxPrice]);
                });
        });
    }

    $orderBy = $request->get('order_by', 'created_at');
    $orderDirection = $request->get('order_direction', 'desc') === 'asc' ? 'asc' : 'desc';
    $allowedOrderBy = ['created_at', 'name', 'price_b', 'stock_quantity', 'display_priority'];

    if (!in_array($orderBy, $allowedOrderBy, true)) {
        $orderBy = 'created_at';
    }

    $query->orderBy($orderBy, $orderDirection);

    $perPage = (int) $request->get('per_page', 12);
    $products = $query->paginate($perPage)->appends($request->all());

    $sections = Section::withCount(['products' => function ($q) {
        $q->where('is_show', 1);
    }])->get();

    $stats = [
        'total' => Product::where('is_show', 1)->count(),
        'active' => Product::where('is_show', 1)->where('is_active', 1)->count(),
        'with_stock' => Product::where('is_show', 1)->where('stock_quantity', '>', 0)->count(),
        'new_this_month' => Product::where('is_show', 1)->where('created_at', '>=', now()->subDays(30))->count(),
    ];

    $priceStats = [
        'min_price_usd' => $min_product,
        'max_price_usd' => $max_product,
    ];

    $total_products = $stats['total'];

    return view('backend.products.home', compact(
        'products',
        'sections',
        'stats',
        'priceStats',
        'max_product',
        'minPrice',
        'maxPrice',
        'total_products'
    ));
}
    public function index(Request $request)
    {
        $query = Product::with('section');

        // البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // الفلترة حسب القسم
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        // التصفية حسب إمكانية التعليق
        if ($request->filled('comments_enabled')) {
            $query->where('comments_enabled', $request->comments_enabled);
        }

        // الترتيب
        $query->orderBy('display_priority', 'asc')
            ->orderBy('created_at', 'desc');

        $products = $query->paginate(10);
        $sections = Section::all();

        // dd($products , $sections);


        return view('backend.products.index', compact('products', 'sections'));
    }

    public function create()
    {
        $sections = Section::all();
        $currencyRate_b = 12000; // Example rate
        $currencyRate_c = 10000; // Example rate
        return view('backend.products.create', compact('sections', 'currencyRate_c', 'currencyRate_b'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:products,code',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'price_b' => 'required|numeric|min:0',
            'price_b_s' => 'required|numeric|min:0',
            'price_offer_c' => 'nullable|lt:price_b|numeric|min:0',
            'price_offer_b' => 'nullable|lt:price_c|numeric|min:0',
            'price_c' => 'required|numeric|min:0',
            'price_c_s' => 'required|numeric|min:0',
            'package_unit' => 'required|string|max:100',
            'package_quantity' => 'required|integer|min:1',
            'comments_enabled' => 'boolean',
            'is_active' => 'boolean',
            'is_show' => 'boolean',
            'section_id' => 'required|exists:sections,id',
            'display_priority' => 'nullable|integer|between:1,10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $data['name'] = $request->name;
            $data['description'] = $request->description;
            $data['code'] = $request->code;
            $data['height'] = $request->height;
            $data['width'] = $request->width;
            $data['price_b'] = $request->price_b;
            $data['price_offer_b'] = $request->price_offer_b;
            $data['price_offer_c'] = $request->price_offer_c;
            $data['price_c'] = $request->price_c;
            $data['package_unit'] = $request->package_unit;
            $data['package_quantity'] = $request->package_quantity;
            $data['comments_enabled'] = $request->comments_enabled;
            $data['is_active'] = $request->is_active;
            $data['is_show'] = $request->is_show;
            $data['section_id'] = $request->section_id;
            $data['display_priority'] = $request->display_priority;

            // dd($data);

            $product = Product::create($data);

            if ($product && $request->images && count($request->images) > 0 && $request->images[0] != null) {
                $i = 0;
                $product = $product->load('media');
                foreach ($request->images as $image) {
                    $imageName = time() . rand(1, 10000) . '-' .  $image->getClientOriginalName();
                    saveImageReturnName($image, ProductImage::$file_scr_image_original, $imageName);
                    saveImageReturnName($image, ProductImage::$file_scr_image_thumbnail, $imageName, 150, 150);
                    saveImageReturnName($image, ProductImage::$file_scr_image_medium, $imageName, 250, 250);
                    saveImageReturnName($image, ProductImage::$file_scr_image_large, $imageName, 500, 500);

                    $productImage = $product->media()->create([
                        'filename' => $imageName,
                        'is_primary' => ($image->getClientOriginalName() === $request->image_insert ? true : false),
                        'display_order' => '5',
                    ]);
                }
            }
        } catch (\Throwable $e) {
            dd($e->getMessage());
            return redirect()->route('products.index')->with([
                'message' => 'error ' . $e->getMessage(),
                'alert-type' => 'error',
            ]);
        }


        return redirect()->route('products.index')->with([
            'message' => 'Post created successfully',
            'alert-type' => 'success',
        ]);
    }

    // في ProductController.php
    public function show(Product $product)
    {
        // جلب القسم الخاص بالمنتج
        $product->load('section', 'media');

        // جلب الصور الخاصة بالمنتج
        // $productImages = $product->media()->get();

        return view('backend.products.show', compact(
            'product',
            // 'productImages',
            // 'variations',
            // 'reviews',
            // 'averageRating'
        ));
    }


    public function edit(Product $product)
    {
        $product = $product->load('comments');
        // dd($product);
        $sections = Section::all();
        $currencyRate_b = 12000; // Example rate
        $currencyRate_c = 10000; // Example rate
        return view('backend.products.edit', compact('product', 'sections', 'currencyRate_b', 'currencyRate_c'));
    }

    public function update(Request $request, Product $product)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:products,code' . $product->id,
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'price_b' => 'required|numeric|min:0',
            'price_offer_b' => 'nullable|lt:price_b|numeric|min:0',
            'price_offer_c' => 'nullable|lt:price_c|numeric|min:0',
            'price_c' => 'required|numeric|min:0',
            'package_unit' => 'required|string|max:100',
            'package_quantity' => 'required|integer|min:1',
            'comments_enabled' => 'boolean',
            'is_active' => 'boolean',
            'is_show' => 'boolean',
            'section_id' => 'required|exists:sections,id',
            'display_priority' => 'nullable|integer|between:1,10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $data['name'] = $request->name;
            $data['description'] = $request->description;
            $data['code'] = $request->code;
            $data['height'] = $request->height;
            $data['width'] = $request->width;
            $data['price_b'] = $request->price_b;
            $data['price_offer_b'] = $request->price_offer_b;
            $data['price_offer_c'] = $request->price_offer_c;
            $data['price_c'] = $request->price_c;
            $data['package_unit'] = $request->package_unit;
            $data['package_quantity'] = $request->package_quantity;
            $data['comments_enabled'] = $request->comments_enabled;
            $data['is_active'] = $request->is_active;
            $data['is_show'] = $request->is_show;
            $data['section_id'] = $request->section_id;
            $data['display_priority'] = $request->display_priority;

            $product->update($data);

            if (isset($request->image_insert)) {
                $image_select = $request->image_insert;
                $product->media()->update(["is_primary" => 0]);
            }

            if ($product && $request->images && count($request->images) > 0 && $request->images[0] != null) {
                $i = 0;
                $product = $product->load('media');
                foreach ($request->images as $image) {
                    $imageName = time() . rand(1, 10000) . '-' .  $image->getClientOriginalName();
                    saveImageReturnName($image, ProductImage::$file_scr_image_original, $imageName);
                    saveImageReturnName($image, ProductImage::$file_scr_image_thumbnail, $imageName, 150, 150);
                    saveImageReturnName($image, ProductImage::$file_scr_image_medium, $imageName, 250, 250);
                    saveImageReturnName($image, ProductImage::$file_scr_image_large, $imageName, 500, 500);

                    $productImage = $product->media()->create([
                        'filename' => $imageName,
                        'is_primary' => ($image->getClientOriginalName() === $request->image_insert ? true : false),
                        'display_order' => '5',
                    ]);
                }
            }
        } catch (\Throwable $e) {
            dd($e->getMessage());
            return redirect()->route('products.index')->with([
                'message' => 'error ' . $e->getMessage(),
                'alert-type' => 'error',
            ]);
        }
        return redirect()->back()->withInput()->withFragment('home7')
            ->with('success', 'تم تحديث المادة بنجاح.');
    }


    public function destroy(Product $product)
    {
        $prod = $product->load('media');
        try {
            if ($product->delete()) {
                if ($prod->media->count() > 0) {
                    foreach ($prod->media as $media) {
                        removePhotofiles(ProductImage::$file_scr_image_original . $media->filename);
                        removePhotofiles(ProductImage::$file_scr_image_thumbnail . $media->filename);
                        removePhotofiles(ProductImage::$file_scr_image_medium . $media->filename);
                        removePhotofiles(ProductImage::$file_scr_image_large . $media->filename);
                    }
                }
            }
            return redirect()->route('products.index')
                ->with('success', 'تم حذف القسم بنجاح');
        } catch (\Throwable $th) {
            return redirect()->route('products.index')
                ->with('error', ' يوجد مشكلة ' . $th->getMessage());
        }
    }

    public function removePhoto(Request $request, ProductImage $photo)
    {
        // dd($photo);
        // $prod = $product->load('media')->media->where('id', photo)->first();
        removePhotofiles(ProductImage::$file_scr_image_original . $photo->filename);
        removePhotofiles(ProductImage::$file_scr_image_thumbnail . $photo->filename);
        removePhotofiles(ProductImage::$file_scr_image_medium . $photo->filename);
        removePhotofiles(ProductImage::$file_scr_image_large . $photo->filename);

        $photo->delete();

        return redirect()->back()->withInput($request->all())->withFragment('messages7')
            ->with('success', 'تم تحديث القسم بنجاح');
    }
}
