<x-auth-layout>
    <section class="login-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400 text-right" style="color: aliceblue;">
                        {{ __('شكرًا لتسجيلك! قبل البدء، هل يمكنك التحقق من عنوان بريدك الإلكتروني عن طريق النقر على الرابط الذي أرسلناه لك عبر البريد الإلكتروني للتو؟ إذا لم تستلم البريد الإلكتروني، سنرسل لك آخر بكل سرور.') }}
                    </div>

                    @if (session('status') == 'verification-link-sent')
                    <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400 text-right" style="color: aliceblue;">
                        {{ __('تم إرسال رابط تحقق جديد إلى عنوان البريد الإلكتروني الذي قدمته أثناء التسجيل.') }}
                    </div>
                    @endif

                    <div class="mt-4">
                        <div class="row">
                            <!-- إعادة إرسال رابط التحقق -->
                            <div class="col-md-6 mb-3">
                                <form method="POST" action="{{ route('verification.send') }}" class="md-float-material form-material">
                                    @csrf
                                    <input type="submit" 
                                           value="إعادة إرسال رابط التحقق" 
                                           class="btn btn-primary btn-md btn-block waves-effect waves-light text-center">
                                </form>
                            </div>

                            <!-- تسجيل الخروج -->
                            <div class="col-md-6 mb-3">
                                <form method="POST" action="{{ route('logout') }}" class="md-float-material form-material">
                                    @csrf
                                    <input type="submit" 
                                           value="تسجيل الخروج" 
                                           class="btn btn-outline-primary btn-md btn-block waves-effect waves-light text-center">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>