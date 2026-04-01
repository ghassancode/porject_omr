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
                                        <h4>بيانات الملف الشخصي</h4>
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
                                        <li class="breadcrumb-item"><a href="#">الملف الشخصي</a>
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
                                   {{-- <div class="card-header">
                                        <h5>انشاء مادة جديدة</h5>
                                   </div> --}}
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
                                                                      إدارة البيانات الشخصية
                                                                 </a>
                                                                 <div class="slide" style="width: 45%;"></div>
                                                            </li>
                                                            <li class="nav-item">
                                                                 <a class="nav-link" data-toggle="tab" href="#profile7" role="tab">
                                                                      <div class="f-20">
                                                                           <i class="icofont icofont-document-search"></i>
                                                                      </div>
                                                                      إدارة كلمة المرور
                                                                 </a>
                                                                 <div class="slide" style="width: 45%;"></div>
                                                            </li>

                                                       </ul>
                                                       <!-- Tab panes -->
                                                       <div class="tab-content">
                                                            <div class="tab-pane active" id="home7" role="tabpanel">
                                                                 <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                                                                      @csrf
                                                                 </form>
                                                                 <form class="md-float-material card-block" method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                                                                      @csrf
                                                                      @method('patch')
                                                                      <div class="row">

                                                                           <div class="col-sm-6">
                                                                                <x-input-label for="name" :value="__('الاسم')" />
                                                                                <x-text-input id="name" name="name" type="text" class="form-control" :value="old('name', $user->name)" required autofocus autocomplete="الاسم" />
                                                                                <x-input-error class="mt-2" :messages="$errors->get('name')" />

                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                <x-input-label for="email" :value="__('البريد الاكتروني')" />
                                                                                <x-text-input id="email" name="email" type="email" class="form-control" :value="old('email', $user->email)" required autocomplete="البريد الاكتروني" />
                                                                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                                                                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                                                                <div>
                                                                                     <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                                                                                          {{ __('لم يتم التحقق من عنوان بريدك الإلكتروني.') }}

                                                                                          <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                                                                               {{ __('انقر هنا لإعادة إرسال رسالة التحقق عبر البريد الإلكتروني.') }}
                                                                                          </button>
                                                                                     </p>

                                                                                     @if (session('status') === 'verification-link-sent')
                                                                                     <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                                                                                          {{ __('تم إرسال رابط تحقق جديد إلى عنوان بريدك الإلكتروني.') }}
                                                                                     </p>
                                                                                     @endif
                                                                                </div>
                                                                                @endif
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">

                                                                           <div class="col-sm-6">
                                                                                <x-input-label for="name_market" :value="__('اسم المتجر')" />
                                                                                <x-text-input id="name_market" name="name_market" type="text" class="form-control" :value="old('name_market', $user->name_market)" required autofocus autocomplete="Name Market" />
                                                                                <x-input-error class="mt-2" :messages="$errors->get('name_market')" />
                                                                           </div>
                                                                           <div class="col-sm-6">
                                                                                <x-input-label for="mobile" :value="__('رقم الهاتف')" />
                                                                                <x-text-input id="mobile" name="mobile" type="text" class="form-control" :value="old('mobile', $user->mobile)" required autocomplete="Mobile" />
                                                                                <x-input-error class="mt-2" :messages="$errors->get('mobile')" />
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-6">
                                                                                <x-input-label for="address" :value="__('العنوان')" />
                                                                                <x-text-input id="address" name="address" type="text" class="form-control" :value="old('address', $user->address)" required autofocus autocomplete="Address" />
                                                                                <x-input-error class="mt-2" :messages="$errors->get('address')" />

                                                                           </div>
                                                                      </div>

                                                                      <!-- Image upload card end -->
                                                                      <div class="row">
                                                                           <div class="col-sm-12">
                                                                                <div class="text-center m-t-20">
                                                                                     <button type="submit" class="btn btn-primary waves-effect waves-light m-r-10">حفط
                                                                                     </button>
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                 </form>
                                                            </div>
                                                            <div class="tab-pane" id="profile7" role="tabpanel">
                                                                 <form method="post" action="{{ route('password.update') }}" class="md-float-material card-block">
                                                                      @csrf
                                                                      @method('put')
                                                                      <div class="row">
                                                                           <div class="col-sm-4">
                                                                                <div class="input-group">
                                                                                     <x-input-label for="update_password_current_password" :value="__('كلمة المرور الحالية')" />
                                                                                     <x-text-input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password" />
                                                                                     <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-4">
                                                                                <div class="input-group">
                                                                                     <x-input-label for="update_password_password" :value="__('كلمة المرور الجديدة')" />
                                                                                     <x-text-input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password" />
                                                                                     <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-4">
                                                                                <div class="input-group">
                                                                                     <x-input-label for="update_password_password_confirmation" :value="__('أعد كلمة المرور الجديدة')" />
                                                                                     <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" />
                                                                                     <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                                                                                </div>
                                                                           </div>
                                                                      </div>
                                                                      <div class="row">
                                                                           <div class="col-sm-4">
                                                                                <div class="text-center m-t-20">
                                                                                     <button type="submit" class="btn btn-primary waves-effect waves-light m-r-10">حفط
                                                                                     </button>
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



     @endsection


{{-- 
     @include('profile.partials.update-profile-information-form')


     @include('profile.partials.update-password-form')
 --}}

     {{-- @include('profile.partials.delete-user-form') --}}
</x-app-layout>
