<nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                <a href="" class="text-decoration-none d-block d-lg-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold"><span
                            class="text-primary font-weight-bold border px-3 mr-1">E</span>Shopper</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav mr-auto py-0">
                        <a href="{{route('home')}}" class="nav-item nav-link active">الرئيسية</a>
                        <a href="{{route('categories')}}" class="nav-item nav-link">الاقسام</a>
                        <a href="{{route('products')}}" class="nav-item nav-link">المواد</a>
                        {{--
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="cart.html" class="dropdown-item">Shopping Cart</a>
                                <a href="checkout.html" class="dropdown-item">Checkout</a>
                            </div>
                        </div>
                         --}}
                        <a href="contact.html" class="nav-item nav-link">من نحن</a>
                        <a href="contact.html" class="nav-item nav-link">الاتصال بنا</a>
                    </div>
                    <div class="navbar-nav ml-auto py-0 pl-10 mx-5">
                        @if (Route::has('login'))

                            @auth
                                <a href="{{ url('/dashboard') }}" class="nav-item nav-link">
                                    لوحة التحكم
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="nav-item nav-link">
                                    تسجيل دخول
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="nav-item nav-link">
                                        تسجيل مستخدم
                                    </a>
                                @endif
                            @endauth

                        @endif

                        @if (Route::has('login'))
                            <div class="h-14.5 hidden lg:block"></div>
                        @endif
                    </div>
                </div>
            </nav>
