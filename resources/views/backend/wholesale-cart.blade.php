<x-app-layout>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">سلة الجملة</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card wholesale-cart-card">
                <div class="card-body">
                    <h5 class="card-title mb-4">
                        <i class="icofont icofont-shopping-basket me-2 text-warning"></i>
                        سلة مشتريات الجملة
                        <span class="badge bg-warning ms-2">{{ $cartItems->count() }} منتج</span>
                    </h5>

                    @if($cartItems->isEmpty())
                    <div class="text-center py-5">
                        <i class="icofont icofont-cart fs-1 text-muted mb-3"></i>
                        <h5>سلة الجملة فارغة</h5>
                        <p class="text-muted">انتقل للمنتجات لإضافة طلب جملة</p>
                        <a href="{{ route('product.home') }}" class="btn btn-warning">
                            <i class="icofont icofont-shopping-cart me-2"></i>طلب جملة
                        </a>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-wholesale">
                            <thead class="table-dark">
                                <tr>
                                    <th>المنتج</th>
                                    <th>الكود</th>
                                    <th>سعر الجملة</th>
                                    <th>الباقة</th>
                                    <th>الكمية</th>
                                    <th>الإجمالي</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item->product->media->first()?->filename ? asset('images/product/' . $item->product->media->first()->filename) : asset('logo.png') }}" 
                                                 class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            <div>
                                                <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                <small class="text-muted">متوفر: {{ $item->product->stock_quantity }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code>{{ $item->product->code }}</code></td>
                                    <td><strong>{{ number_format($item->price_per_unit, 2) }} $</strong></td>
                                    <td>{{ $item->product->package_quantity }} {{ $item->product->package_unit }}</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width: 120px;">
                                            <button class="btn btn-outline-secondary" onclick="updateQuantity({{ $item->id }}, -1)">-</button>
                                            <input type="number" class="form-control text-center" value="{{ $item->quantity }}" min="1" readonly>
                                            <button class="btn btn-outline-secondary" onclick="updateQuantity({{ $item->id }}, 1)">+</button>
                                        </div>
                                    </td>
                                    <td><strong class="text-success">{{ number_format($item->total_price, 2) }} $</strong></td>
                                    <td>
                                        <form method="POST" action="{{ route('client.cart.remove') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('حذف من السلة؟')">
                                                <i class="icofont icofont-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">الإجمالي: <span id="total-amount">{{ number_format($totalAmount, 2) }} $</span></h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('client.checkout.index') }}" class="btn btn-success btn-lg px-4">
                                <i class="icofont icofont-check-circled me-2"></i>
                                إتمام طلب الجملة
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateQuantity(itemId, change) {
    fetch(`/dashboard/cart/update`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            item_id: itemId,
            quantity: change
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>

<style>
.table-wholesale th { font-weight: 600; }
.wholesale-cart-card { border: 2px solid #ffc107; }
@media (max-width: 768px) { 
    .table-responsive { font-size: 0.875rem; }
}
</style>
</x-app-layout>

