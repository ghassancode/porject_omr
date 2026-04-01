{{-- resources/views/admin/users/change-password.blade.php --}}
<x-app-layout>
     @section('title', 'تغيير كلمة مرور المستخدم - ' . $user->name)

     <div class="row justify-content-center">
          <div class="col-md-8">
               <div class="card">
                    <div class="card-header">
                         <h3 class="card-title d-flex justify-content-between align-items-center">
                              <span>تغيير كلمة المرور</span>
                              <span class="badge badge-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'editor' ? 'warning' : 'success') }}">
                                   {{ $user->role == 'admin' ? 'مسؤول' : ($user->role == 'editor' ? 'محرر' : 'مستخدم') }}
                              </span>
                         </h3>
                    </div>

                    <form action="{{ route('admin.users.update-password', $user) }}" method="POST" id="change-password-form">
                         @csrf
                         @method('PUT')

                         <div class="card-body">
                              <!-- معلومات المستخدم -->
                              <div class="alert alert-info">
                                   <div class="d-flex align-items-center">
                                        <div class="mr-3">
                                             <i class="icofont icofont-ui-user fa-2x"></i>
                                        </div>
                                        <div>
                                             <h5 class="mb-1">{{ $user->name }}</h5>
                                             <p class="mb-0">
                                                  <span class="text-muted">البريد:</span> {{ $user->email }} |
                                                  <span class="text-muted">الجوال:</span> {{ $user->mobile }}
                                             </p>
                                        </div>
                                   </div>
                              </div>

                              <!-- تنبيهات مهمة -->
                              @if($user->id == auth()->id())
                              <div class="alert alert-warning">
                                   <h5><i class="icofont icofont-exclamation-square"></i> تنبيه</h5>
                                   <p class="mb-0">
                                        أنت تقوم بتغيير كلمة مرور حسابك الشخصي. بعد التغيير، سيتم تسجيل خروجك من جميع الأجهزة وسيتوجب عليك تسجيل الدخول مرة أخرى.
                                   </p>
                              </div>
                              @endif

                              @if($user->role == 'admin' && auth()->user()->role != 'admin')
                              <div class="alert alert-danger">
                                   <h5><i class="icofont icofont-ban"></i> غير مصرح</h5>
                                   <p class="mb-0">
                                        لا يمكنك تغيير كلمة مرور المسؤولين. فقط المسؤولون يمكنهم تغيير كلمات مرور المسؤولين الآخرين.
                                   </p>
                              </div>
                              @endif

                              <!-- حقل كلمة المرور الحالية (للمستخدم نفسه فقط) -->
                              @if($user->id == auth()->id())
                              <div class="form-group">
                                   <label for="current_password">كلمة المرور الحالية *</label>
                                   <div class="input-group">
                                        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                        <div class="input-group-append">
                                             <button type="button" class="btn btn-outline-secondary toggle-password" data-target="current_password">
                                                  <i class="icofont icofont-eye-alt"></i>
                                             </button>
                                        </div>
                                        @error('current_password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                   </div>
                                   <small class="form-text text-muted">
                                        يجب إدخال كلمة المرور الحالية لتأكيد هويتك
                                   </small>
                              </div>
                              @endif

                              <!-- كلمة المرور الجديدة -->
                              <div class="form-group">
                                   <label for="new_password">كلمة المرور الجديدة *</label>
                                   <div class="input-group">
                                        <input type="password" name="password" id="new_password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                                        <div class="input-group-append">
                                             <button type="button" class="btn btn-outline-secondary toggle-password" data-target="new_password">
                                                  <i class="icofont icofont-eye-alt"></i>
                                             </button>
                                        </div>
                                        @error('password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                   </div>
                                   <div id="password-strength" class="mt-2"></div>
                                   <small class="form-text text-muted">
                                        يجب أن تحتوي كلمة المرور على 8 أحرف على الأقل
                                   </small>
                              </div>

                              <!-- تأكيد كلمة المرور الجديدة -->
                              <div class="form-group">
                                   <label for="password_confirmation">تأكيد كلمة المرور الجديدة *</label>
                                   <div class="input-group">
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8">
                                        <div class="input-group-append">
                                             <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_confirmation">
                                                  <i class="icofont icofont-eye-alt"></i>
                                             </button>
                                        </div>
                                   </div>
                                   <div id="password-match" class="mt-2"></div>
                              </div>

                              {{-- <!-- خيارات إضافية -->
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="force_logout" name="force_logout" value="1" checked>
                            <label class="custom-control-label" for="force_logout">
                                تسجيل الخروج من جميع الجلسات النشطة
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            إجبار المستخدم على تسجيل الدخول بكلمة المرور الجديدة من جميع الأجهزة
                        </small>
                    </div>
                    
                    @if(auth()->user()->isAdmin() && $user->id != auth()->id())
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="notify_user" name="notify_user" value="1" checked>
                            <label class="custom-control-label" for="notify_user">
                                إرسال إشعار للمستخدم بالتغيير
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            إرسال بريد إلكتروني للمستخدم لإعلامه بتغيير كلمة المرور
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="change_reason">سبب التغيير (اختياري)</label>
                        <textarea name="change_reason" id="change_reason" 
                                  class="form-control" 
                                  rows="2" 
                                  placeholder="أدخل سبب تغيير كلمة المرور...">{{ old('change_reason') }}</textarea>
                              <small class="form-text text-muted">
                                   مرئي للمسؤولين فقط في سجلات النظام
                              </small>
                         </div>
                         @endif

                         <!-- قوة كلمة المرور -->
                         <div class="card bg-light">
                              <div class="card-body">
                                   <h6 class="card-title">
                                        <i class="fas fa-shield-alt"></i> متطلبات كلمة المرور الآمنة
                                   </h6>
                                   <ul class="list-unstyled mb-0">
                                        <li id="req-length" class="text-muted">
                                             <i class="fas fa-circle fa-xs mr-1"></i>
                                             طول 8 أحرف على الأقل
                                        </li>
                                        <li id="req-uppercase" class="text-muted">
                                             <i class="fas fa-circle fa-xs mr-1"></i>
                                             تحتوي على حرف كبير واحد على الأقل (A-Z)
                                        </li>
                                        <li id="req-lowercase" class="text-muted">
                                             <i class="fas fa-circle fa-xs mr-1"></i>
                                             تحتوي على حرف صغير واحد على الأقل (a-z)
                                        </li>
                                        <li id="req-number" class="text-muted">
                                             <i class="fas fa-circle fa-xs mr-1"></i>
                                             تحتوي على رقم واحد على الأقل (0-9)
                                        </li>
                                        <li id="req-special" class="text-muted">
                                             <i class="fas fa-circle fa-xs mr-1"></i>
                                             تحتوي على رمز خاص واحد على الأقل (!@#$%^&*)
                                        </li>
                                   </ul>
                              </div>
                         </div> --}}
               </div>

               <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                         <div>
                              <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-secondary">
                                   <i class="icofont icofont-arrow-right"></i> رجوع للتعديل
                              </a>
                         </div>

                         <div class="btn-group">
                              @if(!($user->role == 'admin' && auth()->user()->role != 'admin'))
                              {{-- <button type="button" id="generate-password" class="btn btn-outline-info mr-2">
                                <i class="fas fa-key"></i> توليد كلمة مرور
                            </button> --}}

                              <button type="submit" class="btn btn-primary" id="submit-btn">
                                   <i class="icofont icofont-save"></i> حفظ كلمة المرور الجديدة
                              </button>
                              @else
                              <button type="button" class="btn btn-danger" disabled>
                                   <i class="icofont icofont-ban"></i> غير مصرح
                              </button>
                              @endif
                         </div>
                    </div>
               </div>
               </form>
          </div>

          <!-- سجل تغييرات كلمة المرور -->
          @if(auth()->user()->isAdmin() && $user->password_changes && $user->password_changes->count() > 0)
          <div class="card mt-4">
               <div class="card-header">
                    <h5 class="card-title mb-0">
                         <i class="fas fa-history"></i> سجل تغييرات كلمة المرور
                    </h5>
               </div>
               <div class="card-body p-0">
                    <div class="table-responsive">
                         <table class="table table-hover mb-0">
                              <thead>
                                   <tr>
                                        <th>التاريخ</th>
                                        <th>المسؤول</th>
                                        <th>سبب التغيير</th>
                                        <th>عنوان IP</th>
                                   </tr>
                              </thead>
                              <tbody>
                                   @foreach($user->password_changes->take(5) as $change)
                                   <tr>
                                        <td>{{ $change->created_at->format('Y/m/d H:i') }}</td>
                                        <td>{{ $change->admin->name ?? 'النظام' }}</td>
                                        <td>{{ $change->reason ?? 'بدون سبب' }}</td>
                                        <td>{{ $change->ip_address }}</td>
                                   </tr>
                                   @endforeach
                              </tbody>
                         </table>
                    </div>
               </div>
               @if($user->password_changes->count() > 5)
               <div class="card-footer text-center">
                    <a href="{{ route('admin.users.password-history', $user) }}" class="btn btn-sm btn-outline-secondary">
                         عرض جميع السجلات ({{ $user->password_changes->count() }})
                    </a>
               </div>
               @endif
          </div>
          @endif
     </div>
     </div>

     @section('script')
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js') }}"></script>



     <script>
          // أزرار إظهار/إخفاء كلمة المرور
          document.querySelectorAll('.toggle-password').forEach(button => {
               button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                         input.type = 'text';
                         icon.classList.remove('fa-eye');
                         icon.classList.add('fa-eye-slash');
                    } else {
                         input.type = 'password';
                         icon.classList.remove('fa-eye-slash');
                         icon.classList.add('fa-eye');
                    }
               });
          });

     </script>

     @endsection
</x-app-layout>
