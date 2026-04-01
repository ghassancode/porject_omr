<x-app-layout>
     @section('style')


     <!-- Data Table Css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files\bower_components\datatables.net-bs4\css\dataTables.bootstrap4.min.css')}}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files\assets\pages\data-table\css\buttons.dataTables.min.css')}}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files\bower_components\datatables.net-responsive-bs4\css\responsive.bootstrap4.min.css')}}">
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

                              <!-- Row Selection And Deletion (Single Row) table start -->
                              <div class="card">
                                   {{-- <div class="card-header">
                                        <h5>Row Selection And Deletion (Single Row)</h5>
                                   </div> --}}
                                   <div class="card-block">
                                        {{-- <button type="button" id="row-delete-btn" class="btn btn-danger m-b-20">Delete Rows</button> --}}
                                        <a href="{{ route('products.create') }}" type="button" class=" btn btn-primary m-b-20"> <i class="icofont icofont-plus m-r-5"></i> اضافة مادة جديد
                                        </a>
                                        <div class="dt-responsive table-responsive">

                                             <table id="dt-server-processing" class="table table-hover table-striped table-bordered nowrap">
                                                  <thead>
                                                       <tr>
                                                            <th style="text-align: right;">SID</th>
                                                            <th style="text-align: right;">الاسم</th>
                                                            <th style="text-align: right;">س.م</th>
                                                            <th style="text-align: right;">س.ج</th>
                                                            <th style="text-align: right;">س.ج.ع</th>
                                                            <th style="text-align: right;">س.م.ع</th>
                                                            {{-- <th style="text-align: right;">اسم الوحدة</th>
                                                            <th style="text-align: right;">عدد الوحدة</th> --}}
                                                            <th style="text-align: right;">أظهار</th>
                                                            <th style="text-align: right;">الحالة</th>
                                                            <th style="text-align: right;">التعليقات</th>
                                                            <th style="text-align: right;">اسم القسم</th>
                                                            <th style="text-align: right;">العمليات</th>
                                                       </tr>
                                                  </thead>
                                                  <tbody>
                                                       @foreach ($products as $product)
                                                       <tr>
                                                            <td>{{ Str::limit($product->code, 20, '') }}</td>
                                                            <td>{{ Str::limit($product->name, 20, '') }}</td>
                                                            <td>{{ Str::limit($product->price_c, 20, '') }}</td>
                                                            <td>{{ Str::limit($product->price_b, 20, '') }}</td>
                                                            <td>{{ Str::limit($product->price_offer_c, 20, '') }}</td>
                                                            <td>{{ Str::limit($product->price_offer_b, 20, '') }}</td>
                                                            {{-- <td>{{ Str::limit($product->package_unit, 20, '') }}</td>
                                                            <td>{{ Str::limit($product->package_quantity, 20, '') }}</td> --}}
                                                            @if($product->is_active == '1')
                                                            <td><span style="color: forestgreen;">نعم</span></td>
                                                            @else
                                                            <td><span style="color: red;">لا</span></td>
                                                            @endif
                                                            @if($product->is_active == '1')
                                                            <td><span style="color: forestgreen;">مفتوح</span></td>
                                                            @else
                                                            <td><span style="color: red;">مغلق</span></td>
                                                            @endif

                                                            @if($product->comments_enabled == '1')
                                                            <td><span  style="color: forestgreen;">متاح</span></td>
                                                            @else
                                                            <td><span style="color: red;">غير متاح</span></td>
                                                            @endif


                                                            {{-- <td>{{ $product->comments_enabled }}</td> --}}
                                                            <td>{{ Str::limit($sections->where('id',$product->section_id)->first()->name, 20, '') }}</td>
                                                            {{-- <td>{{ Str::limit($product->width, 20, '') }}</td> --}}
                                                            <td class="action-icon">


                                                                 <a href="{{ route('products.edit', $product) }}" class="m-r-15 text-muted" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="icofont icofont-ui-edit"></i></a>


                                                                 <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" id="delete-form-{{ $product->id }}">
                                                                      @csrf
                                                                      @method('DELETE')
                                                                 </form>
                                                                 <a href="#!" class="text-muted" data-toggle="tooltip" data-placement="top" title="حذف" onclick="confirmDelete({{ $product->id }})">
                                                                      <i class="icofont icofont-delete-alt"></i>
                                                                 </a>
                                                            </td>

                                                            {{-- <td>{{ Str::limit($product->description, 25, '') }}</td> --}}
                                                       </tr>
                                                       @endforeach
                                                  </tbody>
                                                  <tfoot>
                                                       <tr>
                                                            <th style="text-align: right;">SID</th>
                                                            <th style="text-align: right;">الاسم</th>
                                                            <th style="text-align: right;">س.م</th>
                                                            <th style="text-align: right;">س.ج</th>
                                                            <th style="text-align: right;">س.ج.ع</th>
                                                            {{-- <th style="text-align: right;">اسم الوحدة</th>
                                                            <th style="text-align: right;">عدد الوحدة</th> --}}
                                                            <th style="text-align: right;">أظهار</th>
                                                            <th style="text-align: right;">الحالة</th>
                                                            <th style="text-align: right;">التعليقات</th>
                                                            <th style="text-align: right;">اسم القسم</th>
                                                            <th style="text-align: right;">العمليات</th>
                                                       </tr>
                                                       <tr>
                                                            <th colspan="9">
                                                                 <div class="float-right">
                                                                      {!! $products->appends(request()->input())->links('vendor.pagination.bootstrap-4') !!}
                                                                 </div>
                                                            </th>
                                                       </tr>
                                                  </tfoot>
                                             </table>
                                        </div>
                                   </div>
                              </div>
                              <!-- Row Selection And Deletion (Single Row) table end -->
                         </div>
                    </div>
                    <!-- Add Contact Start Model start-->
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
     <!-- data-table js -->
     <script src="{{ asset('assets/admin/files\bower_components\datatables.net\js\jquery.dataTables.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\bower_components\datatables.net-buttons\js\dataTables.buttons.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\assets\pages\data-table\js\jszip.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\assets\pages\data-table\js\pdfmake.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\assets\pages\data-table\js\vfs_fonts.js')}}"></script>
     <script src="{{ asset('assets/admin/files\bower_components\datatables.net-buttons\js\buttons.print.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\bower_components\datatables.net-buttons\js\buttons.html5.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\bower_components\datatables.net-bs4\js\dataTables.bootstrap4.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\bower_components\datatables.net-responsive\js\dataTables.responsive.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\bower_components\datatables.net-responsive-bs4\js\responsive.bootstrap4.min.js')}}"></script>
     <!-- Custom js -->
     <script src="{{ asset('assets/admin/files\assets\pages\data-table\js\data-table-custom.js')}}"></script>
     <!-- Data Table Css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files\assets\pages\data-table\css\buttons.dataTables.min.css')}}">
     <script>
          function confirmDelete(productId) {
               if (confirm('هل أنت متأكد من حذف هذه المادة')) {
                    document.getElementById('delete-form-' + productId).submit();
               }
          }

     </script>

     <script src="{{ asset('assets/admin/files/assets/js/pcoded.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/jquery.mCustomScrollbar.concat.min.js') }}"></script>

     @endsection

</x-app-layout>
