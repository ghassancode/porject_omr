{{-- resources/views/admin/users/create.blade.php --}}
<x-app-layout>

     @section('title', 'إضافة مستخدم جديد')

     <!-- Main-body start -->
     <div class="main-body">
          <div class="page-wrapper">
               <!-- Page-header start -->
               <div class="page-header">
                    <div class="row align-items-end">
                         <div class="col-lg-8">
                              <div class="page-header-title">
                                   <div class="d-inline">
                                        <h4>انشاء مستخدم</h4>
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
                                        <li class="breadcrumb-item"><a href="#">إضافة مستخدم جديد</a>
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
                                        <h3 class="card-title">إضافة مستخدم جديد</h3>
                                   </div>
                                   <form action="{{ route('admin.users.store') }}" method="POST">
                                        @csrf
                                        <div class="card-body">
                                             <div class="row">
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="name">الاسم الكامل *</label>
                                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                                            @error('name')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                       </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="email">البريد الإلكتروني *</label>
                                                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                                            @error('email')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                       </div>
                                                  </div>
                                             </div>

                                             <div class="row">
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="mobile">رقم الجوال *</label>
                                                            <input type="text" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile') }}" required placeholder="09XXXXXXXX">
                                                            @error('mobile')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                       </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="name_market">اسم المتجر *</label>
                                                            <input type="text" name="name_market" id="name_market" class="form-control @error('name_market') is-invalid @enderror" value="{{ old('name_market') }}" required>
                                                            @error('name_market')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                       </div>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label for="address">العنوان *</label>
                                                  <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address') }}</textarea>
                                                  @error('address')
                                                  <span class="invalid-feedback">{{ $message }}</span>
                                                  @enderror
                                             </div>

                                             <div class="row">
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="password">كلمة المرور *</label>
                                                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid                               @enderror" required>
                                                            @error('password')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                       </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="password_confirmation">تأكيد كلمة المرور *</label>
                                                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                                                       </div>
                                                  </div>
                                             </div>

                                             <div class="row">
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="role">الدور *</label>
                                                            <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                                                                 <option value="">اختر الدور</option>
                                                                 @if(auth()->user()->isAdmin())
                                                                 <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                                                      مسؤول
                                                                 </option>
                                                                 @endif
                                                                 <option value="editor" {{ old('role') == 'editor' ? 'selected' : '' }}>
                                                                      محرر
                                                                 </option>
                                                                 <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>
                                                                      مستخدم عادي
                                                                 </option>
                                                            </select>
                                                            @error('role')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                            @enderror
                                                       </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                       <div class="form-group">
                                                            <label for="email_verified_at">حالة البريد الإلكتروني</label>
                                                            <div class="form-check mt-2">
                                                                 <input type="checkbox" name="email_verified" id="email_verified" class="form-check-input" value="1" {{ old('email_verified') ? 'checked' : '' }}>
                                                                 <label class="form-check-label" for="email_verified">
                                                                      تأكيد البريد الإلكتروني تلقائياً
                                                                 </label>
                                                                 <small class="form-text text-muted d-block">
                                                                      إذا تم تحديده، لن يحتاج المستخدم لتأكيد بريده الإلكتروني
                                                                 </small>
                                                            </div>
                                                       </div>
                                                  </div>
                                             </div>

                                             @if(auth()->user()->isAdmin())
                                             <div class="row">
                                                  <div class="col-md-12">
                                                       <div class="form-group">
                                                            <label for="notes">ملاحظات إضافية</label>
                                                            <textarea name="notes" id="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                                                       </div>
                                                  </div>
                                             </div>
                                             @endif
                                        </div>

                                        <div class="card-footer">
                                             <div class="d-flex justify-content-between">
                                                  <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                                       <i class="icofont icofont-arrow-right"></i> رجوع
                                                  </a>
                                                  <button type="submit" class="btn btn-primary">
                                                       <i class="icofont icofont-save"></i> حفظ المستخدم
                                                  </button>
                                             </div>
                                        </div>
                                   </form>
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

     @push('styles')
     <style>
          .form-text.text-muted {
               font-size: 0.85rem;
               color: #6c757d;
          }

     </style>
     @endpush

     @section('script')
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>

     <script>
          document.addEventListener('DOMContentLoaded', function() {
               // إضافة دالة للتحقق من صحة رقم الجوال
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

               // إضافة دالة لإظهار/إخفاء كلمة المرور
               const togglePasswordButtons = document.querySelectorAll('.toggle-password');
               togglePasswordButtons.forEach(button => {
                    button.addEventListener('click', function() {
                         const input = this.closest('.input-group').querySelector('input');
                         const icon = this.querySelector('i');

                         if (input.type === 'password') {
                              input.type = 'text';
                              icon.classList.remove('fa-eye');
                              icon.classList.add('fa-eye-slash');
                              this.setAttribute('title', 'إخفاء كلمة المرور');
                         } else {
                              input.type = 'password';
                              icon.classList.remove('fa-eye-slash');
                              icon.classList.add('fa-eye');
                              this.setAttribute('title', 'إظهار كلمة المرور');
                         }
                    });
               });

               // توليد كلمة مرور عشوائية
               const generatePasswordBtn = document.getElementById('generate-password');
               if (generatePasswordBtn) {
                    generatePasswordBtn.addEventListener('click', function() {
                         const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
                         let password = '';
                         for (let i = 0; i < 12; i++) {
                              password += chars.charAt(Math.floor(Math.random() * chars.length));
                         }

                         const passwordInput = document.getElementById('password');
                         const confirmInput = document.getElementById('password_confirmation');

                         passwordInput.value = password;
                         confirmInput.value = password;

                         // إظهار كلمة المرور مؤقتاً
                         passwordInput.type = 'text';
                         confirmInput.type = 'text';

                         setTimeout(() => {
                              passwordInput.type = 'password';
                              confirmInput.type = 'password';
                         }, 3000);

                         // نسخ كلمة المرور للحافظة
                         navigator.clipboard.writeText(password).then(() => {
                              alert('تم توليد كلمة مرور ونسخها للحافظة');
                         });
                    });
               }

               // التحقق من تطابق كلمات المرور
               const passwordInput = document.getElementById('password');
               const confirmInput = document.getElementById('password_confirmation');

               function validatePassword() {
                    if (passwordInput.value && confirmInput.value &&
                         passwordInput.value !== confirmInput.value) {
                         confirmInput.classList.add('is-invalid');
                         document.querySelector('.password-match-error') ? .remove();

                         const errorDiv = document.createElement('div');
                         errorDiv.className = 'invalid-feedback password-match-error';
                         errorDiv.textContent = 'كلمات المرور غير متطابقة';
                         confirmInput.parentNode.appendChild(errorDiv);
                    } else {
                         confirmInput.classList.remove('is-invalid');
                         document.querySelector('.password-match-error') ? .remove();
                    }
               }

               if (passwordInput && confirmInput) {
                    passwordInput.addEventListener('input', validatePassword);
                    confirmInput.addEventListener('input', validatePassword);
               }

               // التحقق من قوة كلمة المرور
               if (passwordInput) {
                    passwordInput.addEventListener('input', function() {
                         const password = this.value;
                         const strengthIndicator = document.getElementById('password-strength');

                         if (!strengthIndicator) return;

                         let strength = 0;
                         if (password.length >= 8) strength++;
                         if (/[A-Z]/.test(password)) strength++;
                         if (/[a-z]/.test(password)) strength++;
                         if (/[0-9]/.test(password)) strength++;
                         if (/[^A-Za-z0-9]/.test(password)) strength++;

                         strengthIndicator.className = 'password-strength';
                         strengthIndicator.textContent = '';

                         if (password.length === 0) {
                              strengthIndicator.textContent = '';
                              return;
                         }

                         let strengthText = '';
                         let strengthClass = '';

                         switch (strength) {
                              case 0:
                              case 1:
                                   strengthText = 'ضعيفة جداً';
                                   strengthClass = 'text-danger';
                                   break;
                              case 2:
                                   strengthText = 'ضعيفة';
                                   strengthClass = 'text-danger';
                                   break;
                              case 3:
                                   strengthText = 'متوسطة';
                                   strengthClass = 'text-warning';
                                   break;
                              case 4:
                                   strengthText = 'جيدة';
                                   strengthClass = 'text-info';
                                   break;
                              case 5:
                                   strengthText = 'قوية جداً';
                                   strengthClass = 'text-success';
                                   break;
                         }

                         strengthIndicator.textContent = `قوة كلمة المرور: ${strengthText}`;
                         strengthIndicator.classList.add(strengthClass);
                    });
               }
          });

     </script>
     @endsection

</x-app-layout>
