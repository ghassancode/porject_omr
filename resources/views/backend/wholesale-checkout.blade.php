<x-app-layout>
    <style>
        :root {
            --brand-color: #404E67;
            --brand-color-light: #5a6b84;
        }
        
        .checkout-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .checkout-header {
            background: linear-gradient(135deg, var(--brand-color) 0%, var(--brand-color-light) 100%);
            color: white;
            padding: 20px;
        }
        
        .product-item {
            border-bottom: 1px solid #eee;
            padding: 20px;
        }
        
        .product-item:last-child {
            border-bottom: none;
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
        
        .form-card {
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 20px;
            background: #fafafa;
        }
        
        .form-label-custom {
            color: var(--brand-color);
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, #404E67 0%, #5a6b84 100%);
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(64, 78, 103, 0.4);
        }
        
        .info-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeeba 100%);
            border-radius: 12px;
            padding: 15px;
            border-right: 4px solid #ffc107;
        }
        
        @media (max-width: 768px) {
            .page-body {
                padding: 0;
            }
            .checkout-card {
                border-radius: 0;
                box-shadow: none;
                margin: -15px;
            }
            
            .product-item {
                flex-direction: row !important;
                text-align: right;
                padding: 15px 10px;
                gap: 10px;
            }
            
            .product-item img {
                width: 70px !important;
                height: 70px !important;
                flex-shrink: 0 !important;
            }
            
            .product-item .flex-grow-1 {
                flex-grow: 1;
                min-width: 0;
                padding: 0 8px;
            }
            
            .product-item .flex-grow-1 h6 {
                font-size: 14px !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            
            .product-item .text-end {
                flex-shrink: 0;
            }
            
            .product-item .price-badge {
                font-size: 14px !important;
                padding: 8px 12px !important;
            }
            
            .currency-toggle {
                flex-direction: column;
            }
            
            .currency-toggle label {
                padding: 12px;
            }
            
            .total-section {
                margin-top: 15px;
            }
            
            .form-card {
                padding: 15px;
            }
            
            .info-box {
                padding: 10px;
            }
            
            .checkout-header {
                padding: 15px;
            }
            
            .checkout-header h5 {
                font-size: 16px;
            }
            
            .price-badge {
                font-size: 18px;
                padding: 10px 20px;
            }
        }
    </style>

    <div class="main-body">
        <div class="page-wrapper p-0">
            <div class="page-body">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Products List -->
                        <div class="col-lg-7 mb-4">
                            <div class="card checkout-card">
                                <div class="checkout-header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            <i class="icofont icofont-shopping-basket me-2"></i>
                                            طلب الجملة
                                        </h5>
                                        <span class="badge badge-light text-dark">
                                            {{ count($cartItems) }} منتج
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    @forelse($cartItems as $item)
                                        <div class="product-item d-flex align-items-center p-3 border-bottom">
                                            <img src="{{ $item->product->media->first()?->filename ? asset('images/product/' . $item->product->media->first()->filename) : asset('logo.png') }}" 
                                                 class="rounded shadow-sm flex-shrink-0" style="width: 100px; height: 100px; object-fit: cover;">
                                            <div class="flex-grow-1 px-3">
                                                <h6 class="mb-2 fw-bold" style="font-size: 16px;">{{ $item->product->name }}</h6>
                                                <div class="d-flex flex-wrap gap-2 mb-2">
                                                    <small class="text-muted bg-light px-2 py-1 rounded">
                                                        <i class="icofont icofont-bar-code"></i> {{ $item->product->code }}
                                                    </small>
                                                    <small class="text-muted bg-light px-2 py-1 rounded">
                                                        <i class="icofont icofont-package"></i> {{ $item->product->package_quantity }} {{ $item->product->package_unit }}
                                                    </small>
                                                </div>
                                                <span class="badge bg-primary">{{ $item->quantity }} × {{ number_format(($item->price ?? $item->price_per_unit) * $usdRate, 0) }} ل.س</span>
                                            </div>
                                            <div class="text-end flex-shrink-0">
                                                <div class="price-badge" style="font-size: 16px; padding: 10px 18px;">
                                                    <span class="item-price" data-usd="{{ ($item->price ?? $item->price_per_unit) * $item->quantity }}">
                                                        {{ number_format((($item->price ?? $item->price_per_unit) * $item->quantity) * $usdRate, 0) }}
                                                    </span>
                                                    <span class="currency-symbol">ل.س</span>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5">
                                            <i class="icofont icofont-cart fs-1 text-muted"></i>
                                            <h5 class="mt-3">السلة فارغة</h5>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Checkout Form -->
                        <div class="col-lg-5">
                            <div class="card checkout-card">
                                <div class="checkout-header">
                                    <h5 class="mb-0">
                                        <i class="icofont icofont-truck-loaded me-2"></i>
                                        تأكيد الطلب
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <!-- User Info -->
                                    <div class="info-box mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ auth()->user()->name_market ?? auth()->user()->name }}</strong>
                                                <br>
                                                <small>{{ auth()->user()->mobile }}</small>
                                            </div>
                                            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-dark">
                                                تعديل
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Currency Toggle -->
                                    <div class="mb-4">
                                        <label class="form-label-custom d-block">اختر العملة</label>
                                        <div class="currency-toggle">
                                            <input type="radio" name="currency" id="syp" value="syp" checked>
                                            <label for="syp">
                                                <i class="icofont icofont-money"></i>ليرة سورية
                                            </label>
                                            <input type="radio" name="currency" id="usd" value="usd">
                                            <label for="usd">
                                                <i class="icofont icofont-dollar"></i> دولار أمريكي
                                            </label>
                                        </div>
                                        <small class="text-muted mt-1 d-block">
                                            <i class="icofont icofont-info-circle"></i>
                                            سعر الصرف: 1$ = {{ number_format($usdRate) }} ل.س
                                        </small>
                                    </div>

                                    <!-- Total -->
                                    <div class="total-section mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>المجموع الكلي</span>
                                            <span class="fs-4 fw-bold">
                                                <span id="totalAmount">{{ number_format($total * $usdRate, 0) }}</span>
                                                <span id="totalCurrency">ل.س</span>
                                            </span>
                                        </div>
                                    </div>

                                    <form action="{{ route('client.checkout.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="currency" id="currencyInput" value="syp">
                                        
                                        <div class="form-group mb-3">
                                            <label class="form-label-custom">عنوان التسليم *</label>
                                            <textarea name="shipping_address" class="form-control" rows="2" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="form-label-custom">رقم الجوال *</label>
                                            <input type="text" name="shipping_phone" class="form-control" 
                                                   value="{{ old('shipping_phone', auth()->user()->mobile) }}" required>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="form-label-custom">ملاحظات</label>
                                            <textarea name="notes" class="form-control" rows="2" placeholder="ملاحظات خاصة..."></textarea>
                                        </div>

                                        <input type="hidden" name="payment_method" value="cash">

                                        @if($errors->any())
                                            <div class="alert alert-danger">
                                                @foreach($errors->all() as $error)
                                                    <div>{{ $error }}</div>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if(session('error'))
                                            <div class="alert alert-danger">{{ session('error') }}</div>
                                        @endif

                                        <button type="submit" class="btn btn-checkout text-white w-100">
                                            <i class="icofont icofont-check-circled me-2"></i>
                                            تأكيد الطلب
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var totalUSD = {{ $total }};
    var usdRate = {{ $usdRate }};
    
    var totalAmount = document.getElementById('totalAmount');
    var totalCurrency = document.getElementById('totalCurrency');
    var currencyInput = document.getElementById('currencyInput');
    var sypRadio = document.getElementById('syp');
    var usdRadio = document.getElementById('usd');
    var itemPrices = document.querySelectorAll('.item-price');
    var currencySymbols = document.querySelectorAll('.currency-symbol');
    
    function updatePrices(isSyp) {
        if (isSyp) {
            var totalSyp = totalUSD * usdRate;
            totalAmount.textContent = totalSyp.toLocaleString();
            totalCurrency.textContent = 'ل.س';
            currencyInput.value = 'syp';
            
            itemPrices.forEach(function(el) {
                var usdVal = parseFloat(el.dataset.usd);
                el.textContent = (usdVal * usdRate).toLocaleString();
            });
            currencySymbols.forEach(function(el) { el.textContent = 'ل.س'; });
        } else {
            totalAmount.textContent = totalUSD.toFixed(2);
            totalCurrency.textContent = '$';
            currencyInput.value = 'usd';
            
            itemPrices.forEach(function(el) {
                el.textContent = parseFloat(el.dataset.usd).toFixed(2);
            });
            currencySymbols.forEach(function(el) { el.textContent = '$'; });
        }
    }
    
    sypRadio.addEventListener('change', function() { updatePrices(true); });
    usdRadio.addEventListener('change', function() { updatePrices(false); });
});
</script>
