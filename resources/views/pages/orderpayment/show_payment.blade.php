@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/orders/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orders/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')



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

							<div class="table-responsive country-table">
								<table style="margin-bottom: 20px;" class="table table-striped table-bordered mb-0 text-sm-nowrap text-lg-nowrap text-xl-nowrap">
									<thead>
										<tr>
											<th class="wd-lg-16p"> دفع  </th>
											<th class="wd-lg-16p tx-right">  نوع الدفع  </t>
											<th class="wd-lg-16p tx-right"> بتاريخ </th>

											<th class="wd-lg-16p tx-right"> {{  trans('pages/orders/default.processes') }}  </th>
										</tr>
									</thead>
									<tbody>
										@forelse ($payments as $payment)
										<tr>
											<td>{{ $payment ->price }}</td>
											<td>{{ $payment ->pay_type  }}</td>
											<td>{{ $payment ->pay_date  }}</td>
					


											


											<td>


												<div class="dropdown">
													<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
													data-toggle="dropdown" type="button">  اخـتـر </button>
													<div class="dropdown-menu tx-13">
														<form action=" {{ URL::Route('payment_delete', $payment ->id) }} " method="post">
															@method('put')
															@csrf
			
															<button class="dropdown-item" type="submit"> <i class="las la-eye"></i> {{  trans(key: 'pages/orders/default.delete') }}</button>

														</form>
														

													</div>
												</div>
												

											</td>
										</tr>

										@empty
											<tr>
												<td colspan="7"> لا تـوجـد بـيـانـات لـعـرضـهـا </td>
											</tr>


			
									@endforelse
									</tbody>
								</table>

							</div>


							</div>
						</div>
					</div>









					

				</div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<script>

// <script>

// $('#options').on('click','li', function(e) {
// $('#dropdown').click();

// var element = $(this).html();
// var i = $('i', element).attr('class');

// var val = "<i class='"+i+"'></i> &nbsp;";
// $('#options-display').html(val + $(this).data('value') );
// });
// 

// var select = document.querySelector('select');


// select.addEventListener('change', function() {
//   var url = this.value;
//   window.open(url, '_blank');
// });


</script>
@endsection