<x-auth-layout>
    <section class="login-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400 text-right" style="color: aliceblue;">
                        {{ __('نسيت كلمة المرور؟ لا مشكلة. فقط أخبرنا بعنوان بريدك الإلكتروني وسنرسل لك رابط إعادة تعيين كلمة المرور عبر البريد الإلكتروني الذي سيسمح لك باختيار كلمة مرور جديدة.') }}
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4 text-right" :status="session('status')" />

                    <form method="POST" action="{{ route('password.email') }}" class="md-float-material form-material">
                        @csrf

                        <!-- Email Address -->
                        <div class="form-group form-primary">
                            <x-input-label style="color: aliceblue;" for="email" :value="__('البريد الإلكتروني')" class="text-right" />
                            <input class="form-control text-right" 
                                   id="email" 
                                   type="email" 
                                   name="email" 
                                   :value="old('email')" 
                                   required 
                                   autofocus 
                                   placeholder="أدخل بريدك الإلكتروني" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-right" />
                        </div>

                        <div class="row m-t-30">
                            <div class="col-md-12">
                                <input type="submit" 
                                       value="إرسال رابط إعادة تعيين كلمة المرور" 
                                       class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>