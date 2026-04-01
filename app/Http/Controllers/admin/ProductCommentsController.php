<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ProductComments;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductCommentsController extends Controller
{
    /**
     * عرض تعليقات منتج محدد
     */
    public function index($productId)
    {
        $product = Product::findOrFail($productId);
        
        // يمكنك عرض التعليقات حسب الصلاحيات
        $comments = ProductComments::with('user')
            ->where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('product-comments.index', compact('product', 'comments'));
    }

    /**
     * عرض نموذج إنشاء تعليق جديد
     */
    public function create($productId)
    {
        $product = Product::findOrFail($productId);
        
        // التأكد من أن المستخدم لم يعلق على هذا المنتج من قبل
        $existingComment = ProductComments::where('product_id', $productId)
            ->where('user_id', Auth::id())
            ->first();
            
        if ($existingComment) {
            return redirect()->route('product-comments.edit', $existingComment->id)
                ->with('warning', 'لديك تعليق سابق على هذا المنتج، يمكنك تعديله.');
        }
        
        return view('product-comments.create', compact('product'));
    }

    /**
     * تخزين تعليق جديد
     */
    public function store(Request $request, $productId)
    {
        $request->validate([
            'comment' => 'required|string|min:10|max:1000',
            'rating' => 'nullable|integer|between:1,5',
        ]);
        
        // التأكد من أن المنتج موجود
        $product = Product::findOrFail($productId);
        
        // التأكد من أن المستخدم لم يعلق على هذا المنتج من قبل
        $existingComment = ProductComments::where('product_id', $productId)
            ->where('user_id', Auth::id())
            ->first();
            
        if ($existingComment) {
            return redirect()->route('product-comments.edit', $existingComment->id)
                ->with('warning', 'لديك تعليق سابق على هذا المنتج، يرجى تعديله بدلاً من إنشاء تعليق جديد.');
        }
        
        $comment = ProductComments::create([
            'product_id' => $productId,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'rating' => $request->rating,
            'is_active' => true, // يمكنك تغيير هذا حسب سياسة التطبيق
        ]);
        
        // تحديث متوسط تقييم المنتج
        $this->updateProductRating($productId);
        
        return redirect()->route('products.show', $productId)
            ->with('success', 'تم إضافة تعليقك بنجاح!');
    }

    /**
     * عرض تعليق محدد
     */
    public function show($id)
    {
        $comment = ProductComments::with(['product', 'user'])
            ->findOrFail($id);
            
        return view('product-comments.show', compact('comment'));
    }

    /**
     * عرض نموذج تعديل تعليق
     */
    public function edit($id)
    {
        $comment = ProductComments::findOrFail($id);
        
        // التأكد من أن المستخدم هو صاحب التعليق أو لديه صلاحية التعديل
        // $this->authorize('update', $comment);
        
        return view('backend.comments.edit', compact('comment'));
    }

    /**
     * تحديث تعليق محدد
     */
    public function update(Request $request, $id)
    {
        
        $comment = ProductComments::findOrFail($id);
        
        // التأكد من أن المستخدم هو صاحب التعليق أو لديه صلاحية التعديل
        // $this->authorize('update', $comment);
        
        $request->validate([
            'comment' => 'required|string|min:10|max:1000',
            'is_active' => 'nullable|boolean',
            // 'rating' => 'nullable|integer|between:1,5',
        ]);

        $data = [];
        $data['comment'] = $request->comment;
        $data['is_active'] = !($request->isNotFilled('is_active')) ?  $request->is_active : 0 ;
        
        $comment->update($data);
        
        // تحديث متوسط تقييم المنتج
        // $this->updateProductRating($comment->product_id);
        
        return redirect()->back()->withInput()
            ->with('success', 'تم تحديث تعليقك بنجاح!');
    }

    /**
     * حذف تعليق
     */
    public function destroy($id)
    {
        $comment = ProductComments::findOrFail($id);
        
        // التأكد من أن المستخدم هو صاحب التعليق أو لديه صلاحية الحذف
        // $this->authorize('delete', $comment);
        
        $productId = $comment->load('product')->product->id;
        // dd($productId);
        $comment->delete();
        
        // تحديث متوسط تقييم المنتج
        // $this->updateProductRating($productId);
        
        return redirect()->back()->withInput()->withFragment('messages8')
            ->with('success', 'تم حذف التعليق بنجاح!');
    }

    /**
     * تفعيل/تعطيل التعليق (للمسؤولين)
     */
    public function toggleStatus($id)
    {
        $comment = ProductComments::findOrFail($id);
        
        // التأكد من أن المستخدم لديه صلاحية تعديل حالة التعليق
        // $this->authorize('toggleStatus', $comment);
        
        $comment->update([
            'is_active' => !$comment->is_active
        ]);
        
        return back()->with('success', 'تم تغيير حالة التعليق بنجاح!');
    }

    /**
     * دالة مساعدة لتحديث متوسط تقييم المنتج
     */
    private function updateProductRating($productId)
    {
        $averageRating = ProductComments::where('product_id', $productId)
            ->whereNotNull('rating')
            ->where('is_active', true)
            ->avg('rating');
            
        Product::where('id', $productId)->update([
            'average_rating' => round($averageRating, 1)
        ]);
    }
    
    /**
     * عرض التعليقات للمسؤول (مع جميع الحقول)
     */
    public function adminIndex()
    {
        // التأكد من أن المستخدم مسؤول
        // $this->authorize('viewAny', ProductComments::class);
        
        $comments = ProductComments::with(['product.media', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            // dd($comments);
            
        return view('backend.comments.index', compact('comments'));
    }
}