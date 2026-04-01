<x-app-layout>
    @php
        $isAdmin = auth()->user() && in_array(auth()->user()->role, ['admin', 'editor']);
        $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;
        $paymentCurrencyLabel = ($order->payment_currency ?? 'syp') === 'usd' ? 'دولار أمريكي' : 'ليرة سورية';
        $paymentMethodLabel = match($order->payment_method) {
            'cash' => 'الدفع عند الاستلام',
            'bank_transfer' => 'تحويل بنكي',
            'card' => 'بطاقة ائتمان',
            default => $order->payment_method,
        };
    @endphp
    <style>
        .order-items-card,
        .order-summary-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        .order-table thead th {
            background: #f8fafc;
            color: #334155;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
            text-align: center;
            vertical-align: middle;
        }

        .order-table tbody td {
            vertical-align: middle;
            border-color: #eef2f7;
            text-align: center;
        }

        .order-table {
            table-layout: fixed;
            width: 100%;
        }

        .order-table th:nth-child(1),
        .order-table td:nth-child(1) {
            width: 24%;
        }

        .order-table th:nth-child(2),
        .order-table td:nth-child(2) {
            width: 16%;
        }

        .order-table th:nth-child(3),
        .order-table td:nth-child(3) {
            width: 12%;
        }

        .order-table th:nth-child(4),
        .order-table td:nth-child(4) {
            width: 10%;
        }

        .order-table th:nth-child(5),
        .order-table td:nth-child(5),
        .order-table th:nth-child(6),
        .order-table td:nth-child(6) {
            width: 19%;
        }

        .product-name {
            font-weight: 700;
            color: #0f172a;
            white-space: normal;
            word-break: break-word;
        }

        .money-stack strong {
            display: block;
            color: #0f172a;
            font-size: 0.95rem;
        }

        .money-stack small {
            color: #64748b;
            font-size: 0.78rem;
        }

        .summary-value {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 14px;
        }

        .summary-total {
            background: linear-gradient(135deg, #404E67 0%, #5a6b84 100%);
            color: #fff;
            border-radius: 16px;
            padding: 16px;
        }

        .summary-total .usd {
            color: #bbf7d0;
        }

        .order-success-toast {
            display: none;
        }

        @media (max-width: 768px) {
            .page-header {
                display: none;
            }

            .page-body {
                padding-top: 0;
                padding-bottom: 110px;
            }

            .order-items-card,
            .order-summary-card {
                border-radius: 16px;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            }

            .order-items-card .card-header,
            .order-summary-card .card-header {
                padding: 14px 16px;
            }

            .order-table,
            .order-table tbody,
            .order-table tr,
            .order-table td {
                display: block;
                width: 100% !important;
            }

            .order-table thead {
                display: none;
            }

            .order-table tbody tr {
                padding: 14px;
                border-bottom: 1px solid #e2e8f0;
                background: #fff;
            }

            .order-table tbody tr:last-child {
                border-bottom: 0;
            }

            .order-table tbody td {
                text-align: right;
                border: 0;
                padding: 8px 0;
            }

            .order-table tbody td::before {
                content: attr(data-label);
                display: block;
                color: #64748b;
                font-size: 0.76rem;
                font-weight: 700;
                margin-bottom: 4px;
            }

            .product-name {
                font-size: 0.96rem;
            }

            .money-stack strong {
                font-size: 0.9rem;
            }

            .summary-value,
            .summary-total {
                padding: 12px;
            }

            .order-success-toast {
                display: none;
                position: fixed;
                left: 12px;
                right: 12px;
                top: 16px;
                z-index: 1080;
                border-radius: 18px;
                padding: 14px 16px;
                color: #fff;
                background: linear-gradient(135deg, #10b981, #059669);
                box-shadow: 0 18px 35px rgba(5, 150, 105, 0.28);
            }

            .order-success-toast.show {
                display: block;
            }
        }
    </style>
    <div class="main-body">
        <div class="page-wrapper">
            @if(session('success'))
                <div class="order-success-toast" id="order-success-toast">
                    <div class="d-flex align-items-start gap-2">
                        <i class="icofont icofont-check-circled" style="font-size: 1.3rem;"></i>
                        <div>
                            <div class="fw-bold">تم استلام طلبك</div>
                            <div>{{ session('success') }}</div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="page-header">
                <div class="row align-items-end">
                    <div class="col-lg-8">
                        <div class="page-header-title">
                            <div class="d-inline">
                                <h4>تفاصيل الطلب</h4>
                                <span>رقم الطلب: {{ $order->order_number }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="page-header-breadcrumb">
                            <ul class="breadcrumb-title">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}"> <i class="feather icon-home"></i></a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('client.checkout.index') }}">الطلبات</a></li>
                                <li class="breadcrumb-item"><a href="#!">تفاصيل الطلب</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-body">
                <div class="row">
                    <div class="col-xl-8">
                        <div class="card order-items-card">
                            <div class="card-header">
                                <h5>عناصر الطلب</h5>
                            </div>
                            <div class="card-block p-0">
                                <div class="table-responsive">
                                    <table class="table order-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>المنتج</th>
                                                <th>الرمز</th>
                                                <th>النوع</th>
                                                <th>الكمية</th>
                                                <th>السعر</th>
                                                <th>الإجمالي</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->items as $item)
                                                <tr>
                                                    <td data-label="المنتج">
                                                        <div class="product-name">{{ $item->product_name }}</div>
                                                    </td>
                                                    <td data-label="الرمز"><span class="badge badge-light">{{ $item->product_code }}</span></td>
                                                    <td data-label="النوع">
                                                        <span class="badge badge-{{ $item->unit_type === 'wholesale' ? 'success' : 'info' }}">
                                                            {{ $item->unit_type === 'wholesale' ? 'جملة' : 'مفرق' }}
                                                        </span>
                                                    </td>
                                                    <td data-label="الكمية">{{ $item->quantity }}</td>
                                                    <td data-label="السعر">
                                                        <div class="money-stack">
                                                            <strong>{{ number_format($item->price_per_unit * $usdRate, 0) }} ل.س</strong>
                                                            <small>{{ number_format($item->price_per_unit, 2) }} $</small>
                                                        </div>
                                                    </td>
                                                    <td data-label="الإجمالي">
                                                        <div class="money-stack">
                                                            <strong>{{ number_format($item->total_price * $usdRate, 0) }} ل.س</strong>
                                                            <small>{{ number_format($item->total_price, 2) }} $</small>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="card order-summary-card">
                            <div class="card-header">
                                <h5>ملخص الطلب</h5>
                            </div>
                            <div class="card-block">
                                <div class="mb-3">
                                    <strong>حالة الطلب:</strong>
                                    @if($isAdmin)
                                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>تم التأكيد</option>
                                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                            </select>
                                        </form>
                                    @else
                                        <div class="summary-value mt-2"><span class="badge badge-pill badge-primary">{{ ucfirst($order->status) }}</span></div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <strong>طريقة الدفع:</strong> 
                                    @if($isAdmin)
                                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="payment_method" class="form-control form-control-sm" onchange="this.form.submit()">
                                                <option value="cash" {{ $order->payment_method == 'cash' ? 'selected' : '' }}>دفع عند الاستلام</option>
                                                <option value="bank_transfer" {{ $order->payment_method == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                                                <option value="card" {{ $order->payment_method == 'card' ? 'selected' : '' }}>بطاقة ائتمان</option>
                                            </select>
                                        </form>
                                        <div class="summary-value mt-2">العملة المختارة: {{ $paymentCurrencyLabel }}</div>
                                    @else
                                        <div class="summary-value mt-2">{{ $paymentMethodLabel }} - {{ $paymentCurrencyLabel }}</div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <strong>حالة الدفع:</strong>
                                    @if($isAdmin)
                                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="payment_status" class="form-control form-control-sm" onchange="this.form.submit()">
                                                <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>معلق</option>
                                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>مدفوع</option>
                                                <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>فشل</option>
                                            </select>
                                        </form>
                                    @else
                                        <div class="summary-value mt-2">{{ ucfirst($order->payment_status) }}</div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <strong>العنوان:</strong>
                                    <div class="summary-value mt-2">{{ $order->shipping_address }}</div>
                                </div>
                                <div class="mb-3">
                                    <strong>المجموع:</strong>
                                    <div class="summary-total mt-2">
                                        <div class="fs-4 fw-bold mb-1">{{ number_format($order->total * $usdRate, 0) }} ل.س</div>
                                        <div class="usd fw-bold">{{ number_format($order->total, 2) }} $</div>
                                    </div>
                                </div>
                                <a href="{{ route('client.orders.index') }}" class="btn btn-secondary w-100">
                                    <i class="icofont icofont-shopping-cart me-2"></i>العودة إلى عربة التسوق
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-mobile-bottom-nav />
    @section('script')
<script src="{{ asset('assets/admin/files/assets/js/pcoded.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/jquery.mCustomScrollbar.concat.min.js') }}"></script>
     <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toast = document.getElementById('order-success-toast');
            if (!toast) return;

            setTimeout(function () {
                toast.classList.add('show');
            }, 120);

            setTimeout(function () {
                toast.classList.remove('show');
            }, 5000);
        });
     </script>
@endsection
</x-app-layout>
