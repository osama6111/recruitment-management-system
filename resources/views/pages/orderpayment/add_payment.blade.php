@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/orderpayment/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orderpayment/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')


            <form action="{{ Route('payment', $orders ->id) }}" method="post" enctype="multipart/form-data">

                @method('put')
                @csrf

                <div class="row row-sm">
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-primary-transparent">
                                        <i class="icon-layers text-primary"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13"></h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1"> {{ $orders ->client->client_name }}   </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-success-transparent">
                                        <i class="icon-rocket text-success"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13"> الـمـدفـوع </h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">{{ $orders ->payment_total }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-danger-transparent">
                                        <i class="icon-paypal text-danger"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13">الـمـتـبـقـي</h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">{{ $orders ->price_total - $orders ->payment_total }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

				<div class="row">
					<div class="col-xl-12">
						<div class="card mg-b-20">
					
							<div class="card-body">


								{{-- start session messages --}}
								@if($errors->any())
								<div class="alert alert-danger">
									<ul>
										@foreach($errors->all() as $error)
											<li> {{ $error }} </li>
										@endforeach
									</ul>
								</div>
							@endif
							{{-- end session messages --}}




                            <div class="row">
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/orderpayment/labels.price') }} </label>
                                        <input type="text" class="form-control" id="price" name="price" >
                                    </div>
                                </div>
                                <div class="col col-lg-6">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/orderpayment/labels.pay_type') }}</p>
                                        <select name="pay_type" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                        <option value="" selected disabled>-- حدد  --</option>
                                            <option value="1">{{  trans('pages/orderpayment/labels.pay_cash') }}</option>
                                            <option value="2">{{  trans('pages/orderpayment/labels.pay_cash') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col col-lg-6" style="display: none">
                                <div class="form-group">
                                    <label for="examplesection1">price_total</label>
                                    <input type="text" class="form-control" id="price_total" name="price_total" value="{{ $orders ->price_total }}">
                                </div>
                            </div>

                            <div class="col col-lg-6" style="display: none">
                                <div class="form-group">
                                    <label for="examplesection1">payment_total</label>
                                    <input type="text" class="form-control" id="payment_total" name="" value="{{ $orders ->payment_total }}">
                                </div>
                            </div>

                            <div class="col col-lg-6" style="display: none">
                                <div class="form-group">
                                    <label for="examplesection1"> validation </label>
                                    <input type="text" class="form-control" id="comperPayed" name="Remaining" >
                                </div>
                            </div>

							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">حفظ</button>
                            </div>
						</div>
					</div>









					

				</div>
            </form>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')

<script>

    var payment_total   = document.querySelector('#payment_total').value;   
    var comperPayed   = document.querySelector('#comperPayed').value;    
    var price_total   = document.querySelector('#price_total').value;    

    var Payed   = document.querySelector('#price');    

 
    if(false != Payed)
    {
        Payed.addEventListener('change', function()
        { 
            var sum = parseFloat(price_total) - parseFloat(payment_total);

            document.getElementById("comperPayed").value = sum;

        }, false);
    }
</script>
@endsection
