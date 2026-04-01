<!-- Cart Start -->
<div class="container-fluid pt-5">
     <div class="text-center mb-4">
          <h2 class="section-title px-5"><span class="px-2">سلة المشتريات</span></h2>
     </div>
     <div class="row px-xl-5">
          <div class="col-lg-8 table-responsive mb-5">
               <table class="table table-bordered text-center mb-0">
                    <thead class="bg-secondary text-dark">
                         <tr>
                              <th>المواد</th>
                              <th>السعر</th>
                              <th>الكمية</th>
                              <th>المجموع</th>
                              <th>حذف</th>
                         </tr>
                    </thead>
                    <tbody class="align-middle">
                         @foreach ($cartItems as $item)
                          {{-- cart_id : {{$item->cart_id}},<br>
                          product_id : {{$item->product_id}},<br>
                          quantity : {{$item->quantity}},<br>
                          unit_type : {{$item->unit_type}},<br>
                          price_per_unit : {{$item->price_per_unit}},<br>
                          total_price : {{$item->total_price}},<br>
                          options : {{$item->options}}<br> --}}
                         <tr>
                              <td class="align-middle"><img src="img/product-1.jpg" alt="" style="width: 50px;"> {{ $item->product->name }}</td>
                              <td class="align-middle">${{ $item->price_per_unit }}</td>
                              <td class="align-middle">
                                   <div class="input-group quantity mx-auto" style="width: 100px;">
                                        <div class="input-group-btn">
                                             <button class="btn btn-sm btn-primary btn-minus">
                                                  <i class="fa fa-minus"></i>
                                             </button>
                                        </div>
                                        <input type="text" class="form-control form-control-sm bg-secondary text-center" value="{{ $item->quantity }}">
                                        <div class="input-group-btn">
                                             <button class="btn btn-sm btn-primary btn-plus">
                                                  <i class="fa fa-plus"></i>
                                             </button>
                                        </div>
                                   </div>
                              </td>
                              <td class="align-middle">${{ $item->total_price }}</td>
                              <td class="align-middle"><button class="btn btn-sm btn-primary"><i class="fa fa-times"></i></button></td>
                         </tr>
                         @endforeach


                    </tbody>
               </table>
          </div>
          <div class="col-lg-4">
               <form class="mb-5" action="">
                    <div class="input-group">
                         <input type="text" class="form-control p-4" placeholder="Coupon Code">
                         <div class="input-group-append">
                              <button class="btn btn-primary">كوبون الخصم</button>
                         </div>
                    </div>
               </form>
               <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                         <h4 class="font-weight-semi-bold m-0">تفاصيل الفاتورة</h4>
                    </div>
                    <div class="card-body">
                         <div class="d-flex justify-content-between mb-3 pt-1">
                              <h6 class="font-weight-medium">مبلغ إجمالي </h6>
                              <h6 class="font-weight-medium">${{ $cart->total_price }}</h6>
                         </div>
                         <div class="d-flex justify-content-between">
                              <h6 class="font-weight-medium">شحن</h6>
                              <h6 class="font-weight-medium">$10</h6>
                         </div>
                    </div>
                    <div class="card-footer border-secondary bg-transparent">
                         <div class="d-flex justify-content-between mt-2">
                              <h5 class="font-weight-bold">المجموع</h5>
                              <h5 class="font-weight-bold">$160</h5>
                         </div>
                         <button class="btn btn-block btn-primary my-3 py-3">تكملة الدفع</button>
                    </div>
               </div>
          </div>
     </div>
</div>
<!-- Cart End -->
