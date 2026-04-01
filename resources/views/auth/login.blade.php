<x-auth-layout>

     <section class="login-block">
          <!-- Container-fluid starts -->
          <div class="container">
               <div class="row">
                    <div class="col-sm-12">
                         <!-- Authentication card start -->
                         <x-auth-session-status class="mb-4" :status="session('status')" />
                         <form action="{{ route('login') }}" method="POST" class="md-float-material form-material">
                              @csrf
                              <div class="text-center">
                                   {{-- <img src="{{ asset('assets/admin/files\assets\images\logo.png')}}" alt="logo.png"> --}}
                              </div>
                              <div class="auth-box card">
                                   <div class="card-block">
                                        <div class="row m-b-20">
                                             <div class="col-md-12">
                                                  <h3 class="text-center">تسجيل دخول</h3>
                                             </div>
                                        </div>
                                        <div class="form-group form-primary">
                                             <input type="text" name="mobile" value="{{ old('mobile') }}" class="form-control" required autofocus required="" placeholder="أدخال رقم الجوال">
                                             {{-- <x-text-input id="mobile" class="block mt-1 w-full" type="text" name="mobile" :value="old('mobile')" required autofocus autocomplete="mobile" /> --}}
                                             <span class="form-bar"></span>
                                        </div>
                                        <div class="form-group form-primary">
                                             <input type="password" id="password" name="password" class="form-control" required="" placeholder="أدخال كلمة المرور">
                                             {{-- <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" /> --}}

                                             {{-- <x-input-error :messages="$errors->get('password')" class="mt-2" /> --}}
                                             <span class="form-bar"></span>
                                        </div>
                                        <div class="row m-t-25 text-left">
                                             <div class="col-12">
                                                  <div class="checkbox-fade fade-in-primary d-">
                                                       <label>
                                                            <input type="checkbox" value="">
                                                            <input id="remember_me" type="checkbox" class="" name="remember">
                                                            <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                                            <span class="text-inverse">تزكر كلمة المرور</span>
                                                       </label>
                                                  </div>


                                                  @if (Route::has('password.request'))
                                                  <div class="forgot-phone text-right f-right">
                                                       <a href="{{ route('password.request') }}" class="text-right f-w-600"> هل نسيت كلمة المرور؟</a>

                                                  </div>
                                                  @endif




                                             </div>
                                        </div>

                                        <div class="row m-t-30">
                                             <div class="col-md-12">
                                                  {{-- <button type="button" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">تسجيل دخول</button> --}}
                                                  <input type="submit" value="تسجيل دخول" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">
                                             </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                             <div class="col-md-10">
                                                  <p class="text-inverse text-left m-b-0">شكرا لكم لحسن اختاركم.</p>
                                                  <p class="text-inverse text-left"><a href="index-1.htm"><b class="f-w-600">العودة الى الصفحة الرئيسية</b></a></p>
                                             </div>
                                             <div class="col-md-2">
                                                  {{-- <img src="{{ asset('assets/admin/files\assets\images\auth\Logo-small-bottom.png')}}" alt="small-logo.png"> --}}
                                             </div>
                                        </div>
                                   </div>
                              </div>
                         </form>
                         <!-- end of form -->
                    </div>
                    <!-- end of col-sm-12 -->
               </div>
               <!-- end of row -->
          </div>
          <!-- end of container-fluid -->
     </section>

     <!-- Session Status -->


     {{-- <form method="POST" action="{{ route('login') }}">
     @csrf

     <!-- Email Address -->
     <div>
          <x-input-label for="mobile" :value="__('messages.mobile')" />
          <x-text-input id="mobile" class="block mt-1 w-full" type="text" name="mobile" :value="old('mobile')" required autofocus autocomplete="mobile" />
          <x-input-error :messages="$errors->get('mobile')" class="mt-2" />
     </div>

     <!-- Password -->
     <div class="mt-4">
          <x-input-label for="password" :value="__('messages.password')" />

          <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />

          <x-input-error :messages="$errors->get('password')" class="mt-2" />
     </div>

     <!-- Remember Me -->
     <div class="block mt-4">
          <label for="remember_me" class="inline-flex items-center">
               <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
               <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('messages.remember_me') }}</span>
          </label>
     </div>

     <div class="flex items-center justify-end mt-4">
          @if (Route::has('password.request'))
          <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
               {{ __('messages.forgot_your_password') }}
          </a>
          @endif

          <x-primary-button class="ms-3">
               {{ __('messages.Log in') }}
          </x-primary-button>
     </div>
     </form> --}}


</x-auth-layout>
