<x-guest-layout>
{{-- Admin template responsive checkout form --}}
<div class="container-fluid py-4">
    <div class="row">
        {{-- Cart Summary --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="icofont icofont-shopping-cart me-2"></i>عناصر السلة ({{ $cartItems->count() }})</h5>
                </div>
                <div class="card-body p-0">
                    @forelse($cartItems as $item)
                    <div class="d-flex p-3 border-bottom">
                        <div class="flex-shrink-0">
                            <img src="{{ $item->product->media->first()?->filename ? asset('images/product/' . $item->product->media->first()->filename) : asset('logo.png') }}" 
                                 class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                            <p class="mb-2 text-muted small">{{ $item->product->code }}</p>
                            <div class="row align-items-center">
                                <div class="col-sm-4">
                                    <span class="fw-bold fs-6">{{ number_format($item->price, 2) }} $</span>
                                    @if($item->unit_type === 'wholesale')
                                    <small class="text-success">(جملة)</small>
                                    @else
                                    <small class="text-primary">(مفرق)</small>
                                    @endif
                                </div>
                                <div class="col-sm-4">
                                    <span class="badge bg-light text-dark">× {{ $item->quantity }}</span>
                                </div>
                                <div class="col-sm-4 text-end">
                                    <strong>{{ number_format($item->price * $item->quantity, 2) }} $</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="icofont icofont-ui-cart fs-1 text-muted mb-3"></i>
                        <h5>السلة فارغة</h5>
                        <a href="{{ route('products') }}" class="btn btn-primary">متابعة التسوق</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Checkout Form --}}
        <div class="col-lg-4">
            <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
                @csrf
                <div class="card shadow-sm h-100 sticky-top" style="top: 20px;">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="icofont icofont-money me-2"></i>إتمام الطلب</h5>
                    </div>
                    <div class="card-body">
                        {{-- Guest Info (show if guest) --}}
                        @if(!auth()->check())
                        <div class="mb-4">
                            <h6 class="text-primary mb-3"><i class="icofont icofont-user me-1"></i>معلومات العميل</h6>
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <input type="text" name="guest_name" class="form-control @error('guest_name') is-invalid @enderror" 
                                           placeholder="الاسم الكامل *" value="{{ old('guest_name') }}" required>
                                    @error('guest_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 mb-2">
                                    <input type="tel" name="guest_phone" class="form-control @error('guest_phone') is-invalid @enderror" 
                                           placeholder="رقم الهاتف *" value="{{ old('guest_phone') }}" required>
                                    @error('guest_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 mb-2">
                                    <input type="email" name="guest_email" class="form-control @error('guest_email') is-invalid @enderror" 
                                           placeholder="البريد الإلكتروني (اختياري)" value="{{ old('guest_email') }}">
                                    @error('guest_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Shipping --}}
                        <div class="mb-4">
                            <h6 class="text-primary mb-3"><i class="icofont icofont-location-pin me-1"></i>عنوان التسليم</h6>
                            <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" 
                                      rows="3" placeholder="عنوان التسليم الكامل *" required>{{ old('shipping_address') }}</textarea>
                            @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Payment Method --}}
                        <div class="mb-4">
                            <h6 class="text-primary mb-3"><i class="icofont icofont-credit-card me-1"></i>طريقة الدفع</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" 
                                       {{ old('payment_method', 'cash') == 'cash' ? 'checked' : '' }} required>
                                <label class="form-check-label d-flex align-items-center" for="cash">
                                    <i class="icofont icofont-cash text-success me-2 fs-5"></i>
                                    الدفع عند الاستلام
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="card"
                                       {{ old('payment_method') == 'card' ? 'checked' : '' }}>
                                <label class="form-check-label d-flex align-items-center" for="card">
                                    <i class="icofont icofont-credit-card text-primary me-2 fs-5"></i>
                                    بطاقة ائتمان / خصم
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="transfer" value="bank_transfer"
                                       {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}>
                                <label class="form-check-label d-flex align-items-center" for="transfer">
                                    <i class="icofont icofont-bank text-info me-2 fs-5"></i>
                                    تحويل بنكي
                                </label>
                            </div>
                            @error('payment_method') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Total --}}
                        <hr>
                        <div class="row text-center">
                            <div class="col-6">
                                <h6 class="text-muted">المجموع الفرعي:</h6>
                            </div>
                            <div class="col-6 text-end">
                                <h5 class="text-primary">{{ number_format($total, 2) }} $</h5>
                            </div>
                        </div>
                        @if(auth()->check())
                        <div class="alert alert-info small">
                            <i class="icofont icofont-user me-1"></i>
                            مرحباً <strong>{{ auth()->user()->name }}</strong> | 
                            <a href="{{ route('profile.edit') }}" class="small">تعديل المعلومات</a>
                        </div>
                        @endif

                        {{-- Notes --}}
                        <div class="mb-3">
                            <label class="form-label">ملاحظات إضافية (اختياري)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="طلبات خاصة أو ملاحظات...">{{ old('notes') }}</textarea>
                        </div>

                        {{-- Submit Button --}}
                        @error('error') 
                        <div class="alert alert-danger">{{ $message }}</div> 
                        @enderror
                        @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            <i class="icofont icofont-check-circled me-2"></i>
                            تأكيد الطلب ({{ number_format($total, 2) }} $)
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.payment-card { transition: transform 0.2s; }
.payment-card:hover { transform: translateY(-2px); }
@media (max-width: 768px) {
    .card { margin-bottom: 1rem; }
    .sticky-top { position: relative !important; top: 0 !important; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile responsive improvements
    if (window.innerWidth < 768) {
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', () => {
                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
    }
});
</script>
</x-guest-layout>

