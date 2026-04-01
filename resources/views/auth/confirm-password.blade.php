<x-auth-layout>
    <section class="login-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400 text-right" style="color: aliceblue;">
                        {{ __('هذه منطقة آمنة من التطبيق. يرجى تأكيد كلمة المرور الخاصة بك قبل المتابعة.') }}
                    </div>

                    <form method="POST" action="{{ route('password.confirm') }}" class="md-float-material form-material">
                        @csrf

                        <!-- Password -->
                        <div class="form-group form-primary">
                            <x-input-label for="password" :value="__('كلمة المرور')" class="text-right" />
                            
                            <input class="form-control text-right" 
                                   id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password" 
                                   placeholder="أدخل كلمة المرور" />
                            
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-right" />
                        </div>

                        <div class="row m-t-30">
                            <div class="col-md-12">
                                <input type="submit" 
                                       value="تأكيد" 
                                       class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>
