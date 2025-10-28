@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/orderrejections/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orderrejections/default.breadcrumb_curent') }}</span>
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

												@if(auth()->user()->can('Order Refunds View Serial Number'))   
												<th class="wd-lg-16p"> {{  trans('pages/orderrejections/labels.order_id') }}  </th>
												@endif
												@if(auth()->user()->can('Order Refunds View Client name'))   
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.client_id') }}  </t>
												@endif
												@if(auth()->user()->can('Order Refunds View Refund Date'))   
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.rejection_date') }}  </t>
												@endif
												@if(auth()->user()->can('Order Refunds View Refund Reason'))   
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.rejection_reason') }}  </t>
												@endif
												@if(auth()->user()->can('Order Refunds View IBAN Number'))   
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.iban_number') }}  </t>
												@endif
												@if(auth()->user()->can('Order Refunds View Bank Name'))  
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.bank_name') }}  </t>
												@endif
												@if(auth()->user()->can('Order Refunds View Download Refund File'))   
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orders/labels.rejection_file') }}  </t>
												@endif
												@if(auth()->user()->can('Order Refunds View Actions'))  
												<th class="wd-lg-16p tx-right"> {{  trans('pages/orderrejections/default.processes') }}  </th>
												@endif

												
											</tr>
										</thead>
										<tbody>
											@forelse ($orderrejections as $orderrejection)
											<tr>
					
												@if(auth()->user()->can('Order Refunds View Serial Number'))   
												<td>{{ $orderrejection ->order->serial_number }}</td>
												@endif
												@if(auth()->user()->can('Order Refunds View Client name'))   
												<td>{{ $orderrejection ->order->client->client_name }}</td>
												@endif
												@if(auth()->user()->can('Order Refunds View Refund Date'))   
												<td>{{ $orderrejection ->rejection_date }}</td>
												@endif
												@if(auth()->user()->can('Order Refunds View Refund Reason'))   
												<td>{{ $orderrejection ->rejection_reason }}</td>
												@endif
												@if(auth()->user()->can('Order Refunds View IBAN Number'))   
												<td>{{ $orderrejection ->iban_number }}</td>
												@endif
												@if(auth()->user()->can('Order Refunds View Bank Name'))  
												<td>{{ $orderrejection ->bank_name }}</td>
												@endif
												@if(auth()->user()->can('Order Refunds View Download Refund File'))   
												<td>
													<a href="{{ route('rejection_file_download', $orderrejection->id) }}">
														<i class="las la-eye" style="font-size: 25px;"></i>
													</a>
												</td>												
												@endif
												@if(auth()->user()->can('Order Refunds View Actions'))  
												<td>	
													<div class="dropdown dropright">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" type="button">  {{  trans('pages/orderrejections/default.choice') }} </button>
														<div class="dropdown-menu" style="top: 10px !important;">
															@if(auth()->user()->can('Order Refunds Change Status'))
															<a class="dropdown-item" href="{{ route('orders.show', $orderrejection->order->id) }}">
																<i class="las la-eye"></i> {{ trans('pages/orders/default.change_status') }}
															</a>
															@endif
															@if(auth()->user()->can('Order Refunds Show Order'))
															<a class="dropdown-item" href="{{ route('show_order', $orderrejection ->order_id) }}">
																<i class="las la-eye"></i> {{ trans('pages/orders/default.show_order') }}
															</a>
															@endif
															@if(auth()->user()->can('Order Refunds Back'))
															<form action="{{ Route('orderrejections.update', $orderrejection ->id) }}" method="post">
															@method('put')
															@csrf
																<button class="dropdown-item" type="submit"> <i class="las la-eye"></i>  {{  trans('pages/ordercompletions/default.back') }} </button> 
															</form>
														@endif
														</div>
													</div>
													</td>												
												@endif

	
	

											</tr>
	
											@empty
												<tr>
													<td colspan="7"> {{  trans('pages/orderrejections/default.No_data_available_to_display') }}</td>
												</tr>
	
	
				
										@endforelse
										</tbody>
									</table>
									{!! $orderrejections -> withQueryString()->links('vendor.pagination.custom') !!}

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



</script>
@endsection