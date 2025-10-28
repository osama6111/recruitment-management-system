@extends('layouts.master')
@section('css')
<!--  Owl-carousel css-->
<link href="{{URL::asset('assets/plugins/owl-carousel/owl.carousel.css')}}" rel="stylesheet" />
<!-- Maps css -->
<link href="{{URL::asset('assets/plugins/jqvmap/jqvmap.min.css')}}" rel="stylesheet">
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="left-content">
						<div>
						  <h2 class="main-content-title tx-24 mg-b-1 mg-b-lg-1">{{ trans('pages/dashboard/default.welcome') }} {{ Auth::user()->name }} {{ trans('pages/dashboard/default.welcome_back') }}  </h2>
						</div>
					</div>
				</div>
				<!-- /breadcrumb -->
@endsection
@section('content')
				<!-- row -->
				<div class="row row-sm">
					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="card overflow-hidden sales-card bg-danger-gradient">
							<div class="pl-3 pt-3 pr-3 pb-2 pt-0">
								<div class="">
									<h6 class="mb-3 tx-12 text-white"> {{  trans('pages/dashboard/default.number_of_compeleted_orders') }} </h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex">
										<div class="">
											<h4 class="tx-20 font-weight-bold mb-1 text-white">{{  \App\Models\Order::complete()->count() }}</h4>
											<p class="mb-0 tx-12 text-white op-7">{{  trans('pages/dashboard/default.throw_every_day') }}</p>
										</div>
										<span class="float-right my-auto mr-auto">
											<i class="fas fa-arrow-circle-up text-white"></i>
											<span class="text-white op-7">100%</span>
										</span>
									</div>
								</div>
							</div>
							<span id="compositeline2" class="pt-1">3,2,4,6,12,14,8,7,14,16,12,7,8,4,3,2,2,5,6,7</span>
						</div>
					</div>
					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="card overflow-hidden sales-card bg-success-gradient">
							<div class="pl-3 pt-3 pr-3 pb-2 pt-0">
								<div class="">
									<h6 class="mb-3 tx-12 text-white">{{  trans('pages/dashboard/default.number_of_monthely_orders') }}</h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex">
										<div class="">
											<h4 class="tx-20 font-weight-bold mb-1 text-white">{{  \App\Models\Order::complete()->whereBetween('created_at', [Carbon\Carbon::now()->subMonth(), \Carbon\Carbon::now()])->count() }}</h4>
											<p class="mb-0 tx-12 text-white op-7"> {{  trans('pages/dashboard/default.throw_this_month') }}</p>
										</div>
										<span class="float-right my-auto mr-auto">
											<i class="fas fa-arrow-circle-up text-white"></i>
											<span class="text-white op-7">{{ number_format(
												(\App\Models\Order::complete()->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))->count() / 
												(\App\Models\Order::count() ?: 1)) * 100, 
												2
											) }}%</span>
										</span>
									</div>
								</div>
							</div>
							<span id="compositeline3" class="pt-1">5,10,5,20,22,12,15,18,20,15,8,12,22,5,10,12,22,15,16,10</span>
						</div>
					</div>
					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="card overflow-hidden sales-card bg-warning-gradient">
							<div class="pl-3 pt-3 pr-3 pb-2 pt-0">
								<div class="">
									<h6 class="mb-3 tx-12 text-white">{{ trans('pages/dashboard/default.number_of_yearsley_orders') }}</h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex">
										<div class="">
											<h4 class="tx-20 font-weight-bold mb-1 text-white">{{ \App\Models\Order::complete()->whereBetween('created_at', [\Carbon\Carbon::now()->subYear(), \Carbon\Carbon::now()])->count() }}											</h4>
											<p class="mb-0 tx-12 text-white op-7">{{  trans('pages/dashboard/default.throw_this_years') }}</p>
										</div>
										<span class="float-right my-auto mr-auto">
											<i class="fas fa-arrow-circle-down text-white"></i>
											<span class="text-white op-7">{{ number_format(
												(\App\Models\Order::complete()
													->whereBetween('created_at', [\Carbon\Carbon::now()->subYear(), \Carbon\Carbon::now()])
													->count() /
												(\App\Models\Order::count() ?: 1)) * 100, 
												2
											) }}%</span>
										</span>
									</div>
								</div>
							</div>
							<span id="compositeline4" class="pt-1">5,9,5,6,4,12,18,14,10,15,12,5,8,5,12,5,12,10,16,12</span>
						</div>
					</div>
					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="card overflow-hidden sales-card bg-primary-gradient">
							<div class="pl-3 pt-3 pr-3 pb-2 pt-0">
								<div class="">
									<h6 class="mb-3 tx-12 text-white">{{ trans('pages/dashboard/default.number_of_users') }}</h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex">
										<div class="">
											<h4 class="tx-20 font-weight-bold mb-1 text-white">{{ \app\Models\user::count() }}</h4>
											<p class="mb-0 tx-12 text-white op-7">{{ trans('pages/dashboard/default.number_of_users_in_system') }}</p>
										</div>
										<span class="float-right my-auto mr-auto">
											<i class="fas fa-arrow-circle-up text-white"></i>
											<span class="text-white op-7"> 100%</span>
										</span>
									</div>
								</div>
							</div>
							<span id="compositeline" class="pt-1">5,9,5,6,4,12,18,14,10,15,12,5,8,5,12,5,12,10,16,12</span>
						</div>
					</div>
				</div>
				<!-- row closed -->

				<!-- row opened -->
				<div class="row row-sm">
					<div class="col-md-12 col-lg-12 col-xl-12">
						<div class="card">
							<div class="card-header bg-transparent pd-b-0 pd-t-20 bd-b-0">
								<div class="d-flex justify-content-between">
									<h4 class="card-title mb-0">{{ trans('pages/dashboard/default.order_status') }}</h4>
									<i class="mdi mdi-dots-horizontal text-gray"></i>
								</div>
								<p class="tx-12 text-muted mb-0">{{ trans('pages/dashboard/default.order_status_and_tracking') }}</p>
							</div>
							<div class="card-body">
								<div class="total-revenue"> 
									<div>
										<h4>{{ $cancel ?? 0 }}</h4>
										<label><span class="bg-warning"></span>{{ trans('pages/dashboard/default.recovered') }}</label>
									</div>
									<div>
									  	<h4>{{ $pending ?? 0 }}</h4>
									  	<label><span class="bg-danger"></span>{{ trans('pages/dashboard/default.stopped') }}</label>
									</div>
									<div>
										<h4>{{ $complete ?? 0 }}</h4>
										<label><span class="bg-primary"></span>{{ trans('pages/dashboard/default.completed') }}</label>
									</div>
								  </div>
								<div id="" class="sales-bar mt-4"> {!! $chartjs->render() !!} </div>
							</div>
						</div>
					</div>
				</div>
				<!-- row closed -->

				<!-- row opened -->
				<div class="row row-sm">

					<div class="col-xl-6 col-md-12 col-lg-6">
						<div class="card">
							<div class="card-header pb-1">
								<h3 class="card-title mb-2">{{ trans('pages/dashboard/default.last_workers_to_be_appointed') }}</h3>
								<p class="tx-12 mb-0 text-muted">{{ trans('pages/dashboard/default.clarification_of_the_last_5_contracted_workers') }}</p>
							</div>
							<div class="product-timeline card-body pt-2 mt-1">
								<ul class="timeline-1 mb-0">
									@foreach ($contract as $c)

									@php
									    $createdAt = \Carbon\Carbon::parse($c->created_at);
    									$timeAgo = $createdAt->diffForHumans();
									@endphp
									<li class="mt-0 mb-0"> <i class="icon-note icons bg-primary-gradient text-white product-icon"></i> <span class="font-weight-semibold mb-4 tx-14 "> {{ $c ->worker->worker_name }} </span> <a href="#" class="float-left tx-11 text-muted">{{ $timeAgo }}</a>
										<p class="mb-0 text-muted tx-12">{{ $c ->order->client->client_name }}</p>
									</li>
									@endforeach

								</ul>
							</div>
						</div>
					</div>

	
					
					<div class="col-xl-6 col-md-12 col-lg-6">
						<div class="card">
							<div class="card-header pb-0">
								<h3 class="card-title mb-2">{{ trans('pages/dashboard/default.last_orders') }}</h3>
								<p class="tx-12 mb-0 text-muted">{{ trans('pages/dashboard/default.comparison_between_completed_and_returned_orders_over_the_last_6_months') }}</p>
							</div>
							<div class="card-body sales-info ot-0 pt-0 pb-0" style="margin-bottom: 95px;">
								<div id="" class="ht-150">{!! $piechartjs->render() !!}</div>
							</div>
						</div>
						@php
    						$totalPayments = $completepaymentOrders + $remainingpaymentOrders;
    						$paidPercentage = $totalPayments > 0 ? ($completepaymentOrders / $totalPayments) * 100 : 0;
    
    						// تقريب النسبة لأقرب مضاعف 10
    						$paidPercentage = round($paidPercentage, -1);
    						$remainingPercentage = 100 - $paidPercentage;
						@endphp
						<div class="card ">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="d-flex align-items-center pb-2">
											<p class="mb-0">{{ trans('pages/dashboard/default.total_of_payment') }}</p>
										</div>
										<h4 class="font-weight-bold mb-2">SAR{{ ' ' . $completepaymentOrders }}</h4>
										<div class="progress progress-style progress-sm">
											<div class="progress-bar bg-primary-gradient wd-{{ round($paidPercentage) }}p" role="progressbar" aria-valuenow="78" aria-valuemin="0" aria-valuemax="78"></div>
										</div>
									</div>
									<div class="col-md-6 mt-4 mt-md-0">
										<div class="d-flex align-items-center pb-2">
											<p class="mb-0">{{ trans('pages/dashboard/default.total_of_remaining') }}</p>
										</div>

										<h4 class="font-weight-bold mb-2">SAR {{ ' ' . $remainingpaymentOrders }}</h4>
										<div class="progress progress-style progress-sm">
											<div class="progress-bar bg-danger-gradient wd-{{ round($remainingPercentage) }}p" role="progressbar"  aria-valuenow="45" aria-valuemin="0" aria-valuemax="45"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- row close -->

				<!-- row opened -->
				<div class="row row-sm row-deck">
	
					<div class="col-md-12 col-lg-12 col-xl-12">
						<div class="card card-table-two">

							<span class="tx-12 tx-muted mb-3 ">{{ trans('pages/dashboard/default.last_5_payments') }}</span>
							<div class="table-responsive country-table">
								<table class="table table-striped table-bordered mb-0 text-sm-nowrap text-lg-nowrap text-xl-nowrap">
									<thead>
										<tr>
											<th class="wd-lg-20p"> {{ trans('pages/clients/labels.client_name') }}</th>
											<th class="wd-lg-20p tx-right">{{ trans('pages/orders/labels.serial_number') }}</th>
											<th class="wd-lg-20p tx-right">{{ trans('pages/orderpayment/labels.comper_payed') }}</th>
											<th class="wd-lg-20p tx-right">{{ trans('pages/orders/labels.order_status_id') }}</th>
											<th class="wd-lg-20p tx-right">{{ trans('pages/orders/labels.interview_counter') }}</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($lastPayments as $lastPayment)

										<tr>
											<td>{{ $lastPayment ->client->client_name }}</td>
											<td class="tx-right tx-medium tx-inverse">{{ $lastPayment ->order->serial_number }}</td>
											<td class="tx-right tx-medium tx-inverse">{{ $lastPayment ->price }}</td>
											<td class="tx-right tx-medium tx-inverse">{{ $lastPayment ->order->sataus->status_name }}</td>
											<td class="tx-right tx-medium tx-danger">{{ $lastPayment ->order->interview->count() }}</td>
										</tr>
										
										@empty
										<tr>
											<td colspan="7">{{ trans('pages/orders/default.No_data_available_to_display') }}</td>
										</tr>


		
										@endforelse

									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
				<!-- /row -->
			</div>
		</div>
		<!-- Container closed -->
@endsection
@section('js')
<!--Internal  Chart.bundle js -->
<script src="{{URL::asset('assets/plugins/chart.js/Chart.bundle.min.js')}}"></script>
<!-- Moment js -->
<script src="{{URL::asset('assets/plugins/raphael/raphael.min.js')}}"></script>
<!--Internal  Flot js-->
<script src="{{URL::asset('assets/plugins/jquery.flot/jquery.flot.js')}}"></script>
<script src="{{URL::asset('assets/plugins/jquery.flot/jquery.flot.pie.js')}}"></script>
<script src="{{URL::asset('assets/plugins/jquery.flot/jquery.flot.resize.js')}}"></script>
<script src="{{URL::asset('assets/plugins/jquery.flot/jquery.flot.categories.js')}}"></script>
<script src="{{URL::asset('assets/js/dashboard.sampledata.js')}}"></script>
<script src="{{URL::asset('assets/js/chart.flot.sampledata.js')}}"></script>
<!--Internal Apexchart js-->
<script src="{{URL::asset('assets/js/apexcharts.js')}}"></script>
<!-- Internal Map -->
<script src="{{URL::asset('assets/plugins/jqvmap/jquery.vmap.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script>
<script src="{{URL::asset('assets/js/modal-popup.js')}}"></script>
<!--Internal  index js -->
<script src="{{URL::asset('assets/js/index.js')}}"></script>
<script src="{{URL::asset('assets/js/jquery.vmap.sampledata.js')}}"></script>	


@endsection