@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/bower_components/seiyria-bootstrap-slider/css/bootstrap-slider.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style_home.css') }}">

<style>
.products-search-bar {
     position: relative;
     margin-bottom: 1rem;
}

.products-search-bar .search-input {
     padding-left: 52px;
     padding-right: 92px;
     min-height: 52px;
}

.products-search-bar .search-icon {
     left: 18px;
     top: 50%;
     transform: translateY(-50%);
}

.products-search-bar .search-btn {
     right: 6px;
     top: 50%;
     transform: translateY(-50%);
     min-width: 56px;
     height: 40px;
     display: inline-flex;
     align-items: center;
     justify-content: center;
     padding: 0 16px;
}

.products-search-bar .search-btn:hover {
     transform: translateY(-50%) scale(1.03);
}

.cart-controls {
     margin-top: 10px;
}

.product-action-row {
     display: flex;
     align-items: center;
     gap: 6px;
     width: 100%;
}

.product-qty-group {
     display: flex;
     align-items: center;
     flex: 1 1 auto;
     min-width: 0;
     background: #f8fafc;
     border: 1px solid #e2e8f0;
     border-radius: 999px;
     padding: 2px 4px;
}

.product-qty-group .quantity-input {
     width: 100%;
     min-width: 0;
     font-size: 0.8rem;
     padding: 0.2rem;
     height: 28px;
     direction: ltr;
     unicode-bidi: plaintext;
}

.product-icon-btn {
     width: 34px;
     min-width: 34px;
     height: 34px;
     padding: 0;
     border-radius: 10px;
     display: inline-flex;
     align-items: center;
     justify-content: center;
}

.favorite-toggle-btn {
     border-width: 1px;
     border-color: #fda4af;
     background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
     color: #e11d48;
     box-shadow: 0 6px 14px rgba(225, 29, 72, 0.12);
     transition: all 0.22s ease;
}

.favorite-toggle-btn:hover {
     transform: translateY(-1px);
     border-color: #fb7185;
     background: linear-gradient(135deg, #ffe4e6 0%, #fecdd3 100%);
     color: #be123c;
     box-shadow: 0 10px 18px rgba(225, 29, 72, 0.18);
}

.favorite-toggle-btn.btn-danger {
     border-color: #e11d48;
     background: linear-gradient(135deg, #fb7185 0%, #e11d48 100%);
     color: #fff;
     box-shadow: 0 10px 20px rgba(225, 29, 72, 0.24);
}

.favorite-toggle-btn.btn-danger:hover {
     color: #fff;
     background: linear-gradient(135deg, #f43f5e 0%, #be123c 100%);
}

.favorite-toggle-btn i {
     font-size: 15px !important;
     line-height: 1;
     display: inline-flex;
     align-items: center;
     justify-content: center;
     width: 100%;
     height: 100%;
     margin: 0;
}

.price-slider-shell {
     position: relative;
     padding: 16px 0 6px;
}

.price-slider-track {
     position: absolute;
     top: 28px;
     left: 0;
     right: 0;
     height: 8px;
     border-radius: 999px;
     background: #e2e8f0;
}

.price-slider-progress {
     position: absolute;
     top: 0;
     height: 100%;
     border-radius: 999px;
     background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.price-range-input {
     position: absolute;
     left: 0;
     top: 14px;
     width: 100%;
     height: 28px;
     margin: 0;
     background: transparent;
     pointer-events: none;
     -webkit-appearance: none;
     appearance: none;
}

.price-range-input::-webkit-slider-runnable-track {
     height: 8px;
     background: transparent;
}

.price-range-input::-moz-range-track {
     height: 8px;
     background: transparent;
}

.price-range-input::-webkit-slider-thumb {
     -webkit-appearance: none;
     appearance: none;
     width: 22px;
     height: 22px;
     border-radius: 50%;
     background: #fff;
     border: 3px solid #667eea;
     box-shadow: 0 4px 12px rgba(102, 126, 234, 0.24);
     pointer-events: auto;
     cursor: pointer;
     margin-top: -7px;
}

.price-range-input::-moz-range-thumb {
     width: 22px;
     height: 22px;
     border-radius: 50%;
     background: #fff;
     border: 3px solid #667eea;
     box-shadow: 0 4px 12px rgba(102, 126, 234, 0.24);
     pointer-events: auto;
     cursor: pointer;
}

.dual-range-wrap {
     position: relative;
     padding: 14px 0 4px;
}

.dual-range-track {
     position: absolute;
     top: 26px;
     left: 0;
     right: 0;
     height: 8px;
     border-radius: 999px;
     background: #e2e8f0;
}

.dual-range-progress {
     position: absolute;
     height: 100%;
     border-radius: 999px;
     background: linear-gradient(135deg, #667eea, #764ba2);
}

.dual-range-wrap input[type="range"] {
     position: absolute;
     left: 0;
     top: 12px;
     width: 100%;
     height: 28px;
     margin: 0;
     background: transparent;
     pointer-events: none;
     -webkit-appearance: none;
     appearance: none;
}

.dual-range-wrap input[type="range"]::-webkit-slider-thumb {
     -webkit-appearance: none;
     appearance: none;
     width: 22px;
     height: 22px;
     border-radius: 50%;
     background: #fff;
     border: 3px solid #667eea;
     box-shadow: 0 4px 12px rgba(102, 126, 234, 0.24);
     pointer-events: auto;
     cursor: pointer;
}

.dual-range-wrap input[type="range"]::-moz-range-thumb {
     width: 22px;
     height: 22px;
     border-radius: 50%;
     background: #fff;
     border: 3px solid #667eea;
     box-shadow: 0 4px 12px rgba(102, 126, 234, 0.24);
     pointer-events: auto;
     cursor: pointer;
}

.dual-range-wrap input[type="range"]::-webkit-slider-runnable-track,
.dual-range-wrap input[type="range"]::-moz-range-track {
     background: transparent;
}

@media (max-width: 576px) {
     .product-action-row {
          gap: 4px;
     }

     .product-icon-btn {
          width: 30px;
          min-width: 30px;
          height: 30px;
     }

     .product-qty-group .quantity-input {
          font-size: 0.74rem;
     }

     .page-header {
          display: none;
     }
}
</style>

@php
use Illuminate\Support\Facades\Auth;
$usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;
@endphp
@endsection

<x-app-layout>

     <div class="main-body p-0 m-0">
          <div class="page-wrapper p-0 m-0">
               <!-- Main-body start -->
               <div class="main-body p-0 m-0">
                    <div class="page-wrapper p-0 m-0">
                         <!-- Page-header start -->
                         <div class="page-header">
                              <div class="row align-items-end">
                                   <div class="col-lg-8">
                                        <div class="page-header-title">
                                             <div class="d-inline">
                                                  <h4 class="mb-0">تصفح المنتجات</h4>
                                                  <p class="text-muted mb-0">اختر من مجموعة واسعة من المنتجات المتاحة</p>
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
                                                       <a href="#!">المنتجات</a>
                                                  </li>
                                             </ul>
                                        </div>
                                   </div>
                              </div>
                         </div>
                         <!-- Page-header end -->

                         <div id="products-filter-wrapper">
                         <form method="GET" action="{{ route('product.home') }}" class="search-container products-search-bar mb-3" id="search-form">
                              @foreach(request()->except(['search', 'page']) as $key => $value)
                                   @if(is_array($value))
                                        @foreach($value as $item)
                                             <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                        @endforeach
                                   @else
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                   @endif
                              @endforeach
                              <i class="icofont icofont-search search-icon"></i>
                              <input type="text" name="search" class="form-control search-input" placeholder="ابحث عن منتج بالاسم، الكود، أو الوصف..." value="{{ request('search') }}">
                              <button class="btn search-btn" type="submit">
                                   <i class="icofont icofont-search"></i>
                              </button>
                         </form>

                         <!-- ===== فلترة محسنة ===== -->
                          <div class="filter-card">
                              <!-- رأس الفلترة - Click to toggle -->
                              <div class="filter-header" onclick="toggleFilter()">
                                   <div class="filter-title">
                                        <i class="icofont icofont-filter toggle-icon"></i>
                                        <span>تصفية المنتجات</span>
                                   </div>
                                   <span class="badge bg-light text-primary">{{ $products->total() }} منتج</span>
                                   <i class="icofont icofont-rounded-down toggle-arrow" style="font-size: 1.4rem;"></i>
                              </div>

                              <!-- جسم الفلترة - Initially collapsed -->
                              <div class="filter-body-wrapper" id="filter-body" style="display: none; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);">
                                   <form method="GET" action="{{ route('product.home') }}" class="filter-body" id="filter-form">
                                        @if(request('search'))
                                             <input type="hidden" name="search" value="{{ request('search') }}">
                                        @endif

                                        <!-- قسم الأقسام -->
                                        <!-- قسم الأقسام -->
                                        <div class="filter-section">
                                             <div class="section-title">
                                                  <i class="icofont icofont-layers"></i>
                                                  <span>التصنيف حسب الأقسام</span>
                                             </div>
                                             <div class="sections-container">
                                                  <!-- قسم "الكل" -->
                                                  <a href="{{ route('product.home', array_merge(request()->except('section_id', 'page'), ['section_id' => 'all'])) }}" class="section-btn {{ !request('section_id') || request('section_id') == 'all' ? 'active' : '' }}">
                                                       <i class="icofont icofont-layers"></i>
                                                       <span>الكل</span>
                                                       <span class="count-badge">{{ $total_products ?? 0 }}</span>
                                                  </a>

                                                  <!-- عرض جميع الأقسام -->
                                                  @foreach($sections as $section)
                                                   <a href="{{ route('product.home', array_merge(request()->except('section_id', 'page'), ['section_id' => $section->id])) }}" class="section-btn {{ request('section_id') == $section->id ? 'active' : '' }}">
                                                        <i class="icofont icofont-folder"></i>
                                                        <span>{{ $section->name }}</span>
                                                        <span class="count-badge">{{ $section->products_count ?? 0 }}</span>
                                                   </a>
                                                  @endforeach
                                             </div>
                                        </div>

                                        <!-- فلترة السعر -->
                                        <div class="price-filter-section">
                                             <div class="section-title">
                                                  <i class="icofont icofont-cur-dollar"></i>
                                                  <span>فلترة حسب السعر</span>
                                             </div>

                                             <!-- عرض القيم الحالية -->
                                             <div class="price-display">
                                                  <div class="price-box">
                                                       <span class="price-label">الحد الأدنى</span>
                                                       <span id="min-value" class="price-value min">$ {{ $minPrice }}</span>
                                                  </div>
                                                  <span class="price-separator">إلى</span>
                                                  <div class="price-box">
                                                       <span class="price-label">الحد الأقصى</span>
                                                       <span id="max-value" class="price-value max">$ {{ $maxPrice }}</span>
                                                  </div>
                                             </div>

                                             <div class="dual-range-wrap" id="price-slider">
                                                  <div class="dual-range-track">
                                                       <div class="dual-range-progress" id="price-range-progress"></div>
                                                  </div>
                                                  <input type="range" id="min-range" min="{{ $priceStats['min_price_usd'] }}" max="{{ $priceStats['max_price_usd'] }}" step="0.5" value="{{ $minPrice }}">
                                                  <input type="range" id="max-range" min="{{ $priceStats['min_price_usd'] }}" max="{{ $priceStats['max_price_usd'] }}" step="0.5" value="{{ $maxPrice }}">
                                             </div>

                                             <!-- حقول مخفية لإرسال القيم -->
                                             <input type="hidden" name="min_price" id="min-price-input" value="{{ $minPrice }}">
                                             <input type="hidden" name="max_price" id="max-price-input" value="{{ $maxPrice }}">
                                        </div>

                                        <!-- أزرار التصفية -->
                                        <div class="filter-actions">
                                             <button type="submit" class="btn filter-btn btn-apply">
                                                  <i class="icofont icofont-filter"></i>
                                                  <span>تطبيق التصفية</span>
                                             </button>
                                             <a href="{{ route('product.home') }}" class="btn filter-btn btn-reset">
                                                  <i class="icofont icofont-refresh"></i>
                                                  <span>إعادة تعيين</span>
                                             </a>
                                        </div>
                                   </form>
                              </div>
                         </div>

                         <!-- عرض نتائج التصفية -->
                         @if(request()->anyFilled(['search', 'section_id', 'min_price', 'max_price']))
                         <div class="filter-results">
                              <div class="results-info">
                                   <i class="icofont icofont-info-circle"></i>
                                   <strong>نتائج التصفية:</strong>
                                   @if(request('search'))
                                   <span class="filter-tag">
                                        <i class="icofont icofont-search"></i>
                                        بحث: {{ request('search') }}
                                   </span>
                                   @endif
                                   @if(request('section_id') && request('section_id') != 'all')
                                   <span class="filter-tag">
                                        <i class="icofont icofont-folder"></i>
                                        قسم: {{ $sections->where('id', request('section_id'))->first()->name ?? '' }}
                                   </span>
                                   @endif
                                   @if(request('min_price') || request('max_price'))
                                   <span class="filter-tag">
                                        <i class="icofont icofont-cur-dollar"></i>
                                        السعر: ${{ request('min_price', 1) }} - ${{ request('max_price', $max_product) }}
                                   </span>
                                   @endif
                              </div>
                              <span class="total-products">{{ $products->total() }} منتج</span>
                         </div>
                         @endif
                         </div>
                          <!-- Page body start -->
                          <div id="products-results-wrapper">
                          <div class="page-body ">
                              <!-- Product list start -->
                              <div class="row ">
                                   @foreach($products as $product)
                                   @if ($product->is_show == 1)
                                   <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-6 mb-0  px-2 {{ $product->is_active != 1 ? 'product-disabled' : '' }}">
                                        <div class="card prod-view shadow-sm h-70 mb-2 p-0 position-relative">

                                             <!-- طبقة الشفافية للمنتج غير النشط -->
                                             @if($product->is_active != 1)
                                             <div class="disabled-overlay">
                                                  <div class="disabled-badge">

                                                  </div>
                                             </div>
                                             @endif

                                             <div class="prod-item text-center">
                                                  <div class="prod-img card-img-top position-relative" style="height: 260px; overflow: hidden;">
                                                       <a href="{{ route('products.show', $product->id) }}" class="hvr-shrink d-block h-100">
                                                            @if($product->media->isNotEmpty())
                                                            <img src="{{ asset(App\Models\ProductImage::$file_scr_image_medium . $product->media->first()->filename) }}" style="object-fit: cover; width: 100%; height: 100%;" class="img-fluid o-hidden" alt="{{ $product->name }}">
                                                            @else
                                                            <img src="{{ asset('assets/admin/files/assets/images/OLS2VJ1.png') }}" style="object-fit: cover; width: 100%; height: 100%;" class="img-fluid o-hidden" alt="{{ $product->name }}">
                                                            @endif
                                                       </a>
                                                       @if($product->is_active)
                                                       <div class="p-new"><a href=""> متوفر </a></div>
                                                       @else
                                                       <div class="p-new"><a href="" class="bg-danger"> غير متوفر </a></div>

                                                       @endif
                                                  </div>

                                                  <div class="prod-info p-1">
                                                       <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
                                                            <h6 class="mb-1 text-truncate" style="font-size: 0.9rem;">{{ Str::limit($product->name, 25, '...') }}</h6>
                                                       </a>

                                                       <a href="{{ route('products.show', $product->id) }}">
                                                            <p class="text-muted small mb-2 text-truncate" style="font-size: 0.8rem; line-height: 1.3;">
                                                                 {{ Str::limit($product->description.$product->description.$product->description.$product->description, 200, '...') }}
                                                            </p>
                                                       </a>

                                                       <div class="row align-items-center g-1 mb-2">
                                                            <!-- السعر بالليرة -->
                                                             <div class="col-6 text-end pe-1">
                                                                  <div class="h6 text-success mb-0" style="font-size: 0.95rem;">
                                                                       {{ number_format($product->price_b * $usdRate) }} <small style="font-size: 0.8rem;">ل.س</small>
                                                                  </div>
                                                                  @if($product->price_offer_b)
                                                                  <small class="text-muted" style="font-size: 0.7rem;">
                                                                       <del>{{ number_format($product->price_offer_b * $usdRate) }} ل.س</del>
                                                                  </small>
                                                                  @endif
                                                             </div>

                                                             <!-- السعر بالجملة -->
                                                             <div class="col-6 text-start ps-1">
                                                                  <div class="h6 text-primary mb-0" style="font-size: 0.9rem;">
                                                                       <i class="icofont icofont-cur-dollar" style="font-size: 0.8rem;"></i> {{ number_format($product->price_b, 2) }}
                                                                  </div>
                                                                  @if($product->price_offer_b)
                                                                  <small class="text-muted" style="font-size: 0.7rem;">
                                                                       <del><i class="icofont icofont-cur-dollar" style="font-size: 0.7rem;"></i> {{ number_format($product->price_offer_b, 2) }}</del>
                                                                  </small>
                                                                  @endif
                                                             </div>
                                                       </div>

                                                       <!-- أزرار التحكم بالكمية وإضافة السلة -->
                                                        <div class="cart-controls mt-2">
                                                             <div class="product-action-row">
                                                                  <!-- أزرار الكمية -->
                                                                  <div class="product-qty-group">
                                                                       <button type="button" class="btn btn-link text-dark p-0 border-0 decrement-qty" data-delta="-1" data-product-id="{{ $product->id }}" style="width: 28px; height: 28px; line-height: 28px; min-width: 28px;" {{ $product->is_active != 1 ? 'disabled' : '' }}>
                                                                            <i class="icofont icofont-minus" style="font-size: 11px;"></i>
                                                                       </button>
 
                                                                       <input type="number" class="form-control border-0 bg-transparent text-center shadow-none quantity-input" id="quantity-{{ $product->id }}" value="1" min="1" max="{{ ($product->stock_quantity && $product->stock_quantity > 0) ? $product->stock_quantity : 999 }}" readonly {{ $product->is_active != 1 ? 'disabled' : '' }}>
 
                                                                       <button type="button" class="btn btn-link text-dark p-0 border-0 increment-qty" data-delta="1" data-product-id="{{ $product->id }}" style="width: 28px; height: 28px; line-height: 28px; min-width: 28px;" {{ $product->is_active != 1 ? 'disabled' : '' }}>
                                                                            <i class="icofont icofont-plus" style="font-size: 11px;"></i>
                                                                       </button>
                                                                  </div>
                                                                  <!-- زر الإضافة الصغير -->
                                                                  @if($product->is_active != 1)
                                                                  <button type="button" class="btn btn-secondary btn-sm add-to-cart-btn product-icon-btn" style="cursor: not-allowed;" disabled title="المنتج غير متوفر للبيع">
                                                                       <i class="icofont icofont-ban" style="font-size: 14px;"></i>
                                                                  </button>
                                                                  @else
<button type="button" class="btn btn-success btn-sm add-to-cart-btn product-icon-btn" data-product-id="{{ $product->id }}">
                                                                        <i class="icofont icofont-cart-alt" style="font-size: 14px;"></i>
                                                                   </button>
 
                                                                   {{-- زر المفضلة --}}
                                                                   @auth
                                                                  @php
                                                                  $isFavorited = $product->favoriteUsers()->where('user_id', Auth::id())->exists();
                                                                  @endphp
                                                                  <button type="button" class="btn {{ $isFavorited ? 'btn-danger' : 'btn-outline-danger' }} btn-sm add-to-favorites-btn product-icon-btn favorite-toggle-btn" data-product-id="{{ $product->id }}" title="{{ $isFavorited ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}">
                                                                       <i class="icofont {{ $isFavorited ? 'icofont-heart' : 'icofont-heart-alt' }}" style="font-size: 14px;"></i>
                                                                  </button>
                                                                  @else
                                                                  <button type="button" class="btn btn-light btn-sm product-icon-btn favorite-toggle-btn" title="تسجيل الدخول للحفظ" onclick="alert('يرجى تسجيل الدخول لإضافة المفضلات')">
                                                                       <i class="icofont icofont-heart-alt text-muted" style="font-size: 14px;"></i>
                                                                  </button>
                                                                  @endauth
                                                                  @endif
                                                            </div>

                                                       </div>
                                                  </div>
                                             </div>
                                        </div>

                                   </div>
                                   @endif
                                   @endforeach
                              </div>
                              <div class=" card prod-view align-items-center">
                                   <div class="row align-items-center">
                                        <div class="row align-items-center">

                                             {!! $products->appends(request()->input())->links('vendor.pagination.bootstrap-4') !!}
                                        </div>
                                   </div>
                              </div>
                              <!-- Product list end -->
                         </div>
                          <!-- Page body end -->
                          </div>
                     </div>
                </div>
<!-- Main-body end -->

<x-mobile-bottom-nav />

<div id="styleSelector"></div>
          </div>
     </div>

     @section('script')
     <script>
          function changeProductQuantity(productId, delta) {
               const input = document.getElementById(`quantity-${productId}`);
               if (!input || input.disabled) return;

               const currentValue = Number.parseInt(input.value, 10) || 1;
               const min = Number.parseInt(input.min, 10) || 1;
               const max = Number.parseInt(input.max, 10) || 100;
               const nextValue = Math.min(max, Math.max(min, currentValue + delta));

               input.value = nextValue;
          }

          // ===== Filter Accordion Functionality =====
          function toggleFilter() {
               const body = document.getElementById('filter-body');
               const icon = document.querySelector('.toggle-icon');
               const arrow = document.querySelector('.toggle-arrow');

                if (body.style.display === 'none' || body.style.display === '') {
                    // Open
                    body.style.display = 'block';
                    setTimeout(() => {
                         body.style.maxHeight = body.scrollHeight + 'px';
                    }, 10);
                    icon.className = 'icofont icofont-close toggle-icon';
                    arrow.className = 'icofont icofont-rounded-up toggle-arrow';
                    localStorage.setItem('productsFilterOpen', 'true');
               } else {
                    // Close
                    body.style.maxHeight = body.scrollHeight + 'px';
                    setTimeout(() => {
                         body.style.maxHeight = '0';
                         setTimeout(() => body.style.display = 'none', 400);
                    }, 10);
                    icon.className = 'icofont icofont-filter toggle-icon';
                    arrow.className = 'icofont icofont-rounded-down toggle-arrow';
                    localStorage.setItem('productsFilterOpen', 'false');
               }
          }

          // Load saved state on page load
          document.addEventListener('DOMContentLoaded', function() {
               const isOpen = localStorage.getItem('productsFilterOpen') === 'true';

               function getFilterElements() {
                    return {
                         filterForm: document.getElementById('filter-form'),
                         minRange: document.getElementById('min-range'),
                         maxRange: document.getElementById('max-range'),
                         rangeProgress: document.getElementById('price-range-progress'),
                         minPriceInput: document.getElementById('min-price-input'),
                         maxPriceInput: document.getElementById('max-price-input'),
                         minValueLabel: document.getElementById('min-value'),
                         maxValueLabel: document.getElementById('max-value')
                    };
                }

                function syncPriceLabels(values) {
                    const { minRange, maxRange, rangeProgress, minPriceInput, maxPriceInput, minValueLabel, maxValueLabel } = getFilterElements();
                    if (!Array.isArray(values)) return;
                    const formatValue = function(value) {
                         const number = Number(value) || 0;
                         return Number.isInteger(number) ? number.toString() : number.toFixed(1).replace(/\.0$/, '');
                    };
                    if (minValueLabel) minValueLabel.textContent = '$ ' + formatValue(values[0]);
                    if (maxValueLabel) maxValueLabel.textContent = '$ ' + formatValue(values[1]);
                    if (minPriceInput) minPriceInput.value = values[0];
                    if (maxPriceInput) maxPriceInput.value = values[1];

                    if (minRange && maxRange && rangeProgress) {
                         const min = Number(minRange.min);
                         const max = Number(maxRange.max);
                         const left = ((values[0] - min) / (max - min)) * 100;
                         const right = ((values[1] - min) / (max - min)) * 100;

                         rangeProgress.style.left = left + '%';
                         rangeProgress.style.width = (right - left) + '%';
                    }
                 }

                function initPriceSlider() {
                    const { minRange, maxRange, minPriceInput, maxPriceInput } = getFilterElements();
                    if (!minRange || !maxRange) return;

                    const minLimit = Number(minRange.min);
                    const maxLimit = Number(maxRange.max);
                    const step = Number(minRange.step || 0.5);

                    const initialMin = Number.parseFloat(minPriceInput?.value || minLimit);
                    const initialMax = Number.parseFloat(maxPriceInput?.value || maxLimit);

                    minRange.value = initialMin;
                    maxRange.value = initialMax;
                    syncPriceLabels([initialMin, initialMax]);

                    const updateRanges = function(source) {
                         let currentMin = Number.parseFloat(minRange.value);
                         let currentMax = Number.parseFloat(maxRange.value);

                         if (currentMin > currentMax - step) {
                              if (source === 'min') {
                                   currentMin = currentMax - step;
                                   minRange.value = currentMin;
                              } else {
                                   currentMax = currentMin + step;
                                   maxRange.value = currentMax;
                              }
                         }

                         currentMin = Math.max(minLimit, Number.parseFloat(minRange.value));
                         currentMax = Math.min(maxLimit, Number.parseFloat(maxRange.value));

                         syncPriceLabels([currentMin, currentMax]);
                    };

                    minRange.oninput = function() {
                         updateRanges('min');
                    };

                    maxRange.oninput = function() {
                         updateRanges('max');
                    };
                }

               function applyFilterAccordionState() {
                    const body = document.getElementById('filter-body');
                    const icon = document.querySelector('.toggle-icon');
                    const arrow = document.querySelector('.toggle-arrow');

                    if (!body || !icon || !arrow) return;

                    if (localStorage.getItem('productsFilterOpen') === 'true') {
                         body.style.display = 'block';
                         body.style.maxHeight = body.scrollHeight + 'px';
                         icon.className = 'icofont icofont-close toggle-icon';
                         arrow.className = 'icofont icofont-rounded-up toggle-arrow';
                    } else {
                         body.style.display = 'none';
                         body.style.maxHeight = '0';
                         icon.className = 'icofont icofont-filter toggle-icon';
                         arrow.className = 'icofont icofont-rounded-down toggle-arrow';
                    }
                }

                applyFilterAccordionState();
                initPriceSlider();

               console.log('🎯 بدء نظام السلة...');

                document.addEventListener('submit', function(e) {
                    const form = e.target;
                    if (!form || form.id !== 'filter-form') return;

                    const { minRange, maxRange } = getFilterElements();
                    if (minRange && maxRange) {
                         syncPriceLabels([Number.parseFloat(minRange.value), Number.parseFloat(maxRange.value)]);
                    }
                });

               document.addEventListener('click', async function(e) {
                    const quantityButton = e.target.closest('.increment-qty:not(:disabled), .decrement-qty:not(:disabled)');
                    if (quantityButton) {
                         e.preventDefault();
                         const productId = quantityButton.getAttribute('data-product-id');
                         const delta = Number.parseInt(quantityButton.getAttribute('data-delta'), 10) || 0;
                         changeProductQuantity(productId, delta);
                         return;
                    }

                    const cartButton = e.target.closest('.add-to-cart-btn:not(:disabled)');
                    if (cartButton) {
                         e.preventDefault();
                         if (cartButton.disabled) return;

                         const productId = cartButton.getAttribute('data-product-id');
                         const input = document.getElementById(`quantity-${productId}`);
                         const quantity = input ? parseInt(input.value) || 1 : 1;
                         const originalHTML = cartButton.innerHTML;

                         cartButton.innerHTML = '<i class="icofont icofont-spinner icofont-spin"></i>';
                         cartButton.disabled = true;

                         try {
                              const formData = new FormData();
                              formData.append('product_id', productId);
                              formData.append('quantity', quantity);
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
                                   cartButton.innerHTML = '<i class="icofont icofont-check"></i>';
                                   if (data.message) {
                                        showNotification('success', data.message);
                                   }
                                   updateCartBadge(data.cart_count || 0);
                                   if (input) input.value = 1;
                                   setTimeout(() => {
                                        cartButton.innerHTML = originalHTML;
                                        cartButton.disabled = false;
                                   }, 1500);
                              } else {
                                   showNotification('error', data.message || 'حدث خطأ');
                                   cartButton.innerHTML = originalHTML;
                                   cartButton.disabled = false;
                              }
                         } catch (error) {
                              console.error('خطأ:', error);
                              showNotification('error', 'خطأ في الاتصال بالخادم');
                              cartButton.innerHTML = originalHTML;
                              cartButton.disabled = false;
                         }
                         return;
                    }

                    const favoriteButton = e.target.closest('.add-to-favorites-btn');
                    if (favoriteButton) {
                         e.preventDefault();

                         const productId = favoriteButton.getAttribute('data-product-id');
                         const originalHTML = favoriteButton.innerHTML;

                         favoriteButton.innerHTML = '<i class="icofont icofont-spinner icofont-spin"></i>';
                         favoriteButton.disabled = true;

                         try {
                              const formData = new FormData();
                              formData.append('product_id', productId);
                              formData.append('_token', '{{ csrf_token() }}');

                              const response = await fetch(`/favorites/toggle/${productId}`, {
                                   method: 'POST',
                                   body: formData,
                                   headers: {
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                   }
                              });

                              const data = await response.json();

                              if (data.success) {
                                   if (data.is_favorited) {
                                        favoriteButton.classList.remove('btn-outline-danger');
                                        favoriteButton.classList.add('btn-danger');
                                        favoriteButton.innerHTML = '<i class="icofont icofont-heart" style="font-size: 14px;"></i>';
                                        favoriteButton.setAttribute('title', 'إزالة من المفضلة');
                                   } else {
                                        favoriteButton.classList.remove('btn-danger');
                                        favoriteButton.classList.add('btn-outline-danger');
                                        favoriteButton.innerHTML = '<i class="icofont icofont-heart-alt" style="font-size: 14px;"></i>';
                                        favoriteButton.setAttribute('title', 'إضافة للمفضلة');
                                   }

                                   if (data.message) {
                                        showNotification('success', data.message);
                                   }

                                   if (data.favorites_count !== undefined) {
                                        updateFavoritesBadge(data.favorites_count);
                                   }
                              } else {
                                   showNotification('error', data.message || 'حدث خطأ');
                                   favoriteButton.innerHTML = originalHTML;
                              }
                         } catch (error) {
                              console.error('خطأ:', error);
                              showNotification('error', 'خطأ في الاتصال بالخادم');
                              favoriteButton.innerHTML = originalHTML;
                         } finally {
                              favoriteButton.disabled = false;
                         }
                    }
               });

                // 3️⃣ دالة تحديث البادج في الهيدر
               function updateCartBadge(count) {
                    console.log('🔄 تحديث البادج إلى:', count);

                    // تحديث بادج الهيدر
                    const badge = document.getElementById('cart-badge-count');
                    if (badge) {
                         badge.textContent = count;
                         badge.style.display = count > 0 ? 'inline-block' : 'none';
                    }

                    // تحديث بادج الشريط السفلي للموبايل
                    const mobileBadge = document.getElementById('mobile-cart-badge-count');
                    if (mobileBadge) {
                         mobileBadge.textContent = count;
                         mobileBadge.style.display = count > 0 ? 'inline-block' : 'none';
                    }
               }

               // 3️⃣ دالة تحديث بادج المفضلة
               function updateFavoritesBadge(count) {
                    console.log('🔄 تحديث بادج المفضلة إلى:', count);

                    // تحديث بادج المفضلة في الهيدر (إن وجد)
                    const favBadge = document.getElementById('favorites-badge-count');
                    if (favBadge) {
                         favBadge.textContent = count;
                         favBadge.style.display = count > 0 ? 'inline-block' : 'none';
                    }

                    // تحديث بادج الشريط السفلي للموبايل
                    const mobileFavBadge = document.getElementById('mobile-favorites-badge-count');
                    if (mobileFavBadge) {
                         mobileFavBadge.textContent = count;
                         mobileFavBadge.style.display = count > 0 ? 'inline-block' : 'none';
                    }
               }

               // 4️⃣ دالة لعرض الإشعارات الجميلة
               function showNotification(type, message) {
                    // إذا كان Toastr متاحاً
                    if (typeof toastr !== 'undefined') {
                         toastr.options = {
                              "closeButton": true
                              , "progressBar": true
                              , "positionClass": "toast-top-right"
                              , "timeOut": "3000"
                         };
                         toastr[type](message);
                         return;
                    }

                    // إنشاء إشعار مدمج جميل
                    const notificationId = 'cart-notification-' + Date.now();
                    const notification = document.createElement('div');

                    // تحديد اللون حسب النوع
                    let bgColor, icon, borderColor;
                    if (type === 'success') {
                         bgColor = 'linear-gradient(135deg, #28a745, #20c997)';
                         icon = '✅';
                         borderColor = '#28a745';
                    } else {
                         bgColor = 'linear-gradient(135deg, #dc3545, #ff6b6b)';
                         icon = '❌';
                         borderColor = '#dc3545';
                    }

                    notification.id = notificationId;
                    notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 400px;
            padding: 15px 20px;
            background: ${bgColor};
            color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border-left: 4px solid ${borderColor};
            animation: slideInRight 0.3s ease, fadeOut 0.3s ease 2.7s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        `;

                    notification.innerHTML = `
            <div style="display: flex; align-items: center; flex-grow: 1;">
                <span style="font-size: 20px; margin-right: 12px;">${icon}</span>
                <div style="flex-grow: 1;">
                    <div style="font-weight: 600; font-size: 15px; margin-bottom: 3px;">
                        ${type === 'success' ? 'نجاح' : 'خطأ'}
                    </div>
                    <div style="font-size: 14px; opacity: 0.9;">
                        ${message}
                    </div>
                </div>
            </div>
            <button onclick="document.getElementById('${notificationId}').remove()" 
                    style="background: none; border: none; color: white; cursor: pointer; 
                           margin-left: 15px; font-size: 18px; opacity: 0.7; padding: 0 5px;">
                ×
            </button>
          `;

                    document.body.appendChild(notification);

                    // إزالة تلقائية بعد 3 ثواني
                    setTimeout(() => {
                         const notif = document.getElementById(notificationId);
                         if (notif) {
                              notif.style.animation = 'slideOutRight 0.3s ease';
                              setTimeout(() => notif.remove(), 300);
                         }
                    }, 3000);
               }

               // 5️⃣ إضافة أنماط CSS للرسوم المتحركة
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
        
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        /* Filter Accordion Styles */
        .filter-header {
             cursor: pointer;
             user-select: none;
             transition: background-color 0.2s ease;
        }
        .filter-header:hover {
             background-color: rgba(0,0,0,0.05);
        }
        .toggle-icon, .toggle-arrow {
             transition: transform 0.3s ease;
             margin-left: 8px;
        }
        .filter-body {
             padding: 20px;
             background: #fafbfc;
             border-top: 1px solid #e9ecef;
        }
        .filter-body-wrapper[style*="max-height: 0"] .filter-body {
             padding-top: 0;
             padding-bottom: 0;
        }
        @media (max-width: 768px) {
             .filter-header {
                  padding: 15px !important;
             }
             .filter-body {
                  padding: 15px;
             }
        }

    `;
               document.head.appendChild(style);

               // 6️⃣ تحميل عدد السلة عند البدء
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

                // 7️⃣ تحميل عدد المفضلة عند البدء
                function loadFavoritesCount() {
                     fetch('/favorites/count')
                          .then(response => response.json())
                          .then(data => {
                               if (data.count !== undefined) {
                                    updateFavoritesBadge(data.count);
                               }
                          })
                          .catch(error => {
                               console.log('لا يمكن تحميل عدد المفضلة');
                          });
                }

                // تحميل عدد المفضلة
                loadFavoritesCount();

                console.log('✅ نظام السلة والمفضلة جاهز');
          });

     </script>



     <!-- =========================
     Mobile Bottom Navbar
========================= -->

     @endsection
</x-app-layout>
