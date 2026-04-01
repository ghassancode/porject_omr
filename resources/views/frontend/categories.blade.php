<x-guest-layout>

    <!-- nav Start -->
    <div class="container-fluid">
        <div class="row border-top px-xl-5 ">

            <div class="col-lg-9">
                @include('bartial.frontend.nav')
            </div>
        </div>
    </div>
    <!-- nav end -->

    <!-- Categories Start -->
    @include('bartial.frontend.categories')
    <!-- Categories End -->



</x-guest-layout>
