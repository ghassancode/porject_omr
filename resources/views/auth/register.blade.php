<x-auth-layout>
    <section class="login-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5"> <!-- حجم أصغر للعمود -->
                    <form method="POST" action="{{ route('register') }}" class="md-float-material form-material">
                        @csrf

                        <div class="auth-box card">
                            <div class="card-body p-4"> <!-- padding أصغر -->
                                <div class="text-center mb-4">
                                    <h4 class="text-primary">تسجيل مستخدم جديد</h4> <!-- عنوان أصغر -->
                                </div>

                                <div class="row g-3"> <!-- استخدام grid system مع gaps -->

                                    <!-- الاسم -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <x-input-label for="name" :value="__('messages.Name')" class="form-label small" />
                                            <input class="form-control form-control-sm" 
                                                   placeholder="الاسم" 
                                                   id="name" 
                                                   type="text" 
                                                   name="name" 
                                                   :value="old('name')" 
                                                   required 
                                                   autofocus 
                                                   autocomplete="name" />
                                            <x-input-error :messages="$errors->get('name')" class="mt-1 small" />
                                        </div>
                                    </div>

                                    <!-- اسم المحل -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <x-input-label for="name_market" :value="__('messages.Name Market')" class="form-label small" />
                                            <input class="form-control form-control-sm" 
                                                   placeholder="اسم المحل" 
                                                   id="name_market" 
                                                   type="text" 
                                                   name="name_market" 
                                                   :value="old('name_market')" 
                                                   required 
                                                   autocomplete="name market" />
                                            <x-input-error :messages="$errors->get('name_market')" class="mt-1 small" />
                                        </div>
                                    </div>

                                    <!-- الجوال -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <x-input-label for="mobile" :value="__('messages.Mobile')" class="form-label small" />
                                            <input class="form-control form-control-sm" 
                                                   placeholder="رقم الجوال" 
                                                   id="mobile" 
                                                   type="text" 
                                                   name="mobile" 
                                                   :value="old('mobile')" 
                                                   required 
                                                   autocomplete="mobile" />
                                            <x-input-error :messages="$errors->get('mobile')" class="mt-1 small" />
                                        </div>
                                    </div>

                                    <!-- العنوان -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <x-input-label for="address" :value="__('messages.address')" class="form-label small" />
                                            <input class="form-control form-control-sm" 
                                                   placeholder="العنوان" 
                                                   id="address" 
                                                   type="text" 
                                                   name="address" 
                                                   :value="old('address')" 
                                                   required 
                                                   autocomplete="address" />
                                            <x-input-error :messages="$errors->get('address')" class="mt-1 small" />
                                        </div>
                                    </div>

                                    <!-- كلمة المرور -->
                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <x-input-label for="password" :value="__('messages.Password')" class="form-label small" />
                                            <input class="form-control form-control-sm" 
                                                   placeholder="كلمة المرور" 
                                                   id="password" 
                                                   type="password" 
                                                   name="password" 
                                                   required 
                                                   autocomplete="new-password" />
                                            <x-input-error :messages="$errors->get('password')" class="mt-1 small" />
                                        </div>
                                    </div>

                                    <!-- تأكيد كلمة المرور -->
                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <x-input-label for="password_confirmation" :value="__('messages.Confirm Password')" class="form-label small" />
                                            <input class="form-control form-control-sm" 
                                                   placeholder="تأكيد كلمة المرور" 
                                                   id="password_confirmation" 
                                                   type="password" 
                                                   name="password_confirmation" 
                                                   required 
                                                   autocomplete="new-password" />
                                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 small" />
                                        </div>
                                    </div>

                                    <!-- البريد الإلكتروني -->
                                    <div class="col-12">
                                        <div class="form-group">
                                            <x-input-label for="email" :value="__('messages.Email')" class="form-label small" />
                                            <input class="form-control form-control-sm" 
                                                   placeholder="البريد الإلكتروني" 
                                                   id="email" 
                                                   type="email" 
                                                   name="email" 
                                                   :value="old('email')" 
                                                   autocomplete="username" />
                                            <x-input-error :messages="$errors->get('email')" class="mt-1 small" />
                                        </div>
                                    </div>

                                    <!-- الروابط والأزرار -->
                                    <div class="col-12 mt-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a class="text-decoration-none small" 
                                               href="{{ route('login') }}">
                                                {{ __('messages.Already registered?') }}
                                            </a>
                                            
                                            <button type="submit" 
                                                    class="btn btn-primary btn-sm">
                                                تسجيل مستخدم
                                            </button>
                                        </div>
                                    </div>

                                </div> <!-- نهاية row -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>