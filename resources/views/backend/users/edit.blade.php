{{-- resources/views/backend/users/edit.blade.php --}}
<x-app-layout>
     @section('title', 'تعديل المستخدم - ' . $user->name)
     <!-- Main-body start -->
     <div class="main-body">
          <div class="page-wrapper">
               <!-- Page-header start -->
               <div class="page-header">
                    <div class="row align-items-end">
                         <div class="col-lg-8">
                              <div class="page-header-title">
                                   <div class="d-inline">
                                        <h4>انشاء مادة</h4>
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
                                        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">إدارة المستخدمين</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="#">تعديل المستخدم</a>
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
                                   <h3 class="card-title d-flex justify-content-between align-items-center">
                                        <span>تعديل بيانات المستخدم</span>
                                        <span class="badge badge-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'editor' ? 'warning' : 'success') }}">
                                             {{ $user->role == 'admin' ? 'مسؤول' : ($user->role == 'editor' ? 'محرر' : 'مستخدم') }}
                                        </span>
                                   </h3>
                              </div>

                              <form action="{{ route('admin.users.update', $user) }}" method="POST">
                                   @csrf
                                   @method('PUT')

                                   <div class="card-body">
                                        <!-- معلومات الحساب -->
                                        <div class="row mb-4">
                                             <div class="col-12">
                                                  <h5 class="border-bottom pb-2 mb-3">
                                                       <i class="icofont icofont-ui-user"></i> معلومات الحساب
                                                  </h5>
                                             </div>

                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="name">الاسم الكامل *</label>
                                                       <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                                       @error('name')
                                                       <span class="invalid-feedback">{{ $message }}</span>
                                                       @enderror
                                                  </div>
                                             </div>

                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="email">البريد الإلكتروني *</label>
                                                       <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                                       @error('email')
                                                       <span class="invalid-feedback">{{ $message }}</span>
                                                       @enderror
                                                  </div>
                                             </div>
                                        </div>

                                        <!-- معلومات الاتصال -->
                                        <div class="row mb-4">
                                             <div class="col-12">
                                                  <h5 class="border-bottom pb-2 mb-3">
                                                       <i class="icofont icofont-address-book"></i> معلومات الاتصال
                                                  </h5>
                                             </div>

                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="mobile">رقم الجوال *</label>
                                                       <input type="text" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $user->mobile) }}" required placeholder="05XXXXXXXX">
                                                       @error('mobile')
                                                       <span class="invalid-feedback">{{ $message }}</span>
                                                       @enderror
                                                  </div>
                                             </div>

                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="name_market">اسم المتجر / الشركة *</label>
                                                       <input type="text" name="name_market" id="name_market" class="form-control @error('name_market') is-invalid @enderror" value="{{ old('name_market', $user->name_market) }}" required>
                                                       @error('name_market')
                                                       <span class="invalid-feedback">{{ $message }}</span>
                                                       @enderror
                                                  </div>
                                             </div>
                                        </div>

                                        <!-- العنوان -->
                                        <div class="row mb-4">
                                             <div class="col-12">
                                                  <div class="form-group">
                                                       <label for="address">العنوان *</label>
                                                       <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address', $user->address) }}</textarea>
                                                       @error('address')
                                                       <span class="invalid-feedback">{{ $message }}</span>
                                                       @enderror
                                                  </div>
                                             </div>
                                        </div>

                                        <!-- الإعدادات -->
                                        <div class="row">
                                             <div class="col-12">
                                                  <h5 class="border-bottom pb-2 mb-3">
                                                       <i class="icofont icofont-settings-alt"></i> الإعدادات
                                                  </h5>
                                             </div>

                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="role">الدور *</label>
                                                       <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required {{ auth()->user()->role != 'admin' && $user->role == 'admin' ? 'disabled' : '' }}>
                                                            <option value="">اختر الدور</option>
                                                            @if(auth()->user()->isAdmin() || $user->role == 'admin')
                                                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                                                 مسؤول
                                                            </option>
                                                            @endif
                                                            <option value="editor" {{ old('role', $user->role) == 'editor' ? 'selected' : '' }}>
                                                                 محرر
                                                            </option>
                                                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>
                                                                 مستخدم عادي
                                                            </option>
                                                       </select>
                                                       @if(auth()->user()->role != 'admin' && $user->role == 'admin')
                                                       <input type="hidden" name="role" value="admin">
                                                       @endif
                                                       @error('role')
                                                       <span class="invalid-feedback">{{ $message }}</span>
                                                       @enderror
                                                  </div>
                                             </div>

                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="email_verified_at">حالة البريد الإلكتروني</label>
                                                       <div class="mt-2">
                                                            <div class="form-check form-check-inline">
                                                                 <input type="radio" name="email_verified" id="email_verified_yes" class="form-check-input" value="1" {{ $user->email_verified_at ? 'checked' : '' }}>
                                                                 <label class="form-check-label" for="email_verified_yes">
                                                                      مفعل
                                                                 </label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                 <input type="radio" name="email_verified" id="email_verified_no" class="form-check-input" value="0" {{ !$user->email_verified_at ? 'checked' : '' }}>
                                                                 <label class="form-check-label" for="email_verified_no">
                                                                      غير مفعل
                                                                 </label>
                                                            </div>
                                                       </div>
                                                       <small class="form-text text-muted">
                                                            حالة تفعيل البريد الإلكتروني للمستخدم
                                                       </small>
                                                  </div>
                                             </div>
                                        </div>

                                        <!-- ملاحظات للمسؤول -->
                                        @if(auth()->user()->isAdmin())
                                        <div class="row mt-4">
                                             <div class="col-12">
                                                  <div class="form-group">
                                                       <label for="admin_notes">ملاحظات المسؤول</label>
                                                       <textarea name="admin_notes" id="admin_notes" class="form-control" rows="2" placeholder="ملاحظات خاصة للمسؤول فقط">{{ old('admin_notes') }}</textarea>
                                                       <small class="form-text text-muted">
                                                            هذه الملاحظات مرئية للمسؤولين فقط
                                                       </small>
                                                  </div>
                                             </div>
                                        </div>
                                        @endif
                                   </div>

                                   <div class="card-footer">
                                        <div class="d-flex justify-content-between">
                                             <div>
                                                  <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">
                                                       <i class="icofont icofont-time"></i> إلغاء
                                                  </a>

                                                  @if($user->id != auth()->id())
                                                  <a href="{{ route('admin.users.edit-password', $user) }}" class="btn btn-outline-warning">
                                                       <i class="icofont icofont-key"></i> تغيير كلمة المرور
                                                  </a>
                                                  @endif
                                             </div>

                                             <div>
                                                  <button type="submit" class="btn btn-primary">
                                                       <i class="icofont icofont-save"></i> حفظ التعديلات
                                                  </button>
                                             </div>
                                        </div>
                                   </div>
                              </form>
                         </div>

                         <!-- معلومات إضافية -->
                         <div class="row mt-4">
                              <div class="col-md-6">
                                   <div class="card">
                                        <div class="card-header">
                                             <h5 class="card-title mb-0">
                                                  <i class="icofont icofont-info-circle"></i> معلومات النظام
                                             </h5>
                                        </div>
                                        <div class="card-body">
                                             <table class="table table-sm">
                                                  <tr>
                                                       <th>رقم المستخدم:</th>
                                                       <td>{{ $user->id }}</td>
                                                  </tr>
                                                  <tr>
                                                       <th>تاريخ التسجيل:</th>
                                                       <td>{{ $user->created_at->format('Y/m/d H:i') }}</td>
                                                  </tr>
                                                  <tr>
                                                       <th>آخر تحديث:</th>
                                                       <td>{{ $user->updated_at->format('Y/m/d H:i') }}</td>
                                                  </tr>
                                                  <tr>
                                                       <th>آخر دخول:</th>
                                                       <td>
                                                            @if($user->last_login_at)
                                                            {{ \Carbon\Carbon::parse($user->last_login_at)->format('Y/m/d H:i') }}
                                                            @else
                                                            <span class="text-muted">لم يسجل دخول بعد</span>
                                                            @endif
                                                       </td>
                                                  </tr>
                                             </table>
                                        </div>
                                   </div>
                              </div>

                              <div class="col-md-6">
                                   <div class="card">
                                        <div class="card-header">
                                             <h5 class="card-title mb-0">
                                                  <i class="icofont icofont-chart-arrows-axis"></i> إحصائيات المستخدم
                                             </h5>
                                        </div>
                                        <div class="card-body">
                                             <div class="row text-center">
                                                  <div class="col-6">
                                                       <div class="info-box bg-light">
                                                            <span class="info-box-icon bg-info">
                                                                 <i class="icofont icofont-ui-cart"></i>
                                                            </span>
                                                            <div class="info-box-content">
                                                                 <span class="icofont icofont-box">سلات التسوق</span>
                                                                 <span class="info-box-number">{{ $user->carts()->count() }}</span>
                                                            </div>
                                                       </div>
                                                  </div>
                                                  <div class="col-6">
                                                       <div class="info-box bg-light">
                                                            <span class="info-box-icon bg-success">
                                                                 <i class="icofont icofont-inbox"></i>
                                                            </span>
                                                            <div class="info-box-content">
                                                                 <span class="icofont icofont-box">الطلبات</span>
                                                                 <span class="info-box-number">{{ $user->orders()->count() }}</span>
                                                            </div>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                         </div>

                         <!-- التحذيرات المهمة -->
                         @if($user->id == auth()->id())
                         <div class="alert alert-warning mt-3">
                              <h5><i class="icofont icofont-exclamation-tringle"></i> تنبيه هام</h5>
                              <p class="mb-0">
                                   أنت تقوم بتعديل بيانات حسابك الشخصي. بعض التغييرات قد تؤثر على صلاحياتك.
                                   لتغيير كلمة المرور، استخدم زر "تغيير كلمة المرور".
                              </p>
                         </div>
                         @endif

                         @if($user->role == 'admin' && auth()->user()->role != 'admin')
                         <div class="alert alert-danger mt-3">
                              <h5><i class="icofont icofont-exclamation-circle"></i> تحذير</h5>
                              <p class="mb-0">
                                   لا يمكنك تعديل دور المستخدم المسؤول. فقط المسؤولون يمكنهم تعديل بيانات المسؤولين الآخرين.
                              </p>
                         </div>
                         @endif

                    </div>
               </div>
          </div>
          <!-- Page body end -->
     </div>
     </div>
     <!-- Main-body end -->

     @push('styles')
     <style>
          .info-box {
               min-height: 80px;
               box-shadow: none;
          }

          .info-box-icon {
               width: 60px;
               height: 60px;
               line-height: 60px;
               border-radius: 5px;
          }

          .info-box-content {
               margin-left: 70px;
          }

          .info-box-text {
               font-size: 0.9rem;
          }

          .info-box-number {
               font-size: 1.2rem;
               font-weight: bold;
          }

          .border-bottom {
               border-bottom: 2px solid #dee2e6 !important;
          }

     </style>
     @endpush

     @section('script')
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>

     <script>
          document.addEventListener('DOMContentLoaded', function() {
               // التحقق من صحة رقم الجوال
               const mobileInput = document.getElementById('mobile');
               if (mobileInput) {
                    mobileInput.addEventListener('input', function(e) {
                         let value = e.target.value.replace(/\D/g, '');
                         if (value.length > 0 && !value.startsWith('05')) {
                              value = '05' + value.replace(/^0?5?/, '');
                         }
                         e.target.value = value.substring(0, 10);
                    });

                    mobileInput.addEventListener('blur', function(e) {
                         const value = e.target.value;
                         if (value && !/^05[0-9]{8}$/.test(value)) {
                              alert('رقم الجوال غير صحيح. يجب أن يبدأ بـ 05 ويتكون من 10 أرقام.');
                              e.target.focus();
                         }
                    });
               }

               // منع المسؤولين من تغيير دورهم إذا لم يكونوا مسؤولين
               const roleSelect = document.getElementById('role');
               const userIsAdmin = {
                    {
                         $user - > role == 'admin' ? 'true' : 'false'
                    }
               };
               const currentUserIsAdmin = {
                    {
                         auth() - > user() - > isAdmin() ? 'true' : 'false'
                    }
               };

               if (roleSelect && userIsAdmin && !currentUserIsAdmin) {
                    roleSelect.disabled = true;

                    const infoText = document.createElement('small');
                    infoText.className = 'form-text text-danger mt-1';
                    infoText.textContent = 'لا يمكنك تغيير دور المستخدم المسؤول';
                    roleSelect.parentNode.appendChild(infoText);
               }

               // إظهار تحذير عند محاولة تغيير دور المسؤول
               if (roleSelect && currentUserIsAdmin) {
                    roleSelect.addEventListener('change', function() {
                         if (userIsAdmin && this.value !== 'admin') {
                              if (!confirm('⚠️ تحذير: أنت على وشك تغيير دور مسؤول إلى ' +
                                        (this.value === 'editor' ? 'محرر' : 'مستخدم') +
                                        '.\\n\\nهل أنت متأكد؟')) {
                                   this.value = 'admin';
                              }
                         }
                    });
               }

               // تأكيد قبل الإرسال إذا كان المستخدم مسؤولاً
               const form = document.querySelector('form');
               if (form && userIsAdmin) {
                    form.addEventListener('submit', function(e) {
                         if (!currentUserIsAdmin) {
                              e.preventDefault();
                              alert('لا يمكنك تعديل بيانات المسؤولين.');
                              return false;
                         }

                         const roleValue = document.querySelector('select[name="role"]') ? .value;
                         if (roleValue && roleValue !== 'admin') {
                              if (!confirm('⚠️ أنت على وشك تغيير دور مسؤول. هل أنت متأكد من الاستمرار؟')) {
                                   e.preventDefault();
                                   return false;
                              }
                         }
                    });
               }

               // التأكد من ملء الحقول المطلوبة
               const requiredFields = form.querySelectorAll('[required]');
               requiredFields.forEach(field => {
                    field.addEventListener('invalid', function(e) {
                         e.preventDefault();
                         this.classList.add('is-invalid');

                         const errorMessage = this.validationMessage;
                         let errorElement = this.parentNode.querySelector('.invalid-feedback');

                         if (!errorElement) {
                              errorElement = document.createElement('div');
                              errorElement.className = 'invalid-feedback';
                              this.parentNode.appendChild(errorElement);
                         }

                         errorElement.textContent = errorMessage;
                    });

                    field.addEventListener('input', function() {
                         if (this.checkValidity()) {
                              this.classList.remove('is-invalid');
                         }
                    });
               });
          });

     </script>
     @endsection
</x-app-layout>
