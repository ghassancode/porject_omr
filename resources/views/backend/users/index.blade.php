{{-- resources/views/admin/users/index.blade.php --}}
<x-app-layout>

     @section('title', 'إدارة المستخدمين')

     @section('styles')

     @endsection

     <!-- Main-body start -->
     <div class="main-body">
          <div class="page-wrapper">
               <!-- Page-header start -->
               <div class="page-header">
                    <div class="row align-items-end">
                         <div class="col-lg-8">
                              <div class="page-header-title">
                                   <div class="d-inline">
                                        <h4>المستخدمين</h4>
                                   </div>
                              </div>
                         </div>
                         <div class="col-lg-4">
                              <div class="page-header-breadcrumb">
                                   <ul class="breadcrumb-title">
                                        <li class="breadcrumb-item">
                                             <a href="{{ route('dashboard') }}"> <i class="feather icon-home p-1"></i> </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">لوحة التحكم</a></li>
                                        <li class="breadcrumb-item"><a href="#">إدارة المستخدمين</a></li>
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
                                   <div class="card-header d-flex justify-content-between align-items-center">
                                        <h3 class="card-title">قائمة المستخدمين</h3>
                                        <div class="card-tools">
                                             <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                                  <i class="icofont icofont-plus-circle"></i> إضافة مستخدم جديد
                                             </a>
                                             <a href="{{ route('admin.users.export') }}" class="btn btn-secondary">
                                                  <i class="icofont icofont-download-alt"></i> تصدير CSV
                                             </a>
                                        </div>
                                   </div>

                                   <div class="card-body">
                                        <!-- إحصاءات -->
                                        <div class="row mb-4">
                                             <div class="col-md-3 col-sm-6">
                                                  <div class="info-box">
                                                       <span class="info-box-icon bg-info"><i class="icofont icofont-users"></i></span>
                                                       <div class="info-box-content">
                                                            <span class="info-box-text">إجمالي المستخدمين</span>
                                                            <span class="info-box-number">{{ $stats['total'] }}</span>
                                                       </div>
                                                  </div>
                                             </div>
                                             <div class="col-md-3 col-sm-6">
                                                  <div class="info-box">
                                                       <span class="info-box-icon bg-danger"><i class="icofont icofont-users"></i></span>
                                                       <div class="info-box-content">
                                                            <span class="info-box-text">المسؤولين</span>
                                                            <span class="info-box-number">{{ $stats['admins'] }}</span>
                                                       </div>
                                                  </div>
                                             </div>
                                             <div class="col-md-3 col-sm-6">
                                                  <div class="info-box">
                                                       <span class="info-box-icon bg-warning"><i class="icofont icofont-edit"></i></span>
                                                       <div class="info-box-content">
                                                            <span class="info-box-text">المحررين</span>
                                                            <span class="info-box-number">{{ $stats['editors'] }}</span>
                                                       </div>
                                                  </div>
                                             </div>
                                             <div class="col-md-3 col-sm-6">
                                                  <div class="info-box">
                                                       <span class="info-box-icon bg-success"><i class="icofont icofont-user"></i></span>
                                                       <div class="info-box-content">
                                                            <span class="info-box-text">المستخدمين العاديين</span>
                                                            <span class="info-box-number">{{ $stats['users'] }}</span>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>

                                        <!-- فلترة -->
                                        <form method="GET" class="mb-3">
                                             <div class="row">
                                                  <div class="col-md-8">
                                                       <input type="text" name="search" class="form-control" placeholder="البحث بالاسم أو البريد أو الجوال..." value="{{ request('search') }}">
                                                  </div>
                                                  <div class="col-md-3">
                                                       <select name="role" class="form-control">
                                                            <option value="">جميع الأدوار</option>
                                                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>مسؤول</option>
                                                            <option value="editor" {{ request('role') == 'editor' ? 'selected' : '' }}>محرر</option>
                                                            <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>مستخدم عادي</option>
                                                       </select>
                                                  </div>
                                                  <div class="col-md-1">
                                                       <button type="submit" class="btn btn-primary">
                                                            <i class="icofont icofont-search"></i>
                                                       </button>
                                                  </div>
                                             </div>
                                        </form>

                                        <!-- جدول المستخدمين -->
                                        <div class="table-responsive">
                                             <table class="table table-bordered table-striped">
                                                  <thead class="thead-dark">
                                                       <tr  >
                                                            <th style="text-align: start;">#</th>
                                                            <th style="text-align: start;">الاسم</th>
                                                            <th style="text-align: start;">البريد الإلكتروني</th>
                                                            <th style="text-align: start;">الجوال</th>
                                                            <th style="text-align: start;">اسم المتجر</th>
                                                            <th style="text-align: start;">الدور</th>
                                                            <th style="text-align: start;">الحالة الحساب</th>
                                                            <th style="text-align: start;">الحالة</th>
                                                            <th style="text-align: start;">تاريخ التسجيل</th>
                                                            <th style="text-align: start;" class="actions-column">الإجراءات</th>
                                                       </tr>
                                                  </thead>
                                                  <tbody>
                                                       @forelse($users as $user)
                                                       <tr>
                                                            <td>{{ $user->id }}</td>
                                                            <td>
                                                                 <a href="{{ route('admin.users.show', $user) }}" class="text-primary">
                                                                      {{ $user->name }}
                                                                 </a>
                                                            </td>
                                                            <td>{{ $user->email }}</td>
                                                            <td>{{ $user->mobile ?? 'N/A' }}</td>
                                                            <td>{{ $user->name_market ?? 'لا يوجد' }}</td>
                                                            <td>
                                                                 @switch($user->role)
                                                                 @case('admin')
                                                                 <span class="badge badge-danger">مسؤول</span>
                                                                 @break
                                                                 @case('editor')
                                                                 <span class="badge badge-warning">محرر</span>
                                                                 @break
                                                                 @case('user')
                                                                 <span class="badge badge-success">مستخدم</span>
                                                                 @break
                                                                 @default
                                                                 <span class="badge badge-secondary">{{ $user->role }}</span>
                                                                 @endswitch
                                                            </td>
                                                            <td>
                                                                 @if($user->email_verified_at)
                                                                 <span class="badge badge-success">موثق</span>
                                                                 @else
                                                                 <span class="badge badge-secondary">غير موثق</span>
                                                                 @endif
                                                            </td>
                                                            <td>
                                                                 @if($user->is_active)
                                                                 <span class="badge badge-success">مفعل</span>
                                                                 @else
                                                                 <span class="badge badge-danger">غير مفعل</span>
                                                                 @endif
                                                            </td>
                                                            <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                                            <td class="actions-column">
                                                                 <div class="btn-group" role="group">
                                                                      <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info" title="عرض">
                                                                           <i class="icofont icofont-eye"></i>
                                                                      </a>
                                                                      <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary" title="تعديل">
                                                                           <i class="icofont icofont-edit"></i>
                                                                      </a>
                                                                      <form action="{{ route('admin.users.toggle-active', $user) }}" method="POST" class="d-inline">
                                                                           @csrf
                                                                           <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('هل أنت متأكد من تغيير حالة المستخدم؟')" title="{{ $user->is_active ? 'تعطيل' : 'تفعيل' }}">
                                                                                <i class="icofont icofont-ui-power"></i>
                                                                           </button>
                                                                      </form>
                                                                      @can('delete', $user)
                                                                      <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                                                           @csrf
                                                                           @method('DELETE')
                                                                           <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')" title="حذف">
                                                                                <i class="icofont icofont-trash"></i>
                                                                           </button>
                                                                      </form>
                                                                      @endcan
                                                                 </div>
                                                            </td>
                                                       </tr>
                                                       @empty
                                                       <tr>
                                                            <td colspan="10" class="text-center py-4">لا توجد مستخدمين</td>
                                                       </tr>
                                                       @endforelse
                                                  </tbody>
                                             </table>
                                        </div>

                                        <!-- التصفح -->
                                        @if($users->hasPages())
                                        <div class="d-flex justify-content-center mt-3">
                                             {{ $users->links() }}
                                        </div>
                                        @endif
                                   </div>
                              </div>
                         </div>
                    </div>
               </div>
               <!-- Page body end -->
          </div>
     </div>
     <!-- Main-body end -->

     @section('script')
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>
     @endsection

</x-app-layout>
