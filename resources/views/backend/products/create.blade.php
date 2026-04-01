<x-app-layout>
     @section('style')

     <!-- jpro forms css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/demo.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/font-awesome.min.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/j-forms.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/j-pro-modern.css') }}">

     <!-- jquery file upload Frame work -->
     <link href="{{ asset('assets/admin/files\assets\pages\jquery.filer\css\jquery.filer.css')}}" type="text/css" rel="stylesheet">
     <link href="{{ asset('assets/admin/files\assets\pages\jquery.filer\css\themes\jquery.filer-dragdropbox-theme.css')}}" type="text/css" rel="stylesheet">

     @endsection
     <!-- Main-body start -->
     <div class="main-body">
          <div class="page-wrapper">
               <!-- Page-header start -->
               <div class="page-header">
                    <div class="row align-items-end">
                         <div class="col-lg-8">
                              <div class="page-header-title">
                                   <div class="d-inline">
                                        <h4>انشاء مادة</h4>
                                        {{-- <span>lorem ipsum dolor sit amet, consectetur adipisicing elit</span> --}}
                                   </div>
                              </div>
                         </div>
                         <div class="col-lg-4">
                              <div class="page-header-breadcrumb">
                                   <ul class="breadcrumb-title">
                                        <li class="breadcrumb-item">
                                             <a href="{{ route('dashboard') }}"> <i class="feather icon-home p-1"></i> </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">لوحة التحكم</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">المواد</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="#">مادة جديدة</a>
                                        </li>
                                   </ul>
                              </div>
                         </div>
                    </div>
               </div>
               <!-- Page-header end -->


               <!-- Page body start -->
               <div class="page-body">
                    <div class="row">
                         <div class="col-sm-12">
                              <!-- Product edit card start -->
                              <div class="card">
                                   <div class="card-header">
                                        <h5>انشاء مادة جديدة</h5>
                                   </div>
                                   <div class="card-block">
                                        <div class="row">
                                             <div class="col-sm-12">
                                                  <div class="product-edit">
                                                       <ul class="nav nav-tabs nav-justified md-tabs " role="tablist">
                                                            <li class="nav-item">
                                                                 <a class="nav-link active" data-toggle="tab" href="#home7" role="tab">
                                                                      <div class="f-20">
                                                                           <i class="icofont icofont-edit"></i>
                                                                      </div>
                                                                      بيانات المادة
                                                                 </a>
                                                                 <div class="slide" style="width: 45%;"></div>
                                                            </li>
                                                            <li class="nav-item">
                                                                 <a class="nav-link" data-toggle="tab" href="#profile7" role="tab">
                                                                      <div class="f-20">
                                                                           <i class="icofont icofont-document-search"></i>
                                                                      </div>
                                                                      SEO
                                                                 </a>
                                                                 <div class="slide" style="width: 45%;"></div>
                                                            </li>

                                                       </ul>
                                                       <!-- Tab panes -->
                                                       <div class="tab-content">
                                                            <div class="tab-pane active" id="home7" role="tabpanel">
                                                                 <form class="md-float-material card-block" method="post" action="{{ route('products.store') }}" enctype="multipart/form-data" novalidate="">
                                                                      @csrf
                                                                      <div class="row">

                                                                           <div class="col-sm-6">
                                                                                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-underline"></i></span>
                                                                                     <input type="text" value="{{ old('name') }}" name="name" class="form-control" placeholder="اسم المادة">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-all-caps"></i></span>
                                                                                     <input type="text" value="{{ old('description') }}" name="description" class="form-control" placeholder="وصف المادة">
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row pb-3">
                                                                           <div class="col-sm-12">
                                                                                <h5> تسعير الجملة ({{ $currencyRate_b }} $) :</h5>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-3">
                                                                                @error('price_b_s')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <input type="hidden" id="currency_rate_b" value="{{ $currencyRate_b }}">
                                                                                     <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                                                     <input type="number" value="{{ old('price_b_s') }}" name="price_b_s" class="form-control" placeholder="سعر الجملة بالسوري">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('price_b')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-cur-dollar"></i></span>
                                                                                     <input type="number" value="{{ old('price_b') }}" name="price_b" class="form-control" placeholder="سعر الجملة بالدولار">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('price_offer_b_s')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                                                     <input type="number" value="{{ old('price_offer_b_s') }}" name="price_offer_b_s" class="form-control" placeholder="سعر عرض الجملة بالسوري">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('price_offer_b')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-cur-dollar"></i></span>
                                                                                     <input type="number" value="{{ old('price_offer_b') }}" name="price_offer_b" class="form-control" placeholder="سعر عرض الجملة بالدولار">
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row pb-3">
                                                                           <div class="col-sm-12">
                                                                                <h5> تسعير المفرق ({{ $currencyRate_c }} $) :</h5>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-3">
                                                                                @error('price_c_s')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <input type="hidden" id="currency_rate_c" value="{{ $currencyRate_c }}">
                                                                                     <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                                                     <input type="number" value="{{ old('price_c_s') }}" name="price_c_s" class="form-control" placeholder="سعر المفرق">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('price_c')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-cur-dollar"></i></span>
                                                                                     <input type="number" value="{{ old('price_c') }}" name="price_c" class="form-control" placeholder="سعر الجملة">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('price_offer_c_s')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="fa fa-money"></i></span>
                                                                                     <input type="number" value="{{ old('price_offer_c_s') }}" name="price_offer_c_s" class="form-control" placeholder="سعر عرض المفرق بالسوري">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('price_offer_c')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-cur-dollar"></i></span>
                                                                                     <input type="number" value="{{ old('price_offer_c') }}" name="price_offer_c" class="form-control" placeholder="سعر عرض المفرق بالدولار">
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-6">
                                                                                @error('package_unit')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-align-left"></i></span>
                                                                                     <input type="text" value="{{ old('package_unit') }}" name="package_unit" class="form-control" placeholder="اسم الفئة">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                @error('package_quantity')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-numbered"></i></span>
                                                                                     <input type="text" value="{{ old('package_quantity') }}" name="package_quantity" class="form-control" placeholder="عدد الفئة">
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-6">
                                                                                @error('code')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class=" icofont icofont-barcode"></i></span>
                                                                                     <input type="text" value="{{ old('code') }}" name="code" class="form-control" placeholder="رمز المادة">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                @error('section_id')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">

                                                                                     <select value="{{ old('section_id') }}" name="section_id" class="form-control form-control-primary">
                                                                                          <option value="" disabled selected style="background-color: #f8f9fa; color: #6c757d; font-style: italic;">الرجاء اختيار قسم</option>
                                                                                          @foreach ($sections as $section)
                                                                                          <option value="{{ $section->id}}">{{ $section->name }}</option>
                                                                                          @endforeach
                                                                                     </select>
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-6">
                                                                                @error('width')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-text-width"></i></span>
                                                                                     <input type="number" value="{{ old('width') }}" name="width" class="form-control" placeholder="عرض المادة">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                @error('height')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-text-height"></i></span>
                                                                                     <input type="number" value="{{ old('height') }}" name="height" class="form-control" placeholder="طول المادة">
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-3">
                                                                                @error('display_priority')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="fa fa-sort-amount-desc"></i></span>
                                                                                     <input type="number" max="10" min="1" value="{{ old('display_priority',5) }}" name="display_priority" class="form-control" placeholder="عرض المادة">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('comments_enabled')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <div class="col-sm-6 checkbox-fade">
                                                                                          <label>
                                                                                               <input value="{{ true }}" id="comments_enabled" type="checkbox" checked class="" name="comments_enabled">
                                                                                               <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                                                                               <span class="text-inverse">أمكانية التعليق</span>
                                                                                          </label>
                                                                                     </div>
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('is_active')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <div class="col-sm-6 checkbox-fade">
                                                                                          <label>
                                                                                               <input value="{{ true }}" id="is_active" type="checkbox" class="" checked name="is_active">
                                                                                               <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                                                                               <span class="text-inverse">تفعيل المادة</span>
                                                                                          </label>
                                                                                     </div>
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('is_show')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <div class="col-sm-6 checkbox-fade">
                                                                                          <label>
                                                                                               <input value="{{ true }}" id="is_show" type="checkbox" class="" checked name="is_show">
                                                                                               <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                                                                               <span class="text-inverse">أظهار المادة</span>
                                                                                          </label>
                                                                                     </div>
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <!-- Image upload card start -->
                                                                      <div class="row">
                                                                           <div class="col-sm-12">
                                                                                <div class="card">
                                                                                     <div class="card-header">
                                                                                          {{-- <h6>صور المادة</h6> --}}
                                                                                          <div class="card-header-right">
                                                                                               {{-- <ul class="list-unstyled card-option"> --}}
                                                                                               {{-- <li><i class="feather icon-maximize full-card"></i></li> --}}
                                                                                               {{-- <li><i class="feather icon-minus minimize-card"></i></li> --}}
                                                                                               {{-- <li><i class="feather icon-trash-2 close-card"></i></li> --}}
                                                                                               {{-- </ul> --}}
                                                                                          </div>
                                                                                     </div>
                                                                                     <div class="card-block">
                                                                                          {{-- <div class="sub-title">Example 2</div> --}}
                                                                                          <input type="file" class="" name="images[]" id="filer_input" multiple="multiple">
                                                                                          {{-- <li><input type="radio" name="imageinsert" id="imageinsert" value="insert" ></li> --}}
                                                                                     </div>
                                                                                </div>
                                                                           </div>
                                                                      </div>

                                                                      <!-- Image upload card end -->
                                                                      <div class="row">
                                                                           <div class="col-sm-12">
                                                                                <div class="text-center m-t-20">
                                                                                     <button type="submit" class="btn btn-primary waves-effect waves-light m-r-10">حفط
                                                                                     </button>
                                                                                     {{-- <button type="button" class="btn btn-warning waves-effect waves-light">Discard
                                                                                     </button> --}}
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                 </form>
                                                            </div>
                                                            <div class="tab-pane" id="profile7" role="tabpanel">
                                                                 <form class="md-float-material card-block">
                                                                      <div class="row">
                                                                           <div class="col-sm-6">
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-all-caps"></i></span>
                                                                                     <input type="text" class="form-control" placeholder="Title">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-underline"></i></span>
                                                                                     <input type="text" class="form-control" placeholder="Label Name">
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-6">
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-ui-keyboard"></i></span>
                                                                                     <input type="text" class="form-control" placeholder="Keyword">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-copy-alt"></i></span>
                                                                                     <input type="text" class="form-control" placeholder="Description">
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-12">
                                                                                <div class="text-center m-t-20">
                                                                                     <button type="button" class="btn btn-primary waves-effect waves-light m-r-10">Save</button>
                                                                                     <button type="button" class="btn btn-warning waves-effect waves-light">Discard</button>
                                                                                </div>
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
                              <!-- Product edit card end -->
                         </div>
                    </div>
               </div>
               <!-- Page body end -->
          </div>
     </div>
     <!-- Main-body end -->
     <div id="styleSelector">

     </div>
     @section('script')


     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>

     <script>
          function submitForm(actionUrl) {
               const form = document.querySelector('.photo-form');
               form.action = actionUrl;
               form.submit();
          }

     </script>

     <script>
          $(document).ready(function() {
               // الحصول على أسعار الصرف
               var currencyRateB = parseFloat($('#currency_rate_b').val());
               var currencyRateC = parseFloat($('#currency_rate_c').val());

               // دالة لتحويل السعر من دولار إلى ليرة سورية
               function updateSyrianPrice(dollarField, syrianField, rate) {
                    var dollarPrice = dollarField.val().trim();
                    if (dollarPrice !== '' && !isNaN(dollarPrice)) {
                         var syrianPrice = parseFloat(dollarPrice) * rate;
                         syrianField.val(syrianPrice.toFixed(2));
                    } else {
                         syrianField.val('');
                    }
               }

               // دالة لتحويل السعر من ليرة سورية إلى دولار
               function updateDollarPrice(syrianField, dollarField, rate) {
                    var syrianPrice = syrianField.val().trim();
                    if (syrianPrice !== '' && !isNaN(syrianPrice)) {
                         var dollarPrice = parseFloat(syrianPrice) / rate;
                         dollarField.val(dollarPrice.toFixed(2));
                    } else {
                         dollarField.val('');
                    }
               }

               // تعريف أزواج الحقول مع أسعار الصرف المناسبة
               var fieldPairs = [{
                         dollar: $('input[name="price_b"]')
                         , syrian: $('input[name="price_b_s"]')
                         , rate: currencyRateB
                         , type: 'الجملة'
                    }
                    , {
                         dollar: $('input[name="price_offer_b"]')
                         , syrian: $('input[name="price_offer_b_s"]')
                         , rate: currencyRateB
                         , type: 'الجملة'
                    }
                    , {
                         dollar: $('input[name="price_c"]')
                         , syrian: $('input[name="price_c_s"]')
                         , rate: currencyRateC
                         , type: 'المفرق'
                    }
                    , {
                         dollar: $('input[name="price_offer_c"]')
                         , syrian: $('input[name="price_offer_c_s"]')
                         , rate: currencyRateC
                         , type: 'المفرق'
                    }
               ];

               // تعبئة الحقول عند تحميل الصفحة
               fieldPairs.forEach(function(pair) {
                    // إذا كان حقل الدولار يحتوي على قيمة، قم بتحويلها
                    if (pair.dollar.val().trim() !== '') {
                         updateSyrianPrice(pair.dollar, pair.syrian, pair.rate);
                    }
                    // إذا كان حقل السوري يحتوي على قيمة، قم بتحويلها
                    else if (pair.syrian.val().trim() !== '') {
                         updateDollarPrice(pair.syrian, pair.dollar, pair.rate);
                    }
               });

               // إضافة الأحداث لكل زوج من الحقول
               fieldPairs.forEach(function(pair) {
                    // عند تغيير السعر بالدولار
                    pair.dollar.on('input change', function() {
                         updateSyrianPrice($(this), pair.syrian, pair.rate);
                    });

                    // عند تغيير السعر بالليرة السورية
                    pair.syrian.on('input change', function() {
                         updateDollarPrice($(this), pair.dollar, pair.rate);
                    });

                    // منع التحديث المتبادل اللانهائي
                    pair.dollar.add(pair.syrian).on('focus', function() {
                         $(this).data('previous', $(this).val());
                    });
               });

               // تحديث جميع الحقول عند تغيير سعر الصرف (إذا كان ذلك ممكناً)
               $('#currency_rate_b, #currency_rate_c').on('change', function() {
                    // تحديث قيمة المتغيرات
                    currencyRateB = parseFloat($('#currency_rate_b').val());
                    currencyRateC = parseFloat($('#currency_rate_c').val());

                    // تحديث أسعار الصرف في أزواج الحقول
                    fieldPairs.forEach(function(pair) {
                         if (pair.type === 'الجملة') {
                              pair.rate = currencyRateB;
                         } else {
                              pair.rate = currencyRateC;
                         }

                         // إعادة حساب القيم بناءً على سعر الصرف الجديد
                         if (pair.dollar.val().trim() !== '') {
                              updateSyrianPrice(pair.dollar, pair.syrian, pair.rate);
                         }
                    });
               });
          });

     </script>

     @endsection
</x-app-layout>
