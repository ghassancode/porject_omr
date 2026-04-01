<x-app-layout>
    @section('style')
    <style>
        .settings-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .settings-card .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px 30px;
            border-bottom: none;
        }
        
        .settings-card .card-header h5 {
            margin: 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .settings-card .card-header h5 i {
            font-size: 24px;
        }
        
        .settings-card .card-body {
            padding: 30px;
        }
        
        .section-title {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f3f4;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            font-size: 20px;
        }
        
        .preview-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            border: 1px solid #dee2e6;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        
        .form-group label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            display: block;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .form-check {
            margin-bottom: 15px;
        }
        
        .form-check-input {
            width: 20px;
            height: 20px;
            margin-left: 10px;
        }
        
        .form-check-label {
            font-weight: 500;
            color: #495057;
            cursor: pointer;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            padding: 12px 35px;
            font-weight: 600;
            font-size: 16px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
        }
        
        /* RTL تحسينات */
        .row {
            margin-right: -15px;
            margin-left: -15px;
        }
        
        .col-md-3, .col-md-4, .col-md-6, .col-12 {
            padding-right: 15px;
            padding-left: 15px;
        }
        
        .text-right {
            text-align: right !important;
        }
        
        .ml-auto {
            margin-right: auto !important;
            margin-left: 0 !important;
        }
        
        .float-right {
            float: left !important;
        }
        
        /* Media queries للجوال */
        @media (max-width: 768px) {
            .settings-card .card-body {
                padding: 20px 15px;
            }
            
            .section-title {
                font-size: 18px;
            }
            
            .btn-save {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    @endsection

    <div class="main-body" dir="rtl">
        <div class="page-wrapper">
            <!-- Page-header start -->
            <div class="page-header">
                <div class="row align-items-end">
                    <div class="col-lg-8">
                        <div class="page-header-title">
                            <div class="d-inline">
                                <h4 class="mb-1">إعدادات الموقع</h4>
                                <p class="text-muted mb-0">إدارة إعدادات النظام العام والتحكم في خصائص الموقع</p>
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
                                    <a href="{{ route('dashboard') }}">لوحة التحكم</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="#!">الإعدادات</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page-header end -->

            <div class="page-body">
                <!-- رسائل التنبيه -->
                @if(session('success'))
                <div class="alert alert-success background-success" style="border-radius: 10px;">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="icofont icofont-close-line-circled text-white"></i>
                    </button>
                    <i class="icofont icofont-check-circled"></i>
                    <strong>تم!</strong> {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger" style="border-radius: 10px;">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li><i class="icofont icofont-warning"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- بطاقة الإعدادات الرئيسية -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card settings-card">
                            <div class="card-header">
                                <h5>
                                    <i class="icofont icofont-settings-alt"></i>
                                    الإعدادات العامة
                                </h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.settings.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <!-- قسم المعلومات الأساسية -->
                                    <div class="section-title">
                                        <i class="icofont icofont-info"></i>
                                        <span>المعلومات الأساسية</span>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>اسم الموقع</label>
                                                <input type="text" name="site_name" class="form-control" 
                                                       value="{{ old('site_name', $settings->site_name) }}" 
                                                       placeholder="أدخل اسم الموقع" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>شعار الموقع (رابط URL)</label>
                                                <input type="text" name="site_logo" class="form-control" 
                                                       value="{{ old('site_logo', $settings->site_logo) }}"
                                                       placeholder="https://example.com/logo.png">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- قسم العملات والأسعار -->
                                    <div class="section-title">
                                        <i class="icofont icofont-cur-dollar"></i>
                                        <span>إعدادات العملة والأسعار</span>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>سعر صرف الدولار (ليرة سورية)</label>
                                                <div class="input-group">
                                                    <input type="number" step="0.01" name="usd_rate" 
                                                           class="form-control" 
                                                           value="{{ old('usd_rate', $settings->usd_rate) }}" 
                                                           required>
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">ل.س</span>
                                                    </div>
                                                </div>
                                                <small class="text-muted">السعر الحالي: {{ number_format($settings->usd_rate) }} ليرة للدولار</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- قسم شريط الأخبار -->
                                    <div class="section-title">
                                        <i class="icofont icofont-newspaper"></i>
                                        <span>شريط الأخبار</span>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>محتوى شريط الأخبار</label>
                                                <textarea name="news_ticker_content" class="form-control" rows="3" 
                                                          placeholder="أدخل محتوى شريط الأخبار هنا...">{{ old('news_ticker_content', $settings->news_ticker_content) }}</textarea>
                                                <small class="text-muted">سيظهر هذا المحتوى في شريط الأخبار أعلى الصفحة</small>
                                            </div>
                                        </div>
                                    </div>
<div class="row">
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <label>إعدادات العرض</label>
                                                <div class="d-flex flex-column gap-3 mt-2">
                                                    <div class="form-check">
                                                        <input type="checkbox" name="news_ticker_active" value="1" 
                                                               class="form-check-input" id="news_ticker_active" 
                                                               {{ $settings->news_ticker_active ? 'checked' : '' }}>
                                                        <label class="form-check-label px-4 px-4" for="news_ticker_active">
                                                            تفعيل شريط الأخبار
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>

                                    <!-- قسم عرض الأسعار -->
                                    <div class="section-title">
                                        <i class="icofont icofont-price"></i>
                                        <span>إعدادات عرض الأسعار</span>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-0 bg-light">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input type="checkbox" name="show_prices_in_usd" value="1" 
                                                               class="form-check-input" id="show_prices_in_usd" 
                                                               {{ $settings->show_prices_in_usd ? 'checked' : '' }}>
                                                        <label class="form-check-label px-4" for="show_prices_in_usd">
                                                            <i class="icofont icofont-cur-dollar text-success"></i>
                                                            عرض الأسعار بالدولار الأمريكي
                                                        </label>
                                                    </div>

                                                    <div class="form-check mt-3">
                                                        <input type="checkbox" name="show_prices_in_syp" value="1" 
                                                               class="form-check-input" id="show_prices_in_syp" 
                                                               {{ $settings->show_prices_in_syp ? 'checked' : '' }}>
                                                        <label class="form-check-label px-4" for="show_prices_in_syp">
                                                            <i class="icofont icofont-cur-sy text-primary"></i>
                                                            عرض الأسعار بالليرة السورية
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- قسم معلومات التواصل -->
                                    <div class="section-title">
                                        <i class="icofont icofont-phone"></i>
                                        <span>معلومات التواصل</span>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>البريد الإلكتروني</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="icofont icofont-envelope"></i></span>
                                                    </div>
                                                    <input type="email" name="contact_email" class="form-control" 
                                                           value="{{ old('contact_email', $settings->contact_email) }}"
                                                           placeholder="email@example.com">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>رقم الهاتف</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="icofont icofont-phone"></i></span>
                                                    </div>
                                                    <input type="text" name="contact_phone" class="form-control" 
                                                           value="{{ old('contact_phone', $settings->contact_phone) }}"
                                                           placeholder="+963 XXX XXX XXX">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>العنوان</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="icofont icofont-location-pin"></i></span>
                                                    </div>
                                                    <input type="text" name="contact_address" class="form-control" 
                                                           value="{{ old('contact_address', $settings->contact_address) }}"
                                                           placeholder="أدخل العنوان الكامل">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- قسم وسائل التواصل الاجتماعي -->
                                    <div class="section-title">
                                        <i class="icofont icofont-share-alt"></i>
                                        <span>وسائل التواصل الاجتماعي</span>
                                    </div>
                                    
                                    @php
                                        $socialLinks = $settings->social_links ?? [];
                                    @endphp
                                    
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>
                                                    <i class="icofont icofont-facebook text-primary"></i>
                                                    فيسبوك
                                                </label>
                                                <input type="url" name="social_facebook" class="form-control" 
                                                       value="{{ old('social_facebook', $socialLinks['facebook'] ?? '') }}"
                                                       placeholder="https://facebook.com/username">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>
                                                    <i class="icofont icofont-twitter text-info"></i>
                                                    تويتر
                                                </label>
                                                <input type="url" name="social_twitter" class="form-control" 
                                                       value="{{ old('social_twitter', $socialLinks['twitter'] ?? '') }}"
                                                       placeholder="https://twitter.com/username">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>
                                                    <i class="icofont icofont-instagram text-danger"></i>
                                                    إنستجرام
                                                </label>
                                                <input type="url" name="social_instagram" class="form-control" 
                                                       value="{{ old('social_instagram', $socialLinks['instagram'] ?? '') }}"
                                                       placeholder="https://instagram.com/username">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>
                                                    <i class="icofont icofont-whatsapp text-success"></i>
                                                    واتساب
                                                </label>
                                                <input type="text" name="social_whatsapp" class="form-control" 
                                                       value="{{ old('social_whatsapp', $socialLinks['whatsapp'] ?? '') }}"
                                                       placeholder="+963XXXXXXXXX">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- معاينة الأسعار -->
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <div id="price-preview" class="preview-box"></div>
                                        </div>
                                    </div>

                                    <!-- زر الحفظ -->
                                    <div class="row mt-5">
                                        <div class="col-12 text-center">
                                            <button type="submit" class="btn btn-save">
                                                <i class="icofont icofont-save"></i>
                                                حفظ جميع التغييرات
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const usdRateInput = document.querySelector('input[name="usd_rate"]');
            const profitInput = document.querySelector('input[name="profit_percentage"]');
            
            function updatePreview() {
                const usdRate = parseFloat(usdRateInput.value) || {{ $settings->usd_rate }};
                const profit = parseFloat(profitInput.value) || {{ $settings->profit_percentage }};
                
                const basePrice = 10; // سعر أساسي للمعاينة
                const priceWithProfit = basePrice + (basePrice * profit / 100);
                const priceInSyp = priceWithProfit * usdRate;
                
                document.getElementById('price-preview').innerHTML = `
                    <h6><i class="icofont icofont-chart-histogram-alt"></i> معاينة الأسعار:</h6>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="alert alert-light border">
                                <h6 class="text-success">
                                    <i class="icofont icofont-cur-dollar"></i>
                                    الأسعار بالدولار
                                </h6>
                                <p class="mb-1">السعر الأساسي: <strong>${basePrice}$</strong></p>
                                <p class="mb-1">نسبة الربح: <strong>${profit}%</strong></p>
                                <p class="mb-0">السعر النهائي: <strong class="text-success h5">${priceWithProfit.toFixed(2)}$</strong></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-light border">
                                <h6 class="text-primary">
                                    <i class="icofont icofont-cur-sy"></i>
                                    الأسعار بالليرة
                                </h6>
                                <p class="mb-1">سعر الدولار: <strong>${usdRate.toLocaleString()} ل.س</strong></p>
                                <p class="mb-1">السعر بالدولار: <strong>${priceWithProfit.toFixed(2)}$</strong></p>
                                <p class="mb-0">السعر بالليرة: <strong class="text-primary h5">${priceInSyp.toLocaleString()} ل.س</strong></p>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            usdRateInput.addEventListener('input', updatePreview);
            profitInput.addEventListener('input', updatePreview);
            
            // تحديث المعاينة عند التحميل
            updatePreview();
        });
    </script>

     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>

    @endsection
</x-app-layout>