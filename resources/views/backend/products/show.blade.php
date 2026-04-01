<x-app-layout>
    @php
    $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;
    @endphp
    @section('style')
    <!-- slick css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/bower_components/slick-carousel/css/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/bower_components/slick-carousel/css/slick-theme.css') }}">

    <style>
        /* تنسيق عام RTL */
        .main-body {
            direction: rtl;
            text-align: right;
        }
        
        /* إصلاحات السلايدر */
        .slick-slider.slick-initialized {
            direction: ltr !important;
        }

        .slick-list {
            direction: ltr !important;
        }

        .slick-slide {
            float: left !important;
        }

        /* تنسيق الصور الجانبية */
        .vertical-slider-container {
            display: flex;
            flex-direction: row-reverse;
            gap: 20px;
        }

        .vertical-thumbnails {
            width: 100px;
        }

        .vertical-thumbnail-slider .slick-slide {
            margin-bottom: 10px;
        }

        .vertical-thumbnail-slider .slick-slide img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border: 2px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .vertical-thumbnail-slider .slick-slide.slick-current img,
        .vertical-thumbnail-slider .slick-slide:hover img {
            border-color: #667eea;
            transform: scale(1.05);
        }

        /* السلايدر الرئيسي */
        .main-slider {
            flex: 1;
            max-width: calc(100% - 120px);
        }

        .main-slider .slick-slide img {
            width: 100%;
            height: 500px;
            object-fit: contain;
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
        }

        /* أزرار التنقل */
        .slick-prev,
        .slick-next {
            background: rgba(102, 126, 234, 0.8);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            z-index: 1;
        }

        .slick-prev:hover,
        .slick-next:hover {
            background: rgba(102, 126, 234, 1);
        }

        .slick-prev {
            left: 15px;
            right: auto;
        }

        .slick-next {
            right: 15px;
            left: auto;
        }

        .slick-prev:before,
        .slick-next:before {
            font-family: 'icofont';
            color: white;
            font-size: 20px;
        }

        .slick-prev:before {
            content: '\eb2f'; /* أيقونة السهم لليسار */
        }

        .slick-next:before {
            content: '\eb32'; /* أيقونة السهم لليمين */
        }

        /* تفاصيل المنتج */
        .product-info {
            border-right: 3px solid #667eea;
            padding-right: 20px;
        }

        .product-price {
            font-size: 28px;
            font-weight: bold;
            color: #28a745;
        }

        .old-price {
            text-decoration: line-through;
            color: #6c757d;
            font-size: 20px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }

        .quantity-input {
            width: 80px;
            text-align: center;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 8px;
            font-weight: bold;
            direction: ltr;
            unicode-bidi: plaintext;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: #667eea;
            color: white;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background: #5a6fd8;
            transform: scale(1.1);
        }

        .btn-add-to-cart {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        }

        .btn-add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
        }

        .btn-add-to-cart:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* تبويبات التفاصيل */
        .product-tabs {
            margin-top: 30px;
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            font-weight: 500;
            padding: 12px 25px;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #667eea;
        }

        .nav-tabs .nav-link.active {
            color: #667eea;
            border-bottom-color: #667eea;
            background: transparent;
        }

        .tab-content {
            padding: 30px;
            border: 1px solid #dee2e6;
            border-top: none;
            border-radius: 0 0 12px 12px;
            background: white;
        }

        /* رسالة المنتج غير متوفر */
        .product-unavailable {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }

        .product-unavailable h4 {
            color: #856404;
            margin-bottom: 10px;
        }

        /* تحسينات للجوال */
        @media (max-width: 768px) {
            .vertical-slider-container {
                flex-direction: column;
            }

            .page-body {
                padding-bottom: 110px;
            }
            
            .vertical-thumbnails {
                width: 100%;
                order: 2;
            }
            
            .vertical-thumbnail-slider {
                display: flex !important;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
            }
            
            .vertical-thumbnail-slider .slick-slide {
                width: 80px !important;
                margin-bottom: 0;
            }
            
            .vertical-thumbnail-slider .slick-slide img {
                height: 80px;
            }
            
            .main-slider {
                max-width: 100%;
                order: 1;
            }
            
            .main-slider .slick-slide img {
                height: 300px;
            }
        }
    </style>
    @endsection

    <div class="main-body">
        <div class="page-wrapper">
            <!-- Page-header start -->
            <div class="page-header">
                <div class="row align-items-end">
                    <div class="col-lg-8">
                        <div class="page-header-title">
                            <div class="d-inline">
                                <h4 class="mb-1">تفاصيل المادة</h4>
                                <p class="text-muted mb-0">المادة: {{ $product->name }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="page-header-breadcrumb">
                            <ul class="breadcrumb-title">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}">
                                        <i class="feather icon-home"></i>
                                    </a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('product.home') }}">المواد</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    تفاصيل المادة: {{ $product->code }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page-header end -->

            <!-- Page body start -->
            @isset ($product)
            @if ($product->is_show == true)
            <div class="page-body">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Product detail page start -->
                        <div class="card product-detail-page">
                            <div class="card-body">
                                <div class="row">
                                    <!-- قسم الصور -->
                                    <div class="col-lg-5 col-xs-12">
                                        <div class="vertical-slider-container">
                                            <!-- الصور الصغيرة على اليسار -->
                                            <div class="row">
                                            <div class="col-3 vertical-thumbnails">
                                                <div class="vertical-thumbnail-slider" id="vertical-thumbnail">
                                                    @if($product->media->isNotEmpty())
                                                        @foreach ($product->media as $index => $image)
                                                        {{-- <div data-slide-index="{{ $index }}">
                                                            <img src="{{ asset(App\Models\ProductImage::$file_scr_image_thumbnail . $image->filename) }}" 
                                                                 alt="{{ $product->name }}"
                                                                 data-large-src="{{ asset(App\Models\ProductImage::$file_scr_image_large . $image->filename) }}">
                                                        </div> --}}
                                                        @endforeach
                                                    @else
                                                        {{-- <div data-slide-index="0">
                                                            <img src="{{ asset('assets/admin/files/assets/images/OLS2VJ1.png') }}" 
                                                                 alt="{{ $product->name }}"
                                                                 data-large-src="{{ asset('assets/admin/files/assets/images/OLS2VJ1.png') }}">
                                                        </div> --}}
                                                    @endif
                                                </div>
                                            </div>
                                            </div>
                                            
                                            <!-- السلايدر الرئيسي على اليمين -->
                                            <div class="main-slider">
                                                <div id="main-slider">
                                                    @if($product->media->isNotEmpty())
                                                        @foreach ($product->media as $image)
                                                        <div>
                                                            <img src="{{ asset(App\Models\ProductImage::$file_scr_image_large . $image->filename) }}" 
                                                                 alt="{{ $product->name }}">
                                                        </div>
                                                        @endforeach
                                                    @else
                                                        <div>
                                                            <img src="{{ asset('assets/admin/files/assets/images/OLS2VJ1.png') }}" 
                                                                 alt="{{ $product->name }}">
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- تفاصيل المنتج -->
                                    <div class="col-lg-7 col-xs-12 product-info">
                                        <div class="product-details">
                                            <!-- حالة المنتج -->
                                            <div class="product-status mb-3">
                                                <span class="badge badge-pill {{ $product->is_active ? 'badge-success' : 'badge-danger' }} p-2">
                                                    {{ $product->is_active ? '🟢 متاح للبيع' : '🔴 غير متوفر' }}
                                                </span>
                                                <span class="text-muted mr-3">
                                                    <i class="icofont icofont-barcode"></i>
                                                    {{ $product->code }}
                                                </span>
                                            </div>

                                            <!-- اسم المنتج -->
                                            <h3 class="product-title mb-3">{{ $product->name }}</h3>

                                            <!-- معلومات القسم -->
                                            @if($product->section)
                                            <div class="product-section mb-3">
                                                <span class="text-muted">
                                                    <i class="icofont icofont-folder"></i>
                                                    القسم: {{ $product->section->name }}
                                                </span>
                                            </div>
                                            @endif

                                            <!-- تفاصيل المنتج -->
                                            <div class="product-specs mb-4">
                                                @if($product->package_unit)
                                                <p class="mb-1">
                                                    <i class="icofont icofont-package"></i>
                                                    <strong>الوحدة:</strong> {{ $product->package_unit }}
                                                    @if($product->package_quantity)
                                                    (العدد: {{ $product->package_quantity }})
                                                    @endif
                                                </p>
                                                @endif
                                                
                                                @if($product->width)
                                                <p class="mb-1">
                                                    <i class="icofont icofont-ruler-alt-1"></i>
                                                    <strong>العرض:</strong> {{ $product->width }}
                                                </p>
                                                @endif
                                                
                                                @if($product->height)
                                                <p class="mb-1">
                                                    <i class="icofont icofont-ruler"></i>
                                                    <strong>الطول:</strong> {{ $product->height }}
                                                </p>
                                                @endif
                                            </div>

                                            <!-- السعر -->
                                            <div class="product-pricing mb-4">
                                                <div class="h4 text-success mb-2">
                                                    {{ number_format(($product->price_offer_b ?? $product->price_b) * $usdRate) }} ل.س
                                                </div>
                                                @if($product->price_offer_b)
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="old-price text-muted">
                                                        <del>{{ number_format($product->price_b * $usdRate) }} ل.س</del>
                                                    </span>
                                                    <span class="product-price">
                                                        <i class="icofont icofont-cur-dollar"></i>{{ $product->price_offer_b }}
                                                    </span>
                                                    <span class="badge badge-danger">خصم</span>
                                                </div>
                                                @else
                                                <span class="text-muted">
                                                    <i class="icofont icofont-cur-dollar"></i>{{ $product->price_b }}
                                                </span>
                                                @endif
                                            </div>

                                            <!-- الوصف -->
                                            <div class="product-description mb-4">
                                                <h5><i class="icofont icofont-info"></i> الوصف</h5>
                                                <p class="text-muted">{{ $product->description }}</p>
                                            </div>

                                            <!-- إذا كان المنتج متوفر -->
                                            @if ($product->is_active)
                                            <div class="product-actions">
                                                <!-- التحكم بالكمية -->
                                                <div class="quantity-controls">
                                                    <button class="quantity-btn decrement-qty" data-product-id="{{ $product->id }}">
                                                        <i class="icofont icofont-minus"></i>
                                                    </button>
                                                    <input type="number" 
                                                            class="form-control quantity-input" 
                                                            id="quantity-{{ $product->id }}" 
                                                            value="1" 
                                                            min="1" 
                                                            max="{{ ($product->stock_quantity && $product->stock_quantity > 0) ? $product->stock_quantity : 999 }}">
                                                    <button class="quantity-btn increment-qty" data-product-id="{{ $product->id }}">
                                                        <i class="icofont icofont-plus"></i>
                                                    </button>
                                                </div>

                                                <!-- أزرار الإضافة -->
                                                <div class="action-buttons">
                                                    <button type="button" 
                                                            class="btn btn-add-to-cart add-to-cart-btn" 
                                                            data-product-id="{{ $product->id }}">
                                                        <i class="icofont icofont-cart-alt"></i>
                                                        أضافة الى السلة
                                                    </button>
                                                </div>
                                            </div>
                                            @else
                                            <!-- رسالة المنتج غير متوفر -->
                                            <div class="product-unavailable">
                                                <h4><i class="icofont icofont-ban"></i> المنتج غير متوفر</h4>
                                                <p class="text-muted">هذا المنتج غير متوفر حاليًا للبيع. يرجى المحاولة لاحقًا.</p>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Product detail page end -->

                        <!-- تبويبات تفاصيل المنتج -->
                        <div class="card product-tabs mt-4">
                            <div class="card-header">
                                <ul class="nav nav-tabs" id="productTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="description-tab" data-toggle="tab" href="#description" role="tab">
                                            <i class="icofont icofont-file-document"></i> وصف تفصيلي
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="specs-tab" data-toggle="tab" href="#specs" role="tab">
                                            <i class="icofont icofont-gears"></i> المواصفات
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="reviews-tab" data-toggle="tab" href="#reviews" role="tab">
                                            <i class="icofont icofont-star"></i> التقييمات
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="productTabContent">
                                    <div class="tab-pane fade show active" id="description" role="tabpanel">
                                        <h5>وصف تفصيلي للمنتج</h5>
                                        <p>{{ $product->description }}</p>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p>
                                    </div>
                                    
                                    <div class="tab-pane fade" id="specs" role="tabpanel">
                                        <h5>المواصفات الفنية</h5>
                                        <table class="table table-bordered">
                                            <tbody>
                                                @if($product->width)
                                                <tr>
                                                    <td width="30%"><strong>العرض</strong></td>
                                                    <td>{{ $product->width }}</td>
                                                </tr>
                                                @endif
                                                @if($product->height)
                                                <tr>
                                                    <td><strong>الطول</strong></td>
                                                    <td>{{ $product->height }}</td>
                                                </tr>
                                                @endif
                                                @if($product->package_unit)
                                                <tr>
                                                    <td><strong>وحدة التعبئة</strong></td>
                                                    <td>{{ $product->package_unit }}</td>
                                                </tr>
                                                @endif
                                                @if($product->package_quantity)
                                                <tr>
                                                    <td><strong>الكمية في الوحدة</strong></td>
                                                    <td>{{ $product->package_quantity }}</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <td><strong>كود المنتج</strong></td>
                                                    <td>{{ $product->code }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <div class="tab-pane fade" id="reviews" role="tabpanel">
                                        <h5>التقييمات والتعليقات</h5>
                                        <p>لا توجد تقييمات حتى الآن. كن أول من يقيم هذا المنتج!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endisset
            <!-- Page body end -->
        </div>
    </div>

    @section('script')
    <!-- slick js -->
    <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/slick-carousel/js/slick.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // تهيئة السلايدر الرئيسي
            $('#main-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: true,
                fade: true,
                asNavFor: '#vertical-thumbnail',
                rtl: false,
                prevArrow: '<button type="button" class="slick-prev"><i class="icofont icofont-thin-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="icofont icofont-thin-right"></i></button>'
            });

            // تهيئة الصور المصغرة
            $('#vertical-thumbnail').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                asNavFor: '#main-slider',
                dots: false,
                arrows: false,
                vertical: true,
                verticalSwiping: true,
                focusOnSelect: true,
                rtl: false,
                responsive: [
                    {
                        breakpoint: 768,
                        settings: {
                            vertical: false,
                            slidesToShow: 4,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            vertical: false,
                            slidesToShow: 3,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            // تحديث الصورة الرئيسية عند النقر على الصورة المصغرة
            $('.vertical-thumbnail-slider .slick-slide').on('click', function() {
                var slideIndex = $(this).data('slide-index');
                $('#main-slider').slick('slickGoTo', slideIndex);
            });

            // نظام السلة
            // أزرار الزيادة والنقصان
            document.querySelectorAll('.increment-qty').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    const input = document.getElementById(`quantity-${productId}`);

                    if (input) {
                        let value = parseInt(input.value) || 1;
                        const max = parseInt(input.max) || 100;

                        if (value < max) {
                            value++;
                            input.value = value;
                        }
                    }
                });
            });

            document.querySelectorAll('.decrement-qty').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    const input = document.getElementById(`quantity-${productId}`);

                    if (input) {
                        let value = parseInt(input.value) || 1;
                        const min = parseInt(input.min) || 1;

                        if (value > min) {
                            value--;
                            input.value = value;
                        }
                    }
                });
            });

            // أزرار إضافة إلى السلة
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', async function(e) {
                    e.preventDefault();
                    const productId = this.getAttribute('data-product-id');
                    const buttonElement = this;

                    // الحصول على الكمية
                    const input = document.getElementById(`quantity-${productId}`);
                    const quantity = input ? parseInt(input.value) || 1 : 1;

                    // حفظ الحالة الأصلية
                    const originalHTML = buttonElement.innerHTML;
                    const originalText = buttonElement.querySelector('span')?.textContent || 'أضافة الى السلة';

                    // عرض حالة التحميل
                    buttonElement.innerHTML = '<i class="icofont icofont-spinner icofont-spin"></i> جاري الإضافة...';
                    buttonElement.disabled = true;

                    try {
                        // إعداد البيانات
                        const formData = new FormData();
                        formData.append('product_id', productId);
                        formData.append('quantity', quantity);
                        formData.append('_token', '{{ csrf_token() }}');

                        // إرسال الطلب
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
                            // ✅ نجاح
                            buttonElement.innerHTML = '<i class="icofont icofont-check"></i> تمت الإضافة!';
                            
                            // عرض إشعار النجاح
                            showNotification('success', data.message || 'تمت إضافة المنتج إلى السلة');

                            // تحديث عداد السلة
                            updateCartBadge(data.cart_count || 0);

                            // إعادة تعيين الكمية
                            if (input) input.value = 1;

                            // العودة للحالة الأصلية بعد ثانيتين
                            setTimeout(() => {
                                buttonElement.innerHTML = `<i class="icofont icofont-cart-alt"></i> ${originalText}`;
                                buttonElement.disabled = false;
                            }, 2000);

                        } else {
                            // ❌ فشل
                            showNotification('error', data.message || 'حدث خطأ أثناء الإضافة');
                            buttonElement.innerHTML = `<i class="icofont icofont-cart-alt"></i> ${originalText}`;
                            buttonElement.disabled = false;
                        }

                    } catch (error) {
                        console.error('خطأ:', error);
                        showNotification('error', 'خطأ في الاتصال بالخادم');
                        buttonElement.innerHTML = `<i class="icofont icofont-cart-alt"></i> ${originalText}`;
                        buttonElement.disabled = false;
                    }
                });
            });

            // دالة تحديث عداد السلة
            function updateCartBadge(count) {
                const badge = document.getElementById('cart-badge-count');
                if (badge) {
                    badge.textContent = count;
                    badge.style.display = count > 0 ? 'inline-block' : 'none';
                }
                
                // تحديث البادج في السايدبار إذا موجود
                const sidebarBadge = document.getElementById('cart-sidebar-count');
                if (sidebarBadge) {
                    sidebarBadge.textContent = count;
                }
            }

            // دالة عرض الإشعارات
            function showNotification(type, message) {
                const notification = document.createElement('div');
                notification.className = `alert alert-${type} notification-alert`;
                notification.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="icofont icofont-${type === 'success' ? 'check-circled' : 'close-circled'} mr-2"></i>
                        <span>${message}</span>
                        <button type="button" class="close ml-auto" onclick="this.parentElement.parentElement.remove()">
                            <i class="icofont icofont-close"></i>
                        </button>
                    </div>
                `;
                
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 9999;
                    min-width: 300px;
                    max-width: 400px;
                    animation: slideInRight 0.3s ease;
                    border-radius: 10px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                `;
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.style.animation = 'slideOutRight 0.3s ease';
                        setTimeout(() => {
                            if (notification.parentNode) {
                                notification.remove();
                            }
                        }, 300);
                    }
                }, 3000);
            }

            // تحميل عدد السلة عند البدء
            function loadCartCount() {
                fetch('/dashboard/cart/count')
                    .then(response => response.json())
                    .then(data => {
                        if (data.count !== undefined) {
                            updateCartBadge(data.count);
                        }
                    })
                    .catch(error => {
                        console.log('لا يمكن تحميل عدد السلة');
                    });
            }

            // تحميل العدد الأولي
            loadCartCount();

            // إضافة أنماط CSS للرسوم المتحركة
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideInRight {
                    from { 
                        transform: translateX(100%); 
                        opacity: 0; 
                    }
                    to { 
                        transform: translateX(0); 
                        opacity: 1; 
                    }
                }
                
                @keyframes slideOutRight {
                    from { 
                        transform: translateX(0); 
                        opacity: 1; 
                    }
                    to { 
                        transform: translateX(100%); 
                        opacity: 0; 
                    }
                }
                
                .notification-alert {
                    animation: slideInRight 0.3s ease;
                }
            `;
            document.head.appendChild(style);
        });
    </script>

    <!-- التبعيات الأخرى -->
    <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>
    @endsection

    <x-mobile-bottom-nav />
</x-app-layout>
