<x-app-layout>
     @section('style')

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
                                        <h4>تعديل التعليق(
                                             {{ $comment->id }}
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
                                        {{-- <li class="breadcrumb-item"><a href="#">تعديل القسم {{ $section->id }}</a> --}}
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
                                                                 <div class="slide" style="width: 90%;"></div>
                                                            </li>


                                                       </ul>
                                                       <!-- Tab panes -->
                                                       <div class="tab-content">
                                                            <div class="tab-pane active" id="home7" role="tabpanel">
                                                                 <form method="post" action="{{ route('product-comments.update',$comment->id) }}" class="md-float-material card-block">
                                                                      @csrf
                                                                      @method('put')
                                                                      <div class="row">

                                                                           <div class="col-sm-9">
                                                                                <div class="input-group">
                                                                                     <span class="input-group-addon"><i class="icofont icofont-man-in-glasses"></i></span>
                                                                                     {{-- <input type="text" name="title" value="{{ $comment->comment }}" class="form-control" placeholder="أدخل الوصف الجديد"> --}}
                                                                                     <textarea name="comment" style="width: 80%; height: 150px;" placeholder="أدخل التعليق الجديد">{{ $comment->comment }}</textarea>
                                                                                </div>
                                                                           </div>
                                                                           <div class="col-sm-3">
                                                                                @error('is_active')<span class="text-danger">{{ $message }}</span>@enderror
                                                                                <div class="input-group">
                                                                                     <div class="col-sm-12 checkbox-fade">
                                                                                          <label>
                                                                                               <input value="{{ true }}" {{ $comment->is_active == 1 ? 'checked' : '' }} id="is_active" type="checkbox" class="" name="is_active">
                                                                                               <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                                                                               <span class="text-inverse">تفعيل التعليق</span>
                                                                                          </label>
                                                                                     </div>
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-12">
                                                                                <div class="text-center m-t-20">
                                                                                     <input type="submit" value="حفظ" class="btn btn-primary waves-effect waves-light m-r-10">
                                                                                     <a href="{{ route('admin.comments.index') }}" class="btn btn-warning waves-effect waves-light">الغاء التعديل </a>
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


     @endsection
</x-app-layout>
