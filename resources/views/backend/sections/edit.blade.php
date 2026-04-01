<x-app-layout>
     @section('style')

     <!-- jpro forms css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/demo.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/font-awesome.min.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/j-forms.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/j-pro-modern.css') }}">

     @endsection
     <!-- Main-body start -->
     <div class="main-body">
          <div class="page-wrapper">
               <!-- Page-header start -->
               <div class="page-header">
                    <div class="row align-items-end">
                         <div class="col-lg-6">
                              <div class="page-header-title">
                                   <div class="d-inline">
                                        <h4>تعديل القسم(
                                             {{ $section->name }}
                                        )</h4>
                                        {{-- <span>lorem ipsum dolor sit amet, consectetur adipisicing elit</span> --}}
                                   </div>
                              </div>
                         </div>
                         <div class="col-lg-6">
                              <div class="page-header-breadcrumb">
                                   <ul class="breadcrumb-title">
                                        <li class="breadcrumb-item">
                                             <a href="{{ route('dashboard') }}"> <i class="feather icon-home"></i> </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">لوحة التحكم</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{ route('sections.index') }}">قائمة الاقسام</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="#">تعديل القسم {{ $section->id }}</a>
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
                                        <h5>تعديل القسم</h5>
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
                                                                      تعديل البيانات
                                                                 </a>
                                                                 <div class="slide" style="width: 45%;"></div>
                                                            </li>

                                                            <li class="nav-item">
                                                                 <a class="nav-link" data-toggle="tab" href="#messages7" role="tab">
                                                                      <div class="f-20">
                                                                           <i class="icofont icofont-ui-image"></i>
                                                                      </div>
                                                                      تعديل الصورة
                                                                 </a>
                                                                 <div class="slide" style="width: 45%;"></div>
                                                            </li>

                                                       </ul>
                                                       <!-- Tab panes -->
                                                       <div class="tab-content">
                                                            <div class="tab-pane active" id="home7" role="tabpanel">
                                                                 <form method="post" action="{{ route('sections.update',$section) }}" class="md-float-material card-block">
                                                                      @csrf
                                                                      <div class="row">
                                                                           <div class="col-sm-6">
                                                                                <div class="input-group">

                                                                                     <span class="input-group-addon"><i class="icofont icofont-ui-user"></i></span>
                                                                                     <input type="text" name="name" value="{{ $section->name }}" class="form-control" placeholder="ادخل الاسم الجديد">
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-man-in-glasses"></i></span>
                                                                                     <input type="text" name="title" value="{{ $section->title }}" class="form-control" placeholder="أدخل الوصف الجديد">
                                                                                </div>
                                                                           </div>
                                                                      </div>

                                                                      <div class="row">

                                                                           @if ($section->parent)
                                                                           <div class="col-sm-6">
                                                                                <select name="parent_id" class="form-control form-control-primary">
                                                                                     <option value="" disabled selected style="background-color: #f8f9fa; color: #6c757d; font-style: italic;">
                                                                                          {{ $section->parent ? $section->parent->name : 'قسم رئيسي' }}
                                                                                     </option>
                                                                                     @foreach (
                                                                                     $section->parent ?
                                                                                     $sections->where('id', '!=', $section->parent->id) :
                                                                                     $sections->where('id', '!=', $section->id)

                                                                                     as $newSection)
                                                                                     @if ($newSection->parent_id == null)
                                                                                     <option value="{{ $newSection->id }}">{{ $newSection->name }}</option>
                                                                                     @endif
                                                                                     @endforeach

                                                                                </select>
                                                                           </div>
                                                                           @endif
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-12">
                                                                                <div class="text-center m-t-20">
                                                                                     <input type="submit" value="حفظ" class="btn btn-primary waves-effect waves-light m-r-10">
                                                                                     <a href="{{ route('sections.index') }}"  class="btn btn-warning waves-effect waves-light">الغاء التعديل </a>
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                 </form>
                                                            </div>

                                                            <div class="tab-pane" id="messages7" role="tabpanel">
                                                                 <form method="post" action="" class="j-pro photo-form" id="j-pro" enctype="multipart/form-data">
                                                                      @csrf
                                                                      <div class="md-float-material card-block">
                                                                           <div class="row p-t-10 p-b-10">
                                                                                <div class="col-lg-3 col-md-6 col-sm-12">
                                                                                     <a href="">

                                                                                          @if ($section->photo)
                                                                                          <img src="{{ asset($section->file_scr_image_orginal . $section->photo) }}" class="img-fluid width-100 m-b-20" alt="img-edit">
                                                                                          @else
                                                                                          <img src="{{ asset('assets/admin/files/assets/images/complete.png') }}" class="img-fluid width-100 m-b-20" alt="img-edit">
                                                                                          @endif
                                                                                     </a>
                                                                                </div>
                                                                                <div class="col-lg-9 col-md-6 col-sm-12">
                                                                                     <div class="row">
                                                                                          <div class="col-sm-12">

                                                                                               <div class="input-group">
                                                                                                    <div class="j-content">
                                                                                                         <!-- start file -->
                                                                                                         <div class="j-unit">
                                                                                                              <div class="j-input j-append-big-btn">
                                                                                                                   <label class="j-icon-left" for="file_input">
                                                                                                                        <i class="icofont icofont-download"></i>
                                                                                                                   </label>
                                                                                                                   <div class="j-file-button bc" style="background-color: #1ABC9C;">
                                                                                                                        أختر
                                                                                                                        <input type="file" name="photo" onchange="document.getElementById('file_input').value = this.value;">
                                                                                                                   </div>
                                                                                                                   <input type="text" id="file_input" readonly="" placeholder="اختر صورة القسم">
                                                                                                                   <span class="j-hint">Only: jpg / png / doc,
                                                                                                                        less 1Mb</span>
                                                                                                              </div>
                                                                                                         </div>
                                                                                                    </div>
                                                                                               </div>
                                                                                               <div class="input-group">
                                                                                               </div>
                                                                                               <div class="col-xs-6 edit-right text-right">
                                                                                                    {{-- <input type="submit" value="Save" class="btn btn-primary waves-effect waves-light m-r-10 "> --}}

                                                                                                    {{-- <input type="submit" value="Remove" onclick="" class="btn btn-danger waves-effect waves-light m-r-10 ">
                                                                                                    <input type="hidden" id="button_delete" value=""> --}}
                                                                                                    <button type="button" onclick="submitForm('{{ route('sections.update.photo', $section) }}')" class="btn btn-primary waves-effect waves-light m-r-10">
                                                                                                         حفظ الصورة
                                                                                                    </button>
                                                                                                    @isset ($section->photo)
                                                                                                    <button type="button" onclick="submitForm('{{ route('sections.remove.photo', $section) }}')" class="btn btn-danger waves-effect waves-light m-r-10">
                                                                                                         حذف الصورة
                                                                                                    </button>
                                                                                                    @endisset
                                                                                               </div>
                                                                                          </div>
                                                                                     </div>
                                                                                </div>
                                                                           </div>
                                                                           <hr>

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
          // انتظر حتى تحميل الصفحة بالكامل
          window.onload = function() {
               // إذا كان هناك hash في الـ URL
               var hash = window.location.hash;

               // قائمة التبويبات المتاحة
               var availableTabs = ['#home7','#messages7'];

               // التحقق إذا كان الـ hash من التبويبات المتاحة
               if (availableTabs.includes(hash)) {
                    // انتظر قليلاً للتأكد من تحميل جميع العناصر
                    setTimeout(function() {
                         // ابحث عن التبويب وافعل النقر عليه
                         var targetTab = document.querySelector('a[href="' + hash + '"]');
                         if (targetTab) {
                              // استخدم jQuery لتفعيل التبويب
                              $(targetTab).tab('show');

                              // التمرير إلى التبويب
                              $('html, body').animate({
                                   scrollTop: $(hash).offset().top - 100
                              }, 600);
                         }
                    }, 300);
               }
          };

     </script>

     @endsection
</x-app-layout>
