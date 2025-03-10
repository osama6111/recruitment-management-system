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
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="btn btn-outline-primary btn-block" href="{{ route('orders.create') }}"> {{  trans('pages/orders/default.add_orders') }}  </a>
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

							<div class="row">
								<div class="table-responsive">
									<table class="table text-md-nowrap" id="example1">
										<thead>
											<tr>
												<th class="wd-lg-16p"> {{  trans('pages/orders/labels.client_id') }}  </th>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orders/labels.order_date') }}  </t>
												<th class="wd-lg-16p tx-right"> {{  trans('pages/orders/labels.order_status_id') }} </th>
												<th class="wd-lg-16p tx-right"> قـيـمة الـطلب </th>
												<th class="wd-lg-16p tx-right"> الـمـدفـوع  </th>
												<th class="wd-lg-16p tx-right"> الـمـتـبـقـي  </th>
	
												<th class="wd-lg-16p tx-right"> {{  trans('pages/orders/default.processes') }}  </th>
											</tr>
										</thead>
										<tbody>
											@forelse ($orders as $order)
											<tr>
												<td>{{ $order ->client->client_name }}</td>
												<td>{{ $order ->order_date }}</td>
												<td>{{ $order ->sataus->status_name }}</td>
												<td>{{ \App\Models\OrderDetail::where('order_id', '=', $order ->id)->sum('order_price_total') }}</td>
												<td>{{ \App\Models\OrderPayment::where('order_id', '=', $order ->id)->sum('price') }}</td>
												<td>{{ \App\Models\OrderDetail::where('order_id', '=', $order ->id)->sum('order_price_total') - \App\Models\OrderPayment::where('order_id', '=', $order ->id)->sum('price')  }}</td>
	
	
												
	
	
												<td>
													<div class="dropdown">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" type="button">  اخـتـر </button>
														<div class="dropdown-menu tx-13">
															<a class="dropdown-item btn btn-sm btn-info" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i>  تـغـيـيـر الـحـالـة </a>
															<a class="dropdown-item btn btn-sm btn-info" href="{{ URL::Route('add_payment', $order ->id) }}"> <i class="las la-eye"></i>  سداد  </a>
															<a class="dropdown-item btn btn-sm btn-info" href="{{ URL::Route('orders.edit', $order ->id) }}"> <i class="fas fa-edit"></i>  نعديل  </a>
															<form id="deleteForm" action="{{ URL::Route('orders.destroy', $order->id) }}" method="post" style="display: none;">
																@method('delete')
																@csrf
																<a class="dropdown-item btn btn-sm btn-info" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="fas fa-trash text-danger"></i>  حذف الطلب  </a>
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