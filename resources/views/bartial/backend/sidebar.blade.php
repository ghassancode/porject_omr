<div class="pcoded-inner-navbar main-menu">
     <div class="pcoded-navigatio-lavel"></div>
     <ul class="pcoded-item pcoded-left-item">
          <li class="active">
               <a href="{{ route('dashboard') }}">
                    <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                    <span class="pcoded-mtext">لوحة التحكم</span>
               </a>
          </li>
          <li class="active">
               <a href="{{ route('product.home') }}">
                    <span class="pcoded-micon"><i class="feather icon-package"></i></span>
                    <span class="pcoded-mtext">شراء المواد</span>
               </a>
          </li>
         
          <li class="pcoded-hasmenu active">
               <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-layers"></i></span>
                    <span class="pcoded-mtext">ادارة المواد</span>
               </a>
               <ul class="pcoded-submenu">

                    <li class="active">
                         <a href="{{ route('products.index') }}">
                              <span class="pcoded-mtext">قائمة المواد</span>
                         </a>
                    </li>

                    <li class="active">
                         <a href="{{ route('products.create') }}">
                              <span class="pcoded-mtext">اضافة مادة</span>
                         </a>
                    </li>

               </ul>
          </li>
          <li class="active">
               <a href="{{ route('sections.index') }}">
                    <span class="pcoded-micon"><i class="feather icon-sidebar"></i></span>
                    <span class="pcoded-mtext">ادارة الاقسام</span>
               </a>
          </li>
          <li class="active">
               <a href="{{ route('admin.comments.index') }}">
                    <span class="pcoded-micon"><i class="feather icon-message-square"></i></span>
                    <span class="pcoded-mtext">ادارة التعليقات</span>
               </a>
          </li>
          <li class="pcoded-hasmenu active">
               <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                    <span class="pcoded-mtext">ادارة المستخدمين</span>
               </a>
               <ul class="pcoded-submenu">

                    <li class="active">
                         <a href="{{ route('admin.users.index') }}">
                              <span class="pcoded-mtext">قائمة المستخدمين</span>
                         </a>
                    </li>

                    <li class="active">
                         <a href="{{ route('admin.users.create') }}">
                              <span class="pcoded-mtext">اضافة مستخدم</span>
                         </a>
                    </li>

               </ul>
          </li>
          
           <li class="active">
                <a href="{{ route('client.cart.index') }}">
                     <span class="pcoded-micon"><i class="feather icon-shopping-cart"></i></span>
                     <span class="pcoded-mtext">سلة المشتريات</span>
                </a>
           </li>
           <li class="active">
                <a href="{{ route('client.orders.index') }}">
                     <span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
                     <span class="pcoded-mtext">طلباتي</span>
                </a>
           </li>
           @auth
           <li class="active">
                <a href="{{ route('client.favorites.index') }}">
                     <span class="pcoded-micon"><i class="feather icon-heart"></i></span>
                     <span class="pcoded-mtext">المفضلة</span>
                </a>
           </li>
           @endauth
          <li class="pcoded-hasmenu active ">
               <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-aperture rotate-refresh"></i></span>
                    <span class="pcoded-mtext">ادارة العروض</span>
                    <span class="pcoded-badge label label-danger">NEW</span>
               </a>
               <ul class="pcoded-submenu">

                    </li>
                         <a href="menu-bottom.htm">
                              <span class="pcoded-mtext">قائمة المستخدمين</span>
                         </a>
                    </li>
                    </li>
                         <a href="menu-bottom.htm">
                              <span class="pcoded-mtext">اضافة مستخدم</span>
                         </a>
                    </li>
                    <li class=" pcoded-hasmenu">
                         <a href="javascript:void(0)">
                              <span class="pcoded-mtext">Vertical</span>
                         </a>
                         <ul class="pcoded-submenu">
                              <li class=" ">
                                   <a href="menu-static.htm">
                                        <span class="pcoded-mtext">Static Layout</span>
                                   </a>
                              </li>
                              <li class=" ">
                                   <a href="menu-header-fixed.htm">
                                        <span class="pcoded-mtext">Header Fixed</span>
                                   </a>
                              </li>
                              <li class=" ">
                                   <a href="menu-sidebar.htm">
                                        <span class="pcoded-mtext">Sidebar Fixed</span>
                                   </a>
                              </li>

                         </ul>
                    </li>
                    <li class=" pcoded-hasmenu">
                         <a href="javascript:void(0)">
                              <span class="pcoded-mtext">Horizontal</span>
                         </a>
                         <ul class="pcoded-submenu">
                              <li class=" ">
                                   <a href="menu-horizontal-static.htm" target="_blank">
                                        <span class="pcoded-mtext">Static Layout</span>
                                   </a>
                              </li>
                              <li class=" ">
                                   <a href="menu-horizontal-fixed.htm" target="_blank">
                                        <span class="pcoded-mtext">Fixed layout</span>
                                   </a>
                              </li>
                              <li class=" ">
                                   <a href="menu-horizontal-icon.htm" target="_blank">
                                        <span class="pcoded-mtext">Static With Icon</span>
                                   </a>
                              </li>
                              <li class=" ">
                                   <a href="menu-horizontal-icon-fixed.htm" target="_blank">
                                        <span class="pcoded-mtext">Fixed With Icon</span>
                                   </a>
                              </li>
                         </ul>
                    
                    <li class="active">
                         <a href="box-layout.htm" target="_blank">
                              <span class="pcoded-mtext">Box Layout</span>
                         </a>
                    </li>
                    <li class="active">
                         <a href="menu-rtl.htm" target="_blank">
                              <span class="pcoded-mtext">RTL</span>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="pcoded-hasmenu active">
               <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-clipboard"></i></span>
                    <span class="pcoded-mtext">التقارير</span>
               </a>
               <ul class="pcoded-submenu">
                    <li class="">
                         <a href="widget-statistic.htm">
                              <span class="pcoded-mtext">Statistic</span>
                         </a>
                    </li>
                    <li class=" ">
                         <a href="widget-data.htm">
                              <span class="pcoded-mtext">Data</span>
                         </a>
                    </li>
                    <li class="">
                         <a href="widget-chart.htm">
                              <span class="pcoded-mtext">Chart Widget</span>
                         </a>
                    </li>

               </ul>
          </li>
          <li class="active">
               <a href="{{ route('admin.settings.index') }}">
                    <span class="pcoded-micon"><i class="feather icon-menu"></i></span>
                    <span class="pcoded-mtext">أعدادات الموقع</span>
               </a>
          </li>
     </ul>
</div>
<!-- pcoded-trigger -->
