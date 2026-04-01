<x-app-layout>
    <style>
        :root {
            --brand-color: #404E67;
            --brand-color-light: #5a6b84;
        }
        
        .cart-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .cart-header {
            background: linear-gradient(135deg, var(--brand-color) 0%, var(--brand-color-light) 100%);
            color: white;
            padding: 20px;
        }
        
        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .cart-item:hover {
            background: #f8f9fa;
        }
        
        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .cart-item h6 {
            color: var(--brand-color);
            font-weight: 600;
        }
        
        .price-badge {
            background: linear-gradient(135deg, #404E67 0%, #5a6b84 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
        }
        
        .total-section {
            background: linear-gradient(135deg, #404E67 0%, #5a6b84 100%);
            color: white;
            border-radius: 12px;
            padding: 20px;
        }
        
        .currency-toggle {
            display: flex;
            gap: 10px;
            background: #f8f9fa;
            padding: 5px;
            border-radius: 25px;
        }
        
        .currency-toggle label {
            flex: 1;
            text-align: center;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            margin: 0;
            font-weight: 600;
        }
        
        .currency-toggle input {
            display: none;
        }
        
        .currency-toggle input:checked + label {
            background: var(--brand-color);
            color: white;
            box-shadow: 0 4px 10px rgba(64, 78, 103, 0.3);
        }
        
        .qty-btn {
            background: var(--brand-color);
            color: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .qty-btn:hover {
            background: var(--brand-color-light);
        }
        
        .qty-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .qty-input {
            width: 50px;
            text-align: center;
            border: 2px solid var(--brand-color);
            border-radius: 8px;
            font-weight: 600;
            padding: 5px;
        }
        
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .delete-btn:hover {
            background: #c82333;
        }
        
        .btn-main {
            background: linear-gradient(135deg, #404E67 0%, #5a6b84 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
            width: 100%;
        }
        
        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(64, 78, 103, 0.4);
            color: white;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #404E67;
            color: #404E67;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            text-align: center;
        }
        
        .btn-outline:hover {
            background: #404E67;
            color: white;
        }
        
        .empty-cart {
            padding: 80px 20px;
        }
        
        .empty-cart i {
            font-size: 100px;
            color: #dee2e6;
        }

        .mobile-checkout-bar {
            display: none;
        }
        
        @media (max-width: 768px) {
            .page-body {
                padding: 0 0 90px;
            }

            .order-summary-column {
                display: none;
            }

            .mobile-checkout-bar {
                display: block;
                position: fixed;
                left: 12px;
                right: 12px;
                bottom: 96px;
                z-index: 1030;
                background: rgba(255, 255, 255, 0.96);
                border: 1px solid #e2e8f0;
                border-radius: 18px;
                box-shadow: 0 14px 34px rgba(15, 23, 42, 0.14);
                backdrop-filter: blur(10px);
                padding: 12px;
            }

            .mobile-checkout-bar .mobile-total-label {
                font-size: 12px;
                color: #64748b;
            }

            .mobile-checkout-bar .mobile-total-value {
                font-size: 18px;
                font-weight: 700;
                color: var(--brand-color);
            }

            .mobile-checkout-bar .btn-main,
            .mobile-checkout-bar .btn-outline {
                padding: 10px 18px;
                width: auto;
                white-space: nowrap;
            }
            
            .cart-card {
                border-radius: 0;
                box-shadow: none;
                margin: -15px;
            }
            
            .cart-item {
                flex-direction: row;
                flex-wrap: wrap;
                text-align: right;
                padding: 12px;
                gap: 10px;
            }
            
            .cart-item img {
                width: 70px;
                height: 70px;
                flex-shrink: 0;
                margin-bottom: 0;
            }
            
            .cart-item .flex-grow-1 {
                flex: 1;
                min-width: 0;
                padding: 0 10px !important;
            }
            
            .cart-item .flex-grow-1 h6 {
                font-size: 14px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            
            .cart-item .flex-grow-1 .d-flex {
                justify-content: flex-start;
            }
            
            .cart-item .text-end {
                width: auto;
                flex-shrink: 0;
                display: flex;
                flex-direction: row;
                align-items: center;
                gap: 8px;
            }
            
            .price-badge {
                padding: 6px 12px;
                font-size: 13px;
            }
            
            .cart-item .d-flex.align-items-center.gap-2 {
                flex-wrap: wrap;
            }
        }
        
        @media (max-width: 480px) {
            .cart-item {
                gap: 8px;
            }

            .mobile-checkout-bar {
                left: 8px;
                right: 8px;
                bottom: 92px;
            }
            
            .cart-item img {
                width: 60px;
                height: 60px;
            }
            
            .cart-item .flex-grow-1 {
                padding: 0 5px !important;
            }
            
            .cart-item .text-end {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>

    @php
        $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;
    @endphp

    <div class="main-body">
        <div class="page-wrapper p-0">
            <div class="page-body">
                <div class="container-fluid">
                    @if($cartItems && count($cartItems) > 0)
                    <div class="row">
                        <!-- Cart Items -->
                        <div class="col-lg-8 mb-4">
                            <div class="card cart-card">
                                <div class="cart-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-0">
                                            <i class="icofont icofont-shopping-cart me-2"></i>
                                            عربة التسوق
                                        </h5>
                                        <small>{{ count($cartItems) }} منتج في السلة</small>
                                    </div>
                                    <a href="{{ route('product.home') }}" class="btn btn-light btn-sm">
                                        <i class="icofont icofont-plus"></i> إضافة المزيد
                                    </a>
                                </div>
                                <div class="card-body p-0">
                                    @foreach($cartItems as $item)
                                        <div class="cart-item d-flex align-items-center" id="cart-item-{{ $item->id }}">
                                            <img src="{{ $item->product->media->first() ? asset('images/product/' . $item->product->media->first()->filename) : asset('logo.png') }}" 
                                                 class="rounded shadow-sm" 
                                                 style="width: 100px; height: 100px; object-fit: cover; flex-shrink: 0;"
                                                 alt="{{ $item->name }}">
                                            
                                            <div class="flex-grow-1 px-3" style="min-width: 0;">
                                                <h6 class="mb-2 fw-bold" style="font-size: 16px;">{{ $item->name ?? $item->product->name ?? 'منتج بدون اسم' }}</h6>
                                                <div class="d-flex flex-wrap gap-2 mb-2">
                                                    <small class="text-muted bg-light px-2 py-1 rounded">
                                                        <i class="icofont icofont-bar-code"></i> {{ $item->product->code ?? '-' }}
                                                    </small>
                                                    <small class="text-muted bg-light px-2 py-1 rounded">
                                                        <i class="icofont icofont-package"></i> {{ $item->product->package_quantity ?? 1 }} {{ $item->product->package_unit ?? 'قطعة' }}
                                                    </small>
                                                    @php $unitType = $item->unit_type ?? 'retail'; @endphp
                                                    <span class="badge bg-{{ $unitType === 'wholesale' ? 'success' : 'info' }}">
                                                        {{ $unitType === 'wholesale' ? 'جملة' : 'مفرق' }}
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <button class="qty-btn" onclick="updateQuantity({{ $item->id }}, 'decrement')">
                                                        <i class="icofont icofont-minus"></i>
                                                    </button>
                                                    <input type="number" id="quantity-{{ $item->id }}" class="qty-input" 
                                                           value="{{ $item->quantity }}" min="0" 
                                                           data-item-id="{{ $item->id }}" 
                                                           data-price="{{ $item->price_per_unit }}">
                                                    <button class="qty-btn" onclick="updateQuantity({{ $item->id }}, 'increment')">
                                                        <i class="icofont icofont-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <div class="text-end flex-shrink-0" style="min-width: 100px;">
                                                <div class="price-badge mb-1">
                                                    <span class="item-total" id="item-total-syp-{{ $item->id }}" data-usd="{{ $item->total_price }}">
                                                        {{ number_format($item->total_price * $usdRate, 0) }} ل.س
                                                    </span>
                                                </div>
                                                @php $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000; @endphp
                                                <small class="text-success d-block" id="item-total-usd-{{ $item->id }}">{{ number_format($item->total_price, 2) }} $</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="col-lg-4 order-summary-column">
                            <div class="card cart-card">
                                <div class="cart-header">
                                    <h5 class="mb-0">
                                        <i class="icofont icofont-list"></i>
                                        ملخص الطلب
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @php $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000; @endphp
                                    
                                    <!-- Currency Toggle - just for display -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="color: #404E67;">سعر الصرف</label>
                                        <div class="p-2 rounded" style="background: #f8f9fa;">
                                            <small class="text-muted">1 دولار = {{ number_format($usdRate) }} ل.س</small>
                                        </div>
                                    </div>
                                    
                                    <div class="total-section mb-4">
                                        <div class="mb-2">
                                            <span class="fs-5">المجموع الكلي</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fs-4 fw-bold text-white" id="cart-total-syp">{{ number_format($totalAmount * $usdRate, 0) }} ل.س</span>
                                        </div>
                                        <div class="text-center">
                                            <span class="fs-5 fw-bold" style="color: #90EE90;" id="cart-total-usd">{{ number_format($totalAmount, 2) }} $</span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid gap-3">
                                        @if(auth()->check())
                                            <button class="btn btn-main" onclick="proceedToCheckout()">
                                                <i class="icofont icofont-check-circled me-2"></i>
                                                الذهاب للدفع
                                            </button>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-main">
                                                <i class="icofont icofont-user me-2"></i>
                                                سجل دخول للمتابعة
                                            </a>
                                        @endif
                                        
                                        <a href="{{ route('product.home') }}" class="btn btn-outline">
                                            <i class="icofont icofont-shopping-cart me-2"></i>
                                            متابعة التسوق
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mobile-checkout-bar d-lg-none">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <div class="mobile-total-label">المجموع الكلي</div>
                                <div class="mobile-total-value" id="mobile-cart-total-syp">{{ number_format($totalAmount * $usdRate, 0) }} ل.س</div>
                                <small class="text-success fw-bold" id="mobile-cart-total-usd">{{ number_format($totalAmount, 2) }} $</small>
                            </div>
                            <div>
                                @if(auth()->check())
                                    <button class="btn btn-main" onclick="proceedToCheckout()">
                                        <i class="icofont icofont-check-circled me-1"></i>
                                        الدفع
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-main">
                                        <i class="icofont icofont-user me-1"></i>
                                        تسجيل الدخول
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @else
                        <!-- Empty Cart -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card cart-card">
                                    <div class="card-body">
                                        <div class="empty-cart text-center">
                                            <i class="icofont icofont-cart"></i>
                                            <h3 class="mt-4 text-muted">عربة التسوق فارغة</h3>
                                            <p class="text-muted mb-4">لم تقم بإضافة أي منتجات بعد</p>
                                            <a href="{{ route('product.home') }}" class="btn btn-main" style="width: auto;">
                                                <i class="icofont icofont-shopping-cart me-2"></i>
                                                ابدأ التسوق الآن
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
    var isLoading = false;

    function updateCartBadgeCount(count) {
        console.log('🔄 تحديث البادج إلى:', count);
        
        // تحديث بادج الهيدر العلوي
        var badge = document.getElementById('cart-badge-count');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'inline-block' : 'none';
        }
        
        // تحديث بادج الشريط السفلي للموبايل
        var mobileBadge = document.getElementById('mobile-cart-badge-count');
        if (mobileBadge) {
            mobileBadge.textContent = count;
            mobileBadge.style.display = count > 0 ? 'inline-block' : 'none';
        }
    }

    function updateQuantity(itemId, action) {
        if (isLoading) return;
        
        var quantityInput = document.getElementById('quantity-' + itemId);
        if (!quantityInput) return;
        
        var currentQuantity = parseInt(quantityInput.value);
        var newQuantity = currentQuantity;
        
        if (action === 'increment') {
            newQuantity = currentQuantity + 1;
        } else if (action === 'decrement') {
            if (currentQuantity > 0) {
                newQuantity = currentQuantity - 1;
            }
        }
        
        // If quantity becomes 0, remove item automatically
        if (newQuantity === 0) {
            removeFromCart(itemId);
            return;
        }
        
        isLoading = true;
        
        fetch('{{ route("client.cart.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                item_id: itemId,
                quantity: newQuantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                quantityInput.value = newQuantity;
                var pricePerUnit = parseFloat(quantityInput.dataset.price);
                var newTotal = pricePerUnit * newQuantity;

                updateItemTotals(itemId, newTotal);
                updateCartSummaryTotals();
                updateCartBadgeCount(getVisibleCartCount());
            }
        })
        .catch(error => console.error('Error:', error))
        .finally(function() { isLoading = false; });
    }

    function updateItemTotals(itemId, totalUsd) {
        var itemTotalSyp = document.getElementById('item-total-syp-' + itemId);
        var itemTotalUsd = document.getElementById('item-total-usd-' + itemId);
        var usdRate = {{ \App\Models\Setting::getSettings()->usd_rate ?? 14000 }};

        if (itemTotalSyp) {
            itemTotalSyp.textContent = Number(totalUsd * usdRate).toLocaleString('en-US') + ' ل.س';
        }

        if (itemTotalUsd) {
            itemTotalUsd.textContent = Number(totalUsd).toFixed(2) + ' $';
        }
    }

    function updateCartSummaryTotals() {
        var usdRate = {{ \App\Models\Setting::getSettings()->usd_rate ?? 14000 }};
        var totalUsd = 0;

        document.querySelectorAll('.qty-input').forEach(function(input) {
            var qty = parseInt(input.value) || 0;
            var price = parseFloat(input.dataset.price) || 0;
            totalUsd += qty * price;
        });

        var cartTotalSyp = document.getElementById('cart-total-syp');
        var cartTotalUsd = document.getElementById('cart-total-usd');

        if (cartTotalSyp) {
            cartTotalSyp.textContent = Number(totalUsd * usdRate).toLocaleString('en-US') + ' ل.س';
        }

        if (cartTotalUsd) {
            cartTotalUsd.textContent = Number(totalUsd).toFixed(2) + ' $';
        }

        var mobileCartTotalSyp = document.getElementById('mobile-cart-total-syp');
        var mobileCartTotalUsd = document.getElementById('mobile-cart-total-usd');

        if (mobileCartTotalSyp) {
            mobileCartTotalSyp.textContent = Number(totalUsd * usdRate).toLocaleString('en-US') + ' ل.س';
        }

        if (mobileCartTotalUsd) {
            mobileCartTotalUsd.textContent = Number(totalUsd).toFixed(2) + ' $';
        }
    }

    function getVisibleCartCount() {
        return document.querySelectorAll('.qty-input').length;
    }

    function removeFromCart(itemId) {
        if (isLoading) return;
        
        if (confirm('هل أنت متأكد من إزالة هذا المنتج؟')) {
            isLoading = true;
            
            fetch('{{ route("client.cart.remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ item_id: itemId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // تحديث عداد السلة
                    updateCartBadgeCount(data.cart_count);
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error))
            .finally(function() { isLoading = false; });
        }
    }

    function proceedToCheckout() {
        window.location.href = '{{ route("client.checkout.index") }}';
    }

    document.querySelectorAll('.qty-input').forEach(function(input) {
        input.addEventListener('change', function() {
            var itemId = this.dataset.itemId;
            var newQty = parseInt(this.value);
            if (!isNaN(newQty) && newQty >= 1) {
                var currentQty = parseInt(this.defaultValue);
                if (newQty !== currentQty) {
                    this.value = newQty;
                    updateQuantity(itemId, 'manual');
                }
            } else {
                this.value = this.defaultValue;
            }
        });
    });
    </script>
    <x-mobile-bottom-nav />
</x-app-layout>
