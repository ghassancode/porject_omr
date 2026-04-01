@php
use Illuminate\Support\Str;
$usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;
$visibleFavorites = $favorites->filter(fn($favorite) => $favorite->product && $favorite->product->is_show == 1);
@endphp

<x-app-layout>
<style>
    .favorites-shell {
        background: linear-gradient(180deg, #fff7f7 0%, #ffffff 220px);
        min-height: calc(100vh - 90px);
    }

    .favorites-hero {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border: 1px solid #ffe4e6;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 18px 50px rgba(190, 24, 93, 0.08);
        margin-bottom: 24px;
    }

    .favorites-kpi {
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid #ffe4e6;
        border-radius: 18px;
        padding: 14px 16px;
        height: 100%;
    }

    .favorites-kpi strong {
        display: block;
        color: #0f172a;
        font-size: 1.2rem;
    }

    .favorites-kpi span {
        color: #64748b;
        font-size: 0.85rem;
    }

    .favorites-hero-intro {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
    }

    .favorites-hero-icon {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: linear-gradient(135deg, #fb7185, #e11d48);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
        box-shadow: 0 15px 30px rgba(225, 29, 72, 0.2);
        flex: 0 0 56px;
    }

    .favorites-hero-copy {
        min-width: 0;
    }

    .favorites-grid {
        row-gap: 18px;
    }

    .favorite-product-card {
        border: 0;
        border-radius: 22px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        height: 100%;
    }

    .favorite-product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 45px rgba(15, 23, 42, 0.13);
    }

    .favorite-media {
        position: relative;
        height: 230px;
        background: linear-gradient(135deg, #f8fafc, #eef2ff);
        overflow: hidden;
    }

    .favorite-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .favorite-remove-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.95);
        color: #e11d48;
        box-shadow: 0 10px 25px rgba(225, 29, 72, 0.18);
    }

    .favorite-status {
        position: absolute;
        left: 12px;
        bottom: 12px;
        z-index: 2;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .favorite-status.is-off {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .favorite-body {
        padding: 16px;
    }

    .favorite-title {
        color: #0f172a;
        font-size: 0.98rem;
        font-weight: 700;
        line-height: 1.5;
        min-height: 46px;
    }

    .favorite-desc {
        color: #64748b;
        font-size: 0.82rem;
        line-height: 1.7;
        min-height: 44px;
        margin-bottom: 12px;
    }

    .favorite-price-box {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        margin-bottom: 14px;
    }

    .favorite-price-box small {
        display: block;
        color: #64748b;
        margin-bottom: 4px;
        font-size: 0.72rem;
    }

    .favorite-price-box strong {
        color: #0f172a;
        font-size: 0.95rem;
    }

    .favorite-actions {
        display: flex;
        gap: 8px;
    }

    .favorite-actions .btn {
        border-radius: 14px;
        font-weight: 700;
        padding: 10px 12px;
    }

    .favorite-empty {
        background: linear-gradient(135deg, #ffffff 0%, #fff7ed 100%);
        border: 1px solid #fed7aa;
        border-radius: 24px;
        padding: 56px 24px;
        text-align: center;
        box-shadow: 0 18px 50px rgba(249, 115, 22, 0.08);
    }

    .favorite-empty-icon {
        width: 84px;
        height: 84px;
        margin: 0 auto 18px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #fb7185, #e11d48);
        color: #fff;
        font-size: 2rem;
        box-shadow: 0 18px 36px rgba(225, 29, 72, 0.22);
    }

    @media (max-width: 768px) {
        .favorites-hero {
            padding: 18px;
            border-radius: 20px;
        }

        .favorites-hero-intro {
            align-items: flex-start;
        }

        .favorites-hero-icon {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            font-size: 1.25rem;
            border-radius: 16px;
        }

        .favorite-media {
            height: 190px;
        }

        .favorite-title {
            min-height: auto;
        }

        .favorite-desc {
            min-height: auto;
        }
    }
</style>

<div class="main-body favorites-shell">
    <div class="page-wrapper">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                        <div class="d-inline">
                            <h4 class="mb-0">منتجاتي المفضلة</h4>
                            <p class="text-muted mb-0">كل العناصر التي حفظتها للرجوع إليها بسرعة</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="page-header-breadcrumb">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">لوحة التحكم</a></li>
                            <li class="breadcrumb-item"><a href="#">المفضلة</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="favorites-hero">
                <div class="row align-items-center g-3">
                    <div class="col-lg-7">
                        <div class="favorites-hero-intro">
                            <div class="favorites-hero-icon">
                                <i class="icofont icofont-heart"></i>
                            </div>
                            <div class="favorites-hero-copy">
                                <h5 class="mb-1">مفضلة مرتبة وواضحة</h5>
                                <p class="text-muted mb-0">تابع المنتجات المحفوظة وأضفها إلى السلة مباشرة من نفس الصفحة.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="favorites-kpi">
                                    <strong>{{ $visibleFavorites->count() }}</strong>
                                    <span>منتج محفوظ</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="favorites-kpi">
                                    <strong>{{ $visibleFavorites->filter(fn($item) => $item->product && $item->product->is_active)->count() }}</strong>
                                    <span>متاح حالياً</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($visibleFavorites->isNotEmpty())
                <div class="row favorites-grid">
                    @foreach($visibleFavorites as $favorite)
                        @php $product = $favorite->product; @endphp
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="favorite-product-card">
                                <div class="favorite-media">
                                    <button type="button" class="favorite-remove-btn" onclick="removeFromFavorites({{ $product->id }})" title="إزالة من المفضلة">
                                        <i class="icofont icofont-heart"></i>
                                    </button>

                                    <span class="favorite-status {{ $product->is_active ? '' : 'is-off' }}">
                                        {{ $product->is_active ? 'متوفر' : 'غير متوفر' }}
                                    </span>

                                    <a href="{{ route('products.show', $product->id) }}" class="d-block h-100">
                                        @if($product->media->isNotEmpty())
                                            <img src="{{ asset(App\Models\ProductImage::$file_scr_image_medium . $product->media->first()->filename) }}" alt="{{ $product->name }}">
                                        @else
                                            <img src="{{ asset('assets/admin/files/assets/images/OLS2VJ1.png') }}" alt="{{ $product->name }}">
                                        @endif
                                    </a>
                                </div>

                                <div class="favorite-body">
                                    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                                        <div class="favorite-title">{{ Str::limit($product->name, 42, '...') }}</div>
                                    </a>

                                    <div class="favorite-desc">{{ Str::limit(strip_tags($product->description ?? 'بدون وصف متاح حالياً.'), 90, '...') }}</div>

                                    <div class="favorite-price-box">
                                        <div>
                                            <small>سعر الجملة</small>
                                            <strong>${{ number_format($product->price_b, 2) }}</strong>
                                        </div>
                                        <div class="text-end">
                                            <small>بالليرة السورية</small>
                                            <strong>{{ number_format($product->price_b * $usdRate) }} ل.س</strong>
                                        </div>
                                    </div>

                                    <div class="favorite-actions">
                                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-light flex-fill border">
                                            <i class="icofont icofont-eye me-1"></i>
                                            عرض
                                        </a>
                                        @if($product->is_active)
                                            <button type="button" class="btn btn-success flex-fill add-to-cart-btn" data-product-id="{{ $product->id }}">
                                                <i class="icofont icofont-cart-alt me-1"></i>
                                                للسلة
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-secondary flex-fill" disabled>
                                                غير متوفر
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="favorite-empty">
                    <div class="favorite-empty-icon">
                        <i class="icofont icofont-heart-alt"></i>
                    </div>
                    <h4 class="mb-2">لا توجد منتجات مفضلة بعد</h4>
                    <p class="text-muted mb-4">احفظ المنتجات التي تعجبك لتجدها هنا بشكل مرتب وسريع.</p>
                    <a href="{{ route('product.home') }}" class="btn btn-primary px-4 py-2">
                        <i class="icofont icofont-shopping-cart me-1"></i>
                        تصفح المنتجات
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<x-mobile-bottom-nav />

<script>
function removeFromFavorites(productId) {
    if (confirm('هل أنت متأكد من إزالة هذا المنتج من المفضلة؟')) {
        fetch(`/favorites/toggle/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

document.querySelectorAll('.add-to-cart-btn').forEach(button => {
    button.addEventListener('click', async function(e) {
        e.preventDefault();
        const productId = this.getAttribute('data-product-id');
        const buttonElement = this;
        const originalHTML = buttonElement.innerHTML;

        buttonElement.innerHTML = '<i class="icofont icofont-spinner icofont-spin"></i>';
        buttonElement.disabled = true;

        try {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);
            formData.append('_token', '{{ csrf_token() }}');

            const response = await fetch('/dashboard/cart/add', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();
            if (data.success) {
                buttonElement.innerHTML = '<i class="icofont icofont-check"></i> تمت';
            } else {
                alert(data.message || 'حدث خطأ');
                buttonElement.innerHTML = originalHTML;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('خطأ في الاتصال بالخادم');
            buttonElement.innerHTML = originalHTML;
        } finally {
            setTimeout(() => {
                buttonElement.disabled = false;
                buttonElement.innerHTML = originalHTML;
            }, 900);
        }
    });
});
</script>
@section('script')
<script src="{{ asset('assets/admin/files/assets/js/pcoded.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/jquery.mCustomScrollbar.concat.min.js') }}"></script>
@endsection
</x-app-layout>
