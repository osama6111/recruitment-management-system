@extends('layouts.master')
@section('css')
<style>
	.page-item.active .page-link{
		z-index: 3;
		color: #fff !important  ;
		background-color: #0162e8 !important;
		border-color: #fff !important;
		border-radius: 50%;
		padding: 6px 12px;
	}
	.page-link{
		z-index: 3;
		color: #000000 !important;
		background-color: #fff;
		border-color: #000000;
		border-radius: 50%;
		padding: 6px 12px !important;
	}
	.page-item:first-child .page-link{
		border-radius: 10% !important;
	}
	.page-item:last-child .page-link{
		border-radius: 10% !important;
	}
	.pagination li{
		padding: 3px;
	}
	.disabled .page-link{
		color: #212529 !important;
		opacity: 0.5 !important;
	}
</style>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/ordershare/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/ordershare/default.breadcrumb_curent') }}</span>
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


							{{--  --}}

							<div class="table-responsive country-table">
								<table style="margin-bottom: 20px;" class="table table-striped table-bordered mb-0 text-sm-nowrap text-lg-nowrap text-xl-nowrap">
									<thead>
										<tr>
											<th class="wd-lg-16p"> {{  trans('pages/ordershare/labels.order_num') }}  </th>
											<th class="wd-lg-16p tx-right">  {{  trans('pages/orders/labels.order_date') }}  </t>
											<th class="wd-lg-16p tx-right"> {{  trans('pages/orders/labels.interview_counter') }} </th>
											<th class="wd-lg-16p tx-right"> {{  trans('pages/orders/labels.worker_counter') }} </th>
											<th class="wd-lg-16p tx-right"> {{  trans('pages/orders/labels.order_status_id') }} </th>

											<th class="wd-lg-16p tx-right"> {{  trans('pages/orders/default.processes') }}  </th>

										</tr>
									</thead>
									<tbody>
										@forelse ($orders as $order)
										<tr>
			
											<td>{{ $order ->id }}</td>
											<td>{{ $order ->order_date }}</td>
											<td>{{ $order ->interview_counter }}</td>
											<td>{{ $order ->worker_counter }}</td>
											<td>{{ $order ->sataus->status_name }}</td>
											


											<td>

												<div class="dropdown">
													<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
													data-toggle="dropdown" type="button">  اخـتـر </button>
													<div class="dropdown-menu tx-13">
														<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/ordershare/default.show') }}</a>
														<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/ordershare/default.add_interview') }}</a>
														<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/ordershare/default.add_orders_status') }}</a>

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

								{!! $orders -> withQueryString()->links('vendor.pagination.custom') !!}
							</div>


							{{--  --}}

					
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