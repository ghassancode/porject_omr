{{-- resources/views/admin/users/show.blade.php --}}
<x-app-layout>

     @section('title', 'عرض المستخدم - ' . $user->name)


     <!-- Main-body start -->
     <div class="main-body">
          <div class="page-wrapper">
               <!-- Page-header start -->
               <div class="page-header">
                    <div class="row align-items-end">
                         <div class="col-lg-8">
                              <div class="page-header-title">
                                   <div class="d-inline">
                                        <h4>معلومات الحساب</h4>
                                        {{-- <span>lorem ipsum dolor sit amet, consectetur adipisicing elit</span> --}}
                                   </div>
                              </div>
                         </div>
                         <div class="col-lg-4">
                              <div class="page-header-breadcrumb">
                                   <ul class="breadcrumb-title">
                                        <li class="breadcrumb-item">
                                             <a href="{{ route('dashboard') }}"> <i class="feather icon-home p-1"></i> </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">لوحة التحكم</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">المستخدمين</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="#">عرض المستخدم</a>
                                        </li>
                                   </ul>
                              </div>
                         </div>
                    </div>
               </div>
               <!-- Page-header end -->


               <!-- Page body start -->
               <div class="page-body">
                    <div class="row">
                         <div class="col-sm-12">
                              <div class="card">
                                   <div class="card-header">
                                        <h3 class="card-title">معلومات المستخدم</h3>
                                   </div>
                                   <div class="card-body">
                                        <table class="table table-bordered">
                                             <tr>
                                                  <th>ID</th>
                                                  <td>{{ $user->id }}</td>
                                             </tr>
                                             <tr>
                                                  <th>الاسم</th>
                                                  <td>{{ $user->name }}</td>
                                             </tr>
                                             <tr>
                                                  <th>البريد الإلكتروني</th>
                                                  <td>{{ $user->email }}</td>
                                             </tr>
                                             <tr>
                                                  <th>الجوال</th>
                                                  <td>{{ $user->mobile }}</td>
                                             </tr>
                                             <tr>
                                                  <th>اسم المتجر</th>
                                                  <td>{{ $user->name_market }}</td>
                                             </tr>
                                             <tr>
                                                  <th>العنوان</th>
                                                  <td>{{ $user->address }}</td>
                                             </tr>
                                             <tr>
                                                  <th>الدور</th>
                                                  <td>
                                                       @switch($user->role)
                                                       @case('admin')
                                                       <span class="badge badge-danger">مسؤول</span>
                                                       @break
                                                       @case('editor')
                                                       <span class="badge badge-warning">محرر</span>
                                                       @break
                                                       @default
                                                       <span class="badge badge-success">مستخدم عادي</span>
                                                       @endswitch
                                                  </td>
                                             </tr>
                                             <tr>
                                                  <th>الحالة</th>
                                                  <td>
                                                       @if($user->email_verified_at)
                                                       <span class="badge badge-success">مفعل</span>
                                                       @else
                                                       <span class="badge badge-secondary">غير مفعل</span>
                                                       @endif
                                                  </td>
                                             </tr>
                                              <tr>
                                                   <th>تاريخ التسجيل</th>
                                                   <td>{{ $user->created_at->format('Y-m-d H:i:s') }}</td>
                                              </tr>
                                              <tr>
                                                   <th>عدد مرات تسجيل الدخول</th>
                                                   <td>
                                                        <span class="badge badge-info">{{ $user->login_count ?? 0 }}</span>
                                                   </td>
                                              </tr>
                                              <tr>
                                                   <th>آخر تسجيل دخول</th>
                                                   <td>
                                                        @if($user->last_login_at)
                                                            {{ $user->last_login_at->format('Y-m-d H:i:s') }}
                                                        @else
                                                            <span class="text-muted">لم يسجل دخول بعد</span>
                                                        @endif
                                                   </td>
                                              </tr>
                                         </table>
                                   </div>
                                   <div class="card-footer">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                                             <i class="icofont icofont-edit"></i> تعديل البيانات
                                        </a>
                                        <a href="{{ route('admin.users.edit-password', $user) }}" class="btn btn-warning">
                                             <i class="icofont icofont-key"></i> تغيير كلمة المرور
                                        </a>
                                   </div>
                              </div>
                         </div>

                         <div class="col-md-8">
                              <!-- إحصاءات -->
                              <div class="row">
                                   <div class="col-md-6">
                                        <div class="info-box">
                                             <span class="info-box-icon bg-primary"><i class="icofont icofont-shopping-cart"></i></span>
                                             <div class="info-box-content">
                                                  <span class="info-box-text">سلات التسوق</span>
                                                  <span class="info-box-number">{{ $user->carts_count ?? 0 }}</span>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="col-md-6">
                                        <div class="info-box">
                                             <span class="info-box-icon bg-success"><i class="icofont icofont-space-shuttle"></i></span>
                                             <div class="info-box-content">
                                                  <span class="info-box-text">الطلبات</span>
                                                  <span class="info-box-number">{{ $user->orders_count ?? 0 }}</span>
                                             </div>
                                        </div>
                                   </div>
                              </div>

                              <!-- آخر الطلبات -->
                              <div class="card">
                                   <div class="card-header">
                                        <h3 class="card-title">آخر الطلبات</h3>
                                   </div>
                                   <div class="card-body">
                                        @if($user->orders->count() > 0)
                                        <div class="table-responsive">
                                             <table class="table table-hover">
                                                  <thead>
                                                       <tr>
                                                            <th>رقم الطلب</th>
                                                            <th>المجموع</th>
                                                            <th>الحالة</th>
                                                            <th>تاريخ الطلب</th>
                                                       </tr>
                                                  </thead>
                                                  <tbody>
                                                       @foreach($user->orders as $order)
                                                       <tr>
                                                            <td>
                                                                 <a href="{{ route('admin.orders.show', $order) }}">
                                                                      {{ $order->order_number }}
                                                                 </a>
                                                            </td>
                                                            <td>{{ number_format($order->total, 2) }} ر.س</td>
                                                            <td>
                                                                 <span class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                                                                      {{ $order->status }}
                                                                 </span>
                                                            </td>
                                                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                                       </tr>
                                                       @endforeach
                                                  </tbody>
                                             </table>
                                        </div>
                                        @else
                                        <p class="text-center text-muted">لا توجد طلبات</p>
                                        @endif
                                   </div>
                                   @if($user->orders_count > 5)
                                   <div class="card-footer">
                                        <a href="{{ route('admin.orders.index', ['user' => $user->id]) }}" class="btn btn-sm btn-primary">
                                             عرض جميع الطلبات
                                        </a>
                                   </div>
                                   @endif
                              </div>
                         </div>
                    </div>

               </div>
          </div>
     </div>
     <!-- Page body end -->
     </div>
     </div>
     <!-- Main-body end -->
     <div id="styleSelector">

     </div>

     @section('script')
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>
     @endsection
</x-app-layout>
