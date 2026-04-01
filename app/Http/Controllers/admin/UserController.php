<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Http\Requests\Admin\ChangePasswordRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    function setting() {
        return view('backend.setting');
    }
    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        // التحقق من الصلاحية
        // $this->authorize('viewAny', User::class);
        
        // البحث والتصفية
        $query = User::query();
        
        // البحث
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->search($search);
        }
        
        // تصفية حسب الدور
        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }
        
        // ترتيب النتائج
        $query->orderBy('created_at', 'desc');
        
        // التصفح (Paginate)
        $users = $query->paginate(15);
        
        // إحصاءات
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'editors' => User::where('role', 'editor')->count(),
            'users' => User::where('role', 'user')->count(),
        ];
        return view('backend.users.index', compact('users', 'stats'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        // $this->authorize('create', User::class);
        
        return view('backend.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(UserStoreRequest $request)
    {
        // $this->authorize('create', User::class);
        
        // استخدام transaction للتأكد من سلامة البيانات
        DB::beginTransaction();
        
        try {
            $user = User::create([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'address' => $request->address,
                'name_market' => $request->name_market,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'email_verified_at' => now(), // تأكيد البريد تلقائياً
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.users.show', $user)
                ->with('success', 'تم إنشاء المستخدم بنجاح.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء المستخدم: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        // $this->authorize('view', $user);
        
        // تحميل العلاقات
        $user->loadCount(['orders', 'carts']);
        $user->load(['orders' => function($query) {
            $query->latest()->take(5);
        }]);
        
        return view('backend.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        // $this->authorize('update', $user);
        
        return view('backend.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UserUpdateRequest $request, User $user)
    {
        // $this->authorize('update', $user);
        
        DB::beginTransaction();
        
        try {
            $user->update([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'address' => $request->address,
                'name_market' => $request->name_market,
                'email' => $request->email,
                'role' => $request->role,
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.users.show', $user)
                ->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث المستخدم: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // $this->authorize('delete', $user);
        
        if ($user->orders()->exists() || $user->carts()->exists()) {
            $user->update(['is_active' => false]);
            
            return redirect()->route('admin.users.index')
                ->with('warning', 'لم يتم حذف المستخدم لأنه لديه طلبات أو سلات نشطة. تم تعطيل حسابه بدلاً من ذلك.');
        }
        
        DB::beginTransaction();
        
        try {
            $user->delete();
            
            DB::commit();
            
            return redirect()->route('admin.users.index')
                ->with('success', 'تم حذف المستخدم بنجاح.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'حدث خطأ أثناء حذف المستخدم: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for changing user's password.
     */
    public function editPassword(User $user)
    {
        // $this->authorize('changePassword', $user);
        
        return view('backend.users.change_password', compact('user'));
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(ChangePasswordRequest $request, User $user)
    {
        // $this->authorize('changePassword', $user);
        DB::beginTransaction();
        
        try {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.users.show', $user)
                ->with('success', 'تم تغيير كلمة المرور بنجاح.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء تغيير كلمة المرور: ' . $e->getMessage());
        }
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive(User $user)
    {
        $user->update(['is_active' => false]);
        
        $status = $user->is_active ? 'مفعل' : 'معطل';
        
        return back()->with('success', "تم $status حساب المستخدم بنجاح.");
    }

//     public function toggleActive(User $user)
// {
    
//     $user->update([
//         'email_verified_at' => $user->email_verified_at ? null : now()
//     ]);
    
//     return response()->json([
//         'success' => true,
//         'message' => 'تم تغيير حالة المستخدم بنجاح'
//     ]);
// }

    /**
     * Export users to CSV.
     */
    public function export(Request $request)
    {
        // $this->authorize('viewAny', User::class);
        
        $users = User::select([
            'id', 'name', 'email', 'mobile', 'name_market', 
            'address', 'role', 'email_verified_at', 'created_at'
        ])->get();
        
        $filename = "users_export_" . date('Y-m-d_H-i-s') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // عنوان العمود بالعربية
            fputcsv($file, [
                'ID', 'الاسم', 'البريد الإلكتروني', 'الجوال', 'اسم المتجر',
                'العنوان', 'الدور', 'تاريخ تأكيد البريد', 'تاريخ الإنشاء'
            ]);
            
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->mobile,
                    $user->name_market,
                    $user->address,
                    $user->role,
                    $user->email_verified_at ? $user->email_verified_at->format('Y-m-d H:i:s') : '',
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}