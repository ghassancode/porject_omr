<nav class="navbar header-navbar pcoded-header">
     <div class="navbar-wrapper">
     @if($settings->hasActiveNewsTicker())
     <style>
          .news-ticker {
               background-color: {
                     ! ! $settings->news_ticker_bg_color ?? '#f8f9fa' ! !
               }

               ;

               color: {
                     ! ! $settings->news_ticker_color ?? '#333' ! !
               }

               ;
               padding: 5px 0;
               overflow: hidden;
               border-bottom: 1px solid #ddd;
          }

          .news-ticker-content {
               white-space: nowrap;
               animation: ticker 15s linear infinite;
          }

          @keyframes ticker {
               0% {
                    transform: translateX(100%);
               }

               100% {
                    transform: translateX(-100%);
               }
          }

     </style>
     @endif

          @if($settings->hasActiveNewsTicker())
<div class="news-ticker">
    <div class="container">
        <div class="news-ticker-content">
            <i class="icofont icofont-news"></i>
            {!! $settings->news_ticker_content !!}
        </div>
    </div>
</div>
@endif
          
     
          <div class="navbar-logo">
               <a class="mobile-menu d-flex align-items-center justify-content-center" id="mobile-collapse" href="#!" style="float: right !important; margin-left: auto !important; width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #6E65C6, #461be2); box-shadow: 0 4px 8px rgba(0,123,255,0.3); transition: all 0.3s ease;">
                    <i class="feather icon-menu text-white" style="font-size: 20px;"></i>
               </a>
               <a href="{{ route('dashboard') }}">
                    <a href="">
                         <img class="img-fluid" style="padding-left: 30px; width: 100% ;height: auto; padding-right: 30px;" src="{{ asset('assets/admin/files/assets/images/logo11.png')}}" alt="Theme-Logo">
                         {{-- <img class="img-fluid" style="" src="{{ asset('assets/admin/files/assets/images/logo12.png')}}" alt="Theme-Logo"> --}}
                    </a>
               </a>
               <a class="mobile-options">
                    <i class="feather icon-more-horizontal"></i>
               </a>
          </div>

          

          <div class="navbar-container container-fluid">
               <ul class="nav-left">
                    <li class="header-search">
                         <div class="main-search morphsearch-search">
                              <div class="input-group">
                                   <span class="input-group-addon search-close"><i class="feather icon-x"></i></span>
                                   <input type="text" class="form-control">
                                   <span class="input-group-addon search-btn"><i class="feather icon-search"></i></span>
                              </div>
                         </div>
                    </li>
                    <li>
                         <a href="#!" onclick="javascript:toggleFullScreen()">
                              <i class="feather icon-maximize full-screen"></i>
                         </a>
                    </li>
               </ul>
               <ul class="nav-right">
                    {{-- <li class="header-notification">
                         <div class="dropdown-primary dropdown">
                              <div class="dropdown-toggle" data-toggle="dropdown">
                                   <i class="feather icon-bell"></i>
                                   <span class="badge bg-c-pink">5</span>
                              </div>
                              <ul class="show-notification notification-view dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                                   <li>
                                        <h6>Notifications</h6>
                                        <label class="label label-danger">New</label>
                                   </li>
                                   <li>
                                        <div class="media">
                                             <img class="d-flex align-self-center img-radius" src="{{ asset('assets/admin/files/assets/images/avatar-4.jpg') }}" alt="Generic placeholder image">
                    <div class="media-body">
                         <h5 class="notification-user">John Doe</h5>
                         <p class="notification-msg">Lorem ipsum dolor sit amet, consectetuer elit.</p>
                         <span class="notification-time">30 minutes ago</span>
                    </div>
          </div>
          </li>
          <li>
               <div class="media">
                    <img class="d-flex align-self-center img-radius" src="{{ asset('assets/admin/files/assets/images/avatar-3.jpg') }}" alt="Generic placeholder image">
                    <div class="media-body">
                         <h5 class="notification-user">Joseph William</h5>
                         <p class="notification-msg">Lorem ipsum dolor sit amet, consectetuer elit.</p>
                         <span class="notification-time">30 minutes ago</span>
                    </div>
               </div>
          </li>
          <li>
               <div class="media">
                    <img class="d-flex align-self-center img-radius" src="{{ asset('assets/admin/files/assets/images/avatar-4.jpg') }}" alt="Generic placeholder image">
                    <div class="media-body">
                         <h5 class="notification-user">Sara Soudein</h5>
                         <p class="notification-msg">Lorem ipsum dolor sit amet, consectetuer elit.</p>
                         <span class="notification-time">30 minutes ago</span>
                    </div>
               </div>
          </li>
          </ul>
     </div>
     </li> --}}
     <li class="header-notification">
          <div class="dropdown-primary dropdown">
               <div class="displayChatbox dropdown-toggle" data-toggle="dropdown">
                    <i src="{{ route('client.cart.index') }}" class="feather icon-shopping-cart"></i>
                    <span class="badge bg-c-green" id="cart-badge-count">
                         {{ count(session('cart', [])) }}
                    </span>
               </div>
          </div>
     </li>
     <li class="user-profile header-notification">
          <div class="dropdown-primary dropdown">
               <div class="dropdown-toggle" data-toggle="dropdown">
                    <img src="{{ asset('assets/admin/files/assets/images/avatar-4.jpg')}}" class="img-radius" alt="User-Profile-Image">
                    <span>{{(auth('web')->user()->name)}}</span>
                    <i class="feather icon-chevron-down"></i>
               </div>
               <ul class="show-notification profile-notification dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                    <li>
                         <a href="#!">
                              <i class="feather icon-settings"></i> الاعدادات
                         </a>
                    </li>
                    <li>
                         <a href="{{ route('profile.edit') }}">
                              <i class="feather icon-user"></i> الملف الشخصي
                         </a>
                    </li>

                    <li>
                         <form method="POST" action="{{ route('logout') }}">
                              @csrf
                              <a href="auth-normal-sign-in.htm" onclick="event.preventDefault(); this.closest('form').submit();">
                                   <i class="feather icon-log-out"></i> تسجيل خروج
                              </a>
                         </form>
                    </li>
               </ul>

          </div>
     </li>
     </ul>
     </div>
     </div>
</nav>
