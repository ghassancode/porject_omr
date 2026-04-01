<x-app-layout>
    @php
        $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;
    @endphp
    <style>
        .order-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .order-card .card-header {
            background: linear-gradient(135deg, #404E67 0%, #5a6b84 100%);
            color: white;
            padding: 15px 20px;
            border: none;
        }
        .order-table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #404E67;
            color: #404E67;
            font-weight: 600;
            padding: 15px;
            text-align: center;
        }
        .order-table tbody td {
            padding: 15px;
            vertical-align: middle;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        .order-table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .order-number {
            color: #404E67;
            font-weight: 700;
            font-size: 14px;
        }
        .order-total {
            color: #28a745;
            font-weight: 700;
            font-size: 16px;
        }
        .order-total small {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            margin-top: 4px;
        }
        .order-date {
            color: #6c757d;
            font-size: 13px;
        }
        .badge-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-details {
            background-color: #404E67;
            border-color: #404E67;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-details:hover {
            background-color: #5a6b84;
            border-color: #5a6b84;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(64, 78, 103, 0.3);
        }
        .payment-icon {
            font-size: 18px;
            margin-left: 8px;
            color: #404E67;
        }
        .empty-state {
            padding: 60px 20px;
        }
        .empty-state i {
            font-size: 80px;
            color: #dee2e6;
        }

        /* Responsive - Card Style */
        @media (max-width: 768px) {
            .page-header, .page-body {
                padding-left: 5px;
                padding-right: 5px;
            }
            .card {
                margin-bottom: 10px;
            }
            .order-item {
                border: 1px solid #dee2e6;
                border-radius: 8px;
                padding: 12px;
                margin-bottom: 10px;
                background: #fff;
            }
            .order-item-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px solid #eee;
            }
            .order-item-body {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                font-size: 13px;
            }
            .order-item-body div {
                display: flex;
                flex-direction: column;
            }
            .order-item-body label {
                color: #6c757d;
                font-size: 11px;
                margin-bottom: 2px;
            }
            .order-item-footer {
                margin-top: 10px;
                padding-top: 10px;
                border-top: 1px solid #eee;
                text-align: center;
            }
            .badge-status {
                font-size: 11px;
                padding: 5px 10px;
            }
        }
    </style>

    <div class="main-body">
        <div class="page-wrapper">
            <div class="page-header">
                <div class="row align-items-end">
                    <div class="col-lg-8">
                        <div class="page-header-title">
                            <div class="d-inline">
                                <h4>أرشيف الطلبات</h4>
                                <span>جميع طلباتك السابقة</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="page-header-breadcrumb">
                            <ul class="breadcrumb-title">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}"> <i class="feather icon-home"></i></a>
                                </li>
                                <li class="breadcrumb-item"><a href="#!">أرشيف الطلبات</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card order-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="icofont icofont-shopping-bag me-2"></i>
                                    قائمة الطلبات
                                </h5>
                                <span class="badge badge-light" style="font-size: 14px;">
                                    {{ $orders->count() }} طلب
                                </span>
                            </div>
                            <div class="card-block p-0">
                                @if($orders->isEmpty())
                                    <div class="empty-state text-center">
                                        <i class="icofont icofont-shopping-cart"></i>
                                        <h4 class="mt-4 text-muted">لا توجد طلبات سابقة</h4>
                                        <p class="text-muted">ابدأ التسوق الآن للحصول على أول طلب لك</p>
                                        <a href="{{ route('product.home') }}" class="btn btn-details mt-3">
                                            <i class="icofont icofont-shopping-cart me-2"></i>تسوق الآن
                                        </a>
                                    </div>
                                @else
                                    <div class="table-responsive d-none d-md-block">
                                        <table class="table order-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 20%;">
                                                        <i class="icofont icofont-numbered"></i> رقم الطلب
                                                    </th>
                                                    <th style="width: 15%;">
                                                        <i class="icofont icofont-calendar"></i> التاريخ
                                                    </th>
                                                    <th style="width: 15%;">
                                                        <i class="icofont icofont-status"></i> الحالة
                                                    </th>
                                                    <th style="width: 20%;">
                                                        <i class="icofont icofont-price-tag"></i> المجموع
                                                    </th>
                                                    <th style="width: 20%;">
                                                        <i class="icofont icofont-credit-card"></i> طريقة الدفع
                                                    </th>
                                                    <th style="width: 10%;">
                                                        <i class="icofont icofont-settings"></i> العمليات
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($orders as $order)
                                                    @php
                                                        $paymentCurrency = $order->payment_currency ?? 'syp';
                                                        $displayTotal = $paymentCurrency === 'usd' ? number_format($order->total, 2) . ' $' : number_format($order->total * $usdRate, 0) . ' ل.س';
                                                        $secondaryTotal = $paymentCurrency === 'usd' ? number_format($order->total * $usdRate, 0) . ' ل.س' : number_format($order->total, 2) . ' $';
                                                        $paymentMethodLabel = $order->payment_method == 'cash' ? 'دفع عند الاستلام' : ($order->payment_method == 'bank_transfer' ? 'تحويل بنكي' : 'بطاقة ائتمان');
                                                        $paymentCurrencyLabel = $paymentCurrency === 'usd' ? 'دولار' : 'ليرة سورية';
                                                    @endphp
                                                    <tr>
                                                        <td data-label="رقم الطلب">
                                                            <span class="order-number">
                                                                <i class="icofont icofont-book-mark text-muted me-1"></i>
                                                                {{ $order->order_number }}
                                                            </span>
                                                        </td>
                                                        <td data-label="التاريخ">
                                                            <span class="order-date">
                                                                <i class="icofont icofont-calendar fs-5 me-1"></i>
                                                                {{ $order->created_at->format('Y/m/d') }}
                                                            </span>
                                                        </td>
                                                        <td data-label="الحالة">
                                                            @switch($order->status)
                                                                @case('pending')
                                                                    <span class="badge badge-status badge-warning">
                                                                        <i class="icofont icofont-time"></i> قيد الانتظار
                                                                    </span>
                                                                    @break
                                                                @case('confirmed')
                                                                    <span class="badge badge-status badge-info">
                                                                        <i class="icofont icofont-check"></i> تم التأكيد
                                                                    </span>
                                                                    @break
                                                                @case('shipped')
                                                                    <span class="badge badge-status badge-primary">
                                                                        <i class="icofont icofont-truck"></i> تم الشحن
                                                                    </span>
                                                                    @break
                                                                @case('delivered')
                                                                    <span class="badge badge-status badge-success">
                                                                        <i class="icofont icofont-check-circled"></i> تم التسليم
                                                                    </span>
                                                                    @break
                                                                @case('cancelled')
                                                                    <span class="badge badge-status badge-danger">
                                                                        <i class="icofont icofont-close"></i> ملغي
                                                                    </span>
                                                                    @break
                                                                @default
                                                                    <span class="badge badge-status badge-secondary">{{ $order->status }}</span>
                                                            @endswitch
                                                        </td>
                                                        <td data-label="المجموع">
                                                            <span class="order-total">
                                                                <i class="icofont icofont-money"></i>
                                                                {{ $displayTotal }}
                                                                <small>{{ $secondaryTotal }}</small>
                                                            </span>
                                                        </td>
                                                        <td data-label="طريقة الدفع">
                                                            @switch($order->payment_method)
                                                                @case('cash')
                                                                    <span>
                                                                        <i class="payment-icon icofont-cash-on-delivery"></i>
                                                                        <span style="font-size: 13px;">{{ $paymentMethodLabel }}</span>
                                                                        <small class="d-block text-muted mt-1">العملة: {{ $paymentCurrencyLabel }}</small>
                                                                    </span>
                                                                    @break
                                                                @case('bank_transfer')
                                                                    <span>
                                                                        <i class="payment-icon icofont-bank"></i>
                                                                        <span style="font-size: 13px;">{{ $paymentMethodLabel }}</span>
                                                                        <small class="d-block text-muted mt-1">العملة: {{ $paymentCurrencyLabel }}</small>
                                                                    </span>
                                                                    @break
                                                                @case('card')
                                                                    <span>
                                                                        <i class="payment-icon icofont-credit-card"></i>
                                                                        <span style="font-size: 13px;">{{ $paymentMethodLabel }}</span>
                                                                        <small class="d-block text-muted mt-1">العملة: {{ $paymentCurrencyLabel }}</small>
                                                                    </span>
                                                                    @break
                                                                @default
                                                                    <span>{{ $order->payment_method }}</span>
                                                                    <small class="d-block text-muted mt-1">العملة: {{ $paymentCurrencyLabel }}</small>
                                                            @endswitch
                                                        </td>
                                                        <td data-label="العمليات">
                                                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-details text-white btn-sm">
                                                                <i class="icofont icofont-eye"></i> التفاصيل
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Mobile Cards -->
                                    <div class="d-md-none p-2">
                                        @foreach($orders as $order)
                                            @php
                                                $paymentCurrency = $order->payment_currency ?? 'syp';
                                                $displayTotal = $paymentCurrency === 'usd' ? number_format($order->total, 2) . ' $' : number_format($order->total * $usdRate, 0) . ' ل.س';
                                                $secondaryTotal = $paymentCurrency === 'usd' ? number_format($order->total * $usdRate, 0) . ' ل.س' : number_format($order->total, 2) . ' $';
                                                $paymentMethodLabel = $order->payment_method == 'cash' ? 'دفع عند الاستلام' : ($order->payment_method == 'bank_transfer' ? 'تحويل بنكي' : 'بطاقة ائتمان');
                                                $paymentCurrencyLabel = $paymentCurrency === 'usd' ? 'دولار' : 'ليرة سورية';
                                            @endphp
                                            <div class="order-item">
                                                <div class="order-item-header">
                                                    <strong class="text-primary">{{ $order->order_number }}</strong>
                                                    @switch($order->status)
                                                        @case('pending')
                                                            <span class="badge badge-status badge-warning">قيد الانتظار</span>
                                                            @break
                                                        @case('confirmed')
                                                            <span class="badge badge-status badge-info">تم التأكيد</span>
                                                            @break
                                                        @case('shipped')
                                                            <span class="badge badge-status badge-primary">تم الشحن</span>
                                                            @break
                                                        @case('delivered')
                                                            <span class="badge badge-status badge-success">تم التسليم</span>
                                                            @break
                                                        @case('cancelled')
                                                            <span class="badge badge-status badge-danger">ملغي</span>
                                                            @break
                                                        @default
                                                            <span class="badge badge-status badge-secondary">{{ $order->status }}</span>
                                                    @endswitch
                                                </div>
                                                <div class="order-item-body">
                                                    <div>
                                                        <label>التاريخ</label>
                                                        <span>{{ $order->created_at->format('Y/m/d') }}</span>
                                                    </div>
                                                    <div>
                                                        <label>المجموع</label>
                                                        <span class="text-success fw-bold">{{ $displayTotal }}</span>
                                                        <small class="text-muted">{{ $secondaryTotal }}</small>
                                                    </div>
                                                    <div>
                                                        <label>الدفع</label>
                                                        <span>{{ $paymentMethodLabel }}</span>
                                                        <small class="text-muted d-block">العملة: {{ $paymentCurrencyLabel }}</small>
                                                    </div>
                                                    <div>
                                                        <label>عدد المنتجات</label>
                                                        <span>{{ $order->items->count() }}</span>
                                                    </div>
                                                </div>
                                                <div class="order-item-footer">
                                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-details text-white btn-sm">
                                                        <i class="icofont icofont-eye"></i> التفاصيل
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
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
@endsection
</x-app-layout>
