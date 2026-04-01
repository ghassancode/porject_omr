@php
use Illuminate\Support\Facades\Auth;
$cartCount = 0;
$favoritesCount = 0;

if (Auth::check()) {
    $cartCount = \App\Models\Cart::where('user_id', Auth::id())->withCount('items')->first()?->items_count ?? 0;
    $favoritesCount = Auth::user()->favorites()->count() ?? 0;
} else {
    $cartCount = count(session('cart', []));
}
@endphp

<style>
.mobile-bottom-nav {
    height: 80px;
    backdrop-filter: blur(12px);
    background: rgba(255, 255, 255, 0.95);
    border-top: 1px solid #e5e7eb;
    box-shadow: 0 -8px 30px rgba(15, 23, 42, 0.12);
    z-index: 9999;
}

.mobile-bottom-nav .nav-container {
    display: flex;
    justify-content: space-around;
    align-items: center;
    height: 100%;
    direction: rtl;
}

.mobile-bottom-nav .nav-btn {
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #374151;
    font-size: 11px;
    font-weight: 600;
    transition: all .25s ease;
    padding: 8px 10px;
    border-radius: 12px;
    min-width: 68px;
    flex: 1 1 0;
    max-width: 96px;
}

.mobile-bottom-nav .nav-btn span {
    margin-top: 5px;
    letter-spacing: -0.1px;
}

.mobile-bottom-nav .icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 2px;
    transition: all .25s ease;
    position: relative;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.35);
}

.icon-wrapper.shop {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.icon-wrapper.cart {
    background: linear-gradient(135deg, #f59e0b, #f97316);
    color: white;
}

.icon-wrapper.orders {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.icon-wrapper.favorites {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
}

.nav-btn:hover .icon-wrapper {
    transform: translateY(-4px) scale(1.06);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
}

.nav-btn:hover,
.nav-btn.active {
    color: #111827;
}

.nav-btn.active .icon-wrapper {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
}

.nav-btn.active span:last-child {
    font-weight: 700;
}

.cart-badge {
    position: absolute;
    top: -3px;
    right: -3px;
    background: #ef4444;
    color: white;
    font-size: 11px;
    font-weight: 700;
    min-width: 21px;
    height: 21px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
    border: 2px solid #fff;
}

@media(max-width: 480px) {
    .mobile-bottom-nav .icon-wrapper {
        width: 44px;
        height: 44px;
        font-size: 20px;
    }

    .mobile-bottom-nav .nav-btn {
        min-width: 60px;
        padding: 8px 6px;
    }

    .mobile-bottom-nav {
        height: 85px;
    }
}
</style>

<div class="d-md-none" style="height: 92px;"></div>

<div class="mobile-bottom-nav d-md-none fixed-bottom">
    <div class="nav-container">
        <!-- شراء -->
        <a href="{{ route('product.home') }}" class="nav-btn {{ request()->routeIs('product.home') ? 'active' : '' }}">
            <div class="icon-wrapper shop">
                <i class="feather icon-package" style="color: #fff;"></i>
            </div>
            <span>شراء</span>
        </a>

        <!-- سلة -->
        <a href="{{ route('client.cart.index') }}" class="nav-btn {{ request()->routeIs('client.cart.*') ? 'active' : '' }}">
            <div class="icon-wrapper cart">
                <i class="feather icon-shopping-cart" style="color: #fff;"></i>
                @if($cartCount > 0)
                <span class="cart-badge" id="mobile-cart-badge-count">
                    {{ $cartCount }}
                </span>
                @else
                <span class="cart-badge" id="mobile-cart-badge-count" style="display: none">0</span>
                @endif
            </div>
            <span>سلة</span>
        </a>

        @auth
        <!-- المفضلة -->
        <a href="{{ route('client.favorites.index') }}" class="nav-btn {{ request()->routeIs('client.favorites.*') ? 'active' : '' }}">
            <div class="icon-wrapper favorites">
                <i class="feather icon-heart" style="color: #fff;"></i>
                @if($favoritesCount > 0)
                <span class="cart-badge" id="mobile-favorites-badge-count">
                    {{ $favoritesCount }}
                </span>
                @endif
            </div>
            <span>المفضلة</span>
        </a>
        @endauth

        <!-- طلباتي -->
        <a href="{{ route('client.orders.index') }}" class="nav-btn {{ request()->routeIs('client.orders.*') ? 'active' : '' }}">
            <div class="icon-wrapper orders">
                <i class="feather icon-file-text" style="color: #fff;"></i>
            </div>
            <span>طلباتي</span>
        </a>
    </div>
</div>
