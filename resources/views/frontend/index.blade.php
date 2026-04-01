<x-guest-layout>

    <!-- nav Start -->
    <div class="container-fluid mb-5">
        <div class="row border-top px-xl-5 ">

            <!-- catigory Start -->
            @include('bartial.frontend.catigory-bar')
            <!-- catigory end -->

            <div class="col-lg-9">
                @include('bartial.frontend.nav')
                @include('bartial.frontend.nav-slide')
            </div>
        </div>
    </div>
    <!-- nav end -->

    <!-- Featured Start -->
    @include('bartial.frontend.featured')
    <!-- Featured End -->


    <!-- Categories Start -->
    @include('bartial.frontend.categories')
    <!-- Categories End -->


    <!-- Offer Start -->
    @include('bartial.frontend.offer')
    <!-- Offer End -->


    <!-- Products Start -->
    @include('bartial.frontend.products')
    <!-- Products End -->


    <!-- Products Start -->
    @include('bartial.frontend.arrived')
    <!-- Products End -->

</x-guest-layout>
