<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'name_market',
        'is_active',
        'address',
        'mobile',
        'email',
        'password',
        'role',
        'login_count',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'bool',
            'password' => 'hashed',
            'login_count' => 'integer',
            'last_login_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function productComments()
    {
        return $this->hasMany(ProductComments::class);
    }

    /**
     * نطاق للبحث بالمستخدم حسب الاسم أو البريد الإلكتروني
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%")
                     ->orWhere('mobile', 'like', "%{$search}%");
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    // العلاقة مع الطلبات
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // الحصول على السلة النشطة
    public function getActiveCart(): Cart
    {
        $cart = Cart::getActiveCart($this);
        
        if (!$cart) {
            $cart = Cart::createNewCart($this);
        }
        
        return $cart;
    }

    // التحقق إذا كان المستخدم محرراً
    public function isEditor()
    {
        return $this->role === 'editor' || $this->isAdmin();
    }

    // الحصول على عنوان الشحن
    public function getShippingAddress(): string
    {
        return $this->address;
    }

    // الحصول على هاتف الشحن
    public function getShippingPhone(): string
    {
        return $this->mobile;
    }
    public function isActive(): string
    {
        return $this->is_active == true;
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteProducts()
    {
        return $this->belongsToMany(Product::class, 'favorites');
    }

    public function hasFavorite(Product $product)
    {
        return $this->favoriteProducts()->where('product_id', $product->id)->exists();
    }
}