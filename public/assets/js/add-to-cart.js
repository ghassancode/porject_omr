document.addEventListener('DOMContentLoaded', function () {
     console.log('🎯 بدء نظام السلة...');

     // 1️⃣ أزرار الزيادة والنقصان
     document.querySelectorAll('.increment-qty').forEach(button => {
          button.addEventListener('click', function () {
               const productId = this.getAttribute('data-product-id');
               const input = document.getElementById(`quantity-${productId}`);

               if (input) {
                    let value = parseInt(input.value) || 1;
                    const max = parseInt(input.max) || 100;

                    if (value < max) {
                         value++;
                         input.value = value;
                    }
               }
          });
     });

     document.querySelectorAll('.decrement-qty').forEach(button => {
          button.addEventListener('click', function () {
               const productId = this.getAttribute('data-product-id');
               const input = document.getElementById(`quantity-${productId}`);

               if (input) {
                    let value = parseInt(input.value) || 1;
                    const min = parseInt(input.min) || 1;

                    if (value > min) {
                         value--;
                         input.value = value;
                    }
               }
          });
     });

     // 2️⃣ أزرار إضافة إلى السلة
     document.querySelectorAll('.add-to-cart-btn').forEach(button => {
          button.addEventListener('click', async function (e) {
               e.preventDefault();

               const productId = this.getAttribute('data-product-id');
               const buttonElement = this;

               // الحصول على الكمية
               const input = document.getElementById(`quantity-${productId}`);
               const quantity = input ? parseInt(input.value) || 1 : 1;

               // حفظ الحالة الأصلية
               const originalHTML = buttonElement.innerHTML;

               // عرض حالة التحميل
               buttonElement.innerHTML = '<i class="icofont icofont-spinner icofont-spin"></i>';
               buttonElement.disabled = true;

               try {
                    // إعداد البيانات
                    const formData = new FormData();
                    formData.append('product_id', productId);
                    formData.append('quantity', quantity);
                    formData.append('_token', '{{ csrf_token() }}');

                    // إرسال الطلب
                    const response = await fetch('/cart/add', {
                         method: 'POST'
                         , body: formData
                         , headers: {
                              'Accept': 'application/json'
                              , 'X-Requested-With': 'XMLHttpRequest'
                         }
                    });

                    const data = await response.json();

                    if (data.success) {
                         // ✅ نجاح
                         buttonElement.innerHTML = '<i class="icofont icofont-check"></i>';

                         // عرض إشعار النجاح
                         if (data.message) {
                              showNotification('success', data.message);
                         }

                         // تحديث عداد السلة في الهيدر
                         updateCartBadge(data.cart_count || 0);

                         // إعادة تعيين الكمية
                         if (input) input.value = 1;

                         // العودة للحالة الأصلية
                         setTimeout(() => {
                              buttonElement.innerHTML = originalHTML;
                              buttonElement.disabled = false;
                         }, 1500);

                    } else {
                         // ❌ فشل
                         showNotification('error', data.message || 'حدث خطأ');
                         buttonElement.innerHTML = originalHTML;
                         buttonElement.disabled = false;
                    }

               } catch (error) {
                    console.error('خطأ:', error);
                    showNotification('error', 'خطأ في الاتصال بالخادم');
                    buttonElement.innerHTML = originalHTML;
                    buttonElement.disabled = false;
               }
          });
     });

     // 3️⃣ دالة تحديث البادج في الهيدر
     function updateCartBadge(count) {
          console.log('🔄 تحديث البادج إلى:', count);

          const badge = document.getElementById('cart-badge-count');
          if (badge) {
               badge.textContent = count;
               badge.style.display = count > 0 ? 'inline-block' : 'none';
          }
     }

     // 4️⃣ دالة لعرض الإشعارات الجميلة
     function showNotification(type, message) {
          // إذا كان Toastr متاحاً
          if (typeof toastr !== 'undefined') {
               toastr.options = {
                    "closeButton": true
                    , "progressBar": true
                    , "positionClass": "toast-top-right"
                    , "timeOut": "3000"
               };
               toastr[type](message);
               return;
          }

          // إنشاء إشعار مدمج جميل
          const notificationId = 'cart-notification-' + Date.now();
          const notification = document.createElement('div');

          // تحديد اللون حسب النوع
          let bgColor, icon, borderColor;
          if (type === 'success') {
               bgColor = 'linear-gradient(135deg, #28a745, #20c997)';
               icon = '✅';
               borderColor = '#28a745';
          } else {
               bgColor = 'linear-gradient(135deg, #dc3545, #ff6b6b)';
               icon = '❌';
               borderColor = '#dc3545';
          }

          notification.id = notificationId;
          notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 400px;
            padding: 15px 20px;
            background: ${bgColor};
            color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border-left: 4px solid ${borderColor};
            animation: slideInRight 0.3s ease, fadeOut 0.3s ease 2.7s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        `;

          notification.innerHTML = `
            <div style="display: flex; align-items: center; flex-grow: 1;">
                <span style="font-size: 20px; margin-right: 12px;">${icon}</span>
                <div style="flex-grow: 1;">
                    <div style="font-weight: 600; font-size: 15px; margin-bottom: 3px;">
                        ${type === 'success' ? 'نجاح' : 'خطأ'}
                    </div>
                    <div style="font-size: 14px; opacity: 0.9;">
                        ${message}
                    </div>
                </div>
            </div>
            <button onclick="document.getElementById('${notificationId}').remove()" 
                    style="background: none; border: none; color: white; cursor: pointer; 
                           margin-left: 15px; font-size: 18px; opacity: 0.7; padding: 0 5px;">
                ×
            </button>
          `;

          document.body.appendChild(notification);

          // إزالة تلقائية بعد 3 ثواني
          setTimeout(() => {
               const notif = document.getElementById(notificationId);
               if (notif) {
                    notif.style.animation = 'slideOutRight 0.3s ease';
                    setTimeout(() => notif.remove(), 300);
               }
          }, 3000);
     }

     // 5️⃣ إضافة أنماط CSS للرسوم المتحركة
     const style = document.createElement('style');
     style.textContent = `
        @keyframes slideInRight {
            from { 
                transform: translateX(100%); 
                opacity: 0; 
            }
            to { 
                transform: translateX(0); 
                opacity: 1; 
            }
        }
        
        @keyframes slideOutRight {
            from { 
                transform: translateX(0); 
                opacity: 1; 
            }
            to { 
                transform: translateX(100%); 
                opacity: 0; 
            }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        
        /* تأثير عند التمرير على الإشعار */
        #cart-notification:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            transition: all 0.3s ease;
        }
    `;
     document.head.appendChild(style);

     // 6️⃣ تحميل عدد السلة عند البدء
     function loadCartCount() {
          fetch('/cart/count')
               .then(response => response.json())
               .then(data => {
                    if (data.count !== undefined) {
                         updateCartBadge(data.count);
                    }
               })
               .catch(error => {
                    console.log('لا يمكن تحميل عدد السلة');
               });
     }

     // تحميل العدد الأولي
     loadCartCount();

     console.log('✅ نظام السلة جاهز');
});

