<x-app-layout>
     @section('style')
     <!-- Data Table Css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
     <!-- animation nifty modal window effects css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/css/component.css') }}">

     <!-- jpro forms css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/demo.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/font-awesome.min.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/j-forms.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/j-pro/css/j-pro-modern.css') }}">
     <!-- Switch component css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/bower_components/switchery/css/switchery.min.css') }}">
     <!-- jquery file upload Frame work -->
     <link href="{{ asset('assets/admin/files/assets/pages/jquery.filer/css/jquery.filer.css') }}" type="text/css" rel="stylesheet">
     <link href="{{ asset('assets/admin/files/assets/pages/jquery.filer/css/themes/jquery.filer-dragdropbox-theme.css') }}" type="text/css" rel="stylesheet">
     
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
                                        <h4>قائمة الاقسام لدينا</h4>
                                        {{-- <span>lorem ipsum dolor sit amet, consectetur adipisicing
                                    elit</span> --}}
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
                                        <li class="breadcrumb-item"><a href="{{ route('sections.index') }}">قائمة الاقسام</a>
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
                              <!-- Product list card start -->
                              <div class="card">
                                   <div class="card-header">
                                        <button type="button" class=" btn btn-primary waves-effect waves-light f-right d-inline-block md-trigger" data-modal="modal-13"> <i class="icofont icofont-plus m-r-5"></i> اضافة قسم جديد
                                        </button>
                                   </div>
                                   <div class="card-block">
                                        <div class="table-responsive">
                                             <div class="table-content">
                                                  <div class="project-table ">
                                                       <table id="e-product-list" class="table table-striped dt-responsive nowrap">
                                                            <thead>
                                                                 <tr>
                                                                      <th style="text-align: right;">الصور</th>
                                                                      <th style="text-align: right;">اسم و وصف</th>
                                                                      <th style="text-align: right;">الاصناف الفرعية</th>
                                                                      <th style="text-align: right;">العمليات</th>
                                                                 </tr>
                                                            </thead>
                                                            <tbody>
                                                                 @foreach ($sections as $section)
                                                                 <tr>
                                                                      <td class="pro-list-img">
                                                                           @if ($section->photo) 
                                                                                <img src="{{ asset($section->file_scr_image_orginal . $section->photo) }}" class="img-fluid" alt="tbl">
                                                                           @else 
                                                                                <img src="{{ asset('assets/admin/files/assets/images/complete.png') }}" style="width: 50px; height: 50px;" class="img-fluid" alt="tbl">

                                                                           @endif
                                                                      </td>

                                                                      <td class="pro-name">
                                                                           <h6> {{ $section->name }}</h6>
                                                                           <span class="text-muted f-12">{{Str::limit($section->title, 60, '...')}}</span>
                                                                      </td>
                                                                      <td>{{ $section->parent ? $section->parent->name : 'قسم رئيسي' }}</td>

                                                                      <td class="action-icon">
                                                                           <a href="{{ route('sections.edit',$section) }}" class="m-r-15 text-muted" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="icofont icofont-ui-edit"></i></a>
                                                                           <form action="{{ route('sections.destroy', $section) }}" method="POST" class="d-inline" id="delete-form-{{ $section->id }}">
                                                                                @csrf
                                                                                
                                                                           </form>
                                                                           <a href="#!" class="text-muted" data-toggle="tooltip" data-placement="top" title="حذف" onclick="confirmDelete({{ $section->id }})">
                                                                                <i class="icofont icofont-delete-alt"></i>
                                                                           </a>
                                                                      </td>
                                                                 </tr>
                                                                 @endforeach
                                                            </tbody>
                                                       </table>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                              <!-- Product list card end -->
                         </div>
                    </div>
                    <!-- Add Contact Start Model start-->
                    <div class="md-modal md-effect-13 addcontact" id="modal-13">
                         <div class="md-content">
                              <h3 class="f-26">اضافة قسم</h3>
                              <form action="{{ route('sections.store') }}" method="post" class="j-pro" id="j-pro" enctype="multipart/form-data" novalidate="">
                                   @csrf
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
                                        <!-- end file -->
                                        <!-- start response from server -->
                                        <div class="j-response"></div>
                                        <!-- end response from server -->
                                        <div class="input-group">
                                             <span class="input-group-addon"><i class="fa fa-archive"></i></span>
                                             <input type="text" name="name" class="form-control pname" placeholder="اسم القسم">
                                        </div>
                                        <div class="input-group">
                                             <span class="input-group-addon"><i class="fa fa-archive"></i></span>
                                             <input type="text" name="title" class="form-control pamount" placeholder="وصف القسم">
                                        </div>

                                        @isset ($sections)
                                        @if ($sections->where('parent_id', null)->toTree()->isNotEmpty())
                                        <!-- start checkbox conditions with checkboxes -->
                                        <div class="unit">
                                             <div class="j-row">
                                                  <label class="label">Do you want to
                                                       subscribe to our newsletter?</label>
                                                  <div class="span5">
                                                       <label class=" p-2">أضف كتصنيف فرعي ؟</label>
                                                       <label class="checkbox-toggle">
                                                            <input type="checkbox" class="js-single" id="child">
                                                       </label>
                                                  </div>

                                             </div>

                                             <div class="input-group py-3">
                                                  <select name="parent_id" id="show-elements-section2" disabled="disabled" class="form-control stock">
                                                       <option value="">-- أختر القسم الرئيسي --</option>
                                                       @foreach ($sections->where('parent_id','=', null)->toTree() as $section)
                                                       <option value={{ $section->id }}>{{ $section->name }}</option>

                                                       @endforeach
                                                  </select>
                                             </div>
                                        </div>
                                        <!-- end checkbox conditions with checkboxes -->
                                        @endif
                                        @endisset
                                        <div class="text-center">
                                             <input type="submit" value="Save" class="p-3 btn btn-primary waves-effect m-r-20 f-w-600  d-inline-block" />
                                             <button type="button" class="p-3 btn btn-primary waves-effect m-r-20 f-w-600   md-close d-inline-block close_btn">Close</button>
                                        </div>
                                   </div>
                              </form>
                         </div>
                    </div>
                    <div class="md-overlay"></div>
                    <!-- Add Contact Ends Model end-->
               </div>
               <!-- Page body end -->
          </div>
     </div>
     <!-- Main-body end -->
     <div id="styleSelector">

     </div>
     @section('script')
     <!-- datatable js -->
     <script src="{{ asset('assets/admin/files/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}">
     </script>
     <script src="{{ asset('assets/admin/files/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js') }}">
     </script>
     <script src="{{ asset('assets/admin/files/bower_components/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}">
     </script>
     <!-- jquery file upload js -->
     <script src="{{ asset('assets/admin/files/assets/pages/jquery.filer/js/jquery.filer.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/pages/filer/custom-filer.js') }}" type="text/javascript"></script>
     <script src="{{ asset('assets/admin/files/assets/pages/filer/jquery.fileuploads.init.js') }}"  type="text/javascript">
     </script>

     <!-- Model animation js -->
     <script src="{{ asset('assets/admin/files/assets/js/classie.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/modalEffects.js') }}"></script>
     <!-- product list js -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/product-list/product-list.js') }}">
     </script>

     <script src="{{ asset('assets/admin/files/assets/js/pcoded.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/jquery.mCustomScrollbar.concat.min.js') }}"></script>

     <!-- j-pro js -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/j-pro/js/jquery.ui.min.js') }}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/j-pro/js/jquery.maskedinput.min.js') }}">
     </script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/j-pro/js/jquery-cloneya.min.js') }}">
     </script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/j-pro/js/j-forms-additions.min.js') }}">
     </script>
     <!-- Switch component js -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/advance-elements/swithces.js') }}">
     </script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/switchery/js/switchery.min.js') }}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/j-pro/js/custom/suggestion-form.js')}}"></script>



     <script>
          document.getElementById('child').addEventListener('change', function(e) {
               document.getElementById('show-elements-section2').disabled = !e.target.checked;
          });

     </script>
     <script>
function confirmDelete(sectionId) {
    if (confirm('هل أنت متأكد من حذف هذا القسم؟')) {
        document.getElementById('delete-form-' + sectionId).submit();
    }
}
</script>
     
     @endsection
</x-app-layout>
