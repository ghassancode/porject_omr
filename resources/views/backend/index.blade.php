<x-app-layout>
     <div class="main-body">
          <div class="page-wrapper">
               <!-- Page-header start -->
               <div class="page-header horizontal-layout-icon menu-rtl">
                    <div class="row align-items-end">
                         <div class="col-lg-8">
                              <div class="page-header-title">
                                   <div class="d-inline">
                                        <h4>العنون</h4>
                                        <span>شاشة العرض</span>
                                   </div>
                              </div>
                         </div>
                    </div>
               </div>
               <!-- Page-header end -->
          </div>
     </div>

     @section('script')

     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>

     @endsection
</x-app-layout>
