<x-auth-layout>
    <section class="login-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <form method="POST" action="{{ route('password.store') }}" class="md-float-material form-material">
                        @csrf

                        <!-- Password Reset Token -->
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <!-- Email Address -->
                        <div class="form-group form-primary">
                            <x-input-label for="email" :value="__('البريد الإلكتروني')" class="text-right" />
                            <input class="form-control text-right" 
                                   id="email" 
                                   type="email" 
                                   name="email" 
                                   :value="old('email', $request->email)" 
                                   required 
                                   autofocus 
                                   autocomplete="username" 
                                   placeholder="أدخل بريدك الإلكتروني" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-right" />
                        </div>

                        <!-- Password -->
                        <div class="form-group form-primary mt-4">
                            <x-input-label for="password" :value="__('كلمة المرور الجديدة')" class="text-right" />
                            <input class="form-control text-right" 
                                   id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password" 
                                   placeholder="أدخل كلمة المرور الجديدة" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-right" />
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group form-primary mt-4">
                            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" class="text-right" />
                            <input class="form-control text-right" 
                                   id="password_confirmation" 
                                   type="password" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password" 
                                   placeholder="أعد إدخال كلمة المرور الجديدة" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-right" />
                        </div>

                        <div class="row m-t-30">
                            <div class="col-md-12">
                                <input type="submit" 
                                       value="إعادة تعيين كلمة المرور" 
                                       class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>