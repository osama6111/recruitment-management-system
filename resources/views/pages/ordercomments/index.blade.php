@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/ordercomments/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/ordercomments/default.breadcrumb_curent') }}</span>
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
												@if(auth()->user()->can('Order Pendings View Serial Number'))   
												<th class="wd-lg-14p"> {{  trans('pages/ordercomments/labels.order_id') }}  </th>
												@endif
												@if(auth()->user()->can('Order Pendings View Client Name'))  
												<th class="wd-lg-14p">  {{  trans('pages/ordercomments/labels.client_id') }}  </t>
												@endif
												@if(auth()->user()->can('Order Pendings View Company'))   
												<th class="wd-lg-14p">{{ trans('pages/clients/labels.company') }}</th>
												@endif
												@if(auth()->user()->can('Order Pendings View Order Location'))   
												<th class="wd-lg-14p">{{ trans('pages/orders/labels.client_nationality') }}</th>
												@endif
												@if(auth()->user()->can('Order Pendings View Reason'))   
												<th class="wd-lg-14p">  {{  trans('pages/ordercomments/labels.comment') }}  </t>
												@endif
												@if(auth()->user()->can('Order Pendings View Pending Date'))   
												<th class="wd-lg-14p">  {{  trans('pages/ordercomments/labels.comment_date') }}  </t>
												@endif
												@if(auth()->user()->can('Order Pendings View Actions'))  
												<th class="wd-lg-14p"> {{  trans('pages/ordercomments/default.processes') }}  </th>
												@endif
											</tr>
										</thead>
										<tbody>
											@forelse ($ordercomments as $ordercomment)
											<tr>


												@if(auth()->user()->can('Order Pendings View Serial Number'))   
												<td>{{ $ordercomment ->order->serial_number }}</td>
												@endif
												@if(auth()->user()->can('Order Pendings View Client Name'))  
												<td>{{ $ordercomment ->order->client->client_name }}</td>
												@endif
												@if(auth()->user()->can('Order Pendings View Company'))   
												<td>{{ $ordercomment->order->client->company }}</td>
												@endif
												@if(auth()->user()->can('Order Pendings View Order Location'))   
												<td>{{ $ordercomment->order->client_nationality }}</td>
												@endif
												@if(auth()->user()->can('Order Pendings View Reason'))   
												<td>{{ $ordercomment ->comment }}</td>
												@endif
												@if(auth()->user()->can('Order Pendings View Pending Date'))   
												<td>{{ $ordercomment ->created_at }}</td>
												@endif
												@if(auth()->user()->can('Order Pendings View Actions'))  
												<td>																				
													<div class="dropdown dropright">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" type="button">  {{  trans('pages/ordercomments/default.choice') }} </button>
														<div class="dropdown-menu" style="top: 10px !important;">
															
																@if(auth()->user()->can('Orders View Status'))
																<a class="dropdown-item" href="{{ route('orders.show', $ordercomment->order->id) }}">
																	<i class="las la-eye"></i> {{ trans('pages/orders/default.change_status') }}
																</a>
																@endif
																@if(auth()->user()->can('Order Pendings New Payment'))
																<a class="dropdown-item" href="{{ URL::Route('show_payment', $ordercomment ->order_id) }}"> <i class="las la-eye"></i> {{ trans('pages/orderpayment/default.add_payment') }} </a>
																@endif

																@if(auth()->user()->can('Order Pendings Back'))

																<form action="{{ route('ordercomments.update', $ordercomment->id) }}" method="POST">
																	@csrf
																	@method('PUT')

																	<button class="dropdown-item" type="submit"><i class="fas fa-edit"></i> Back</button>
																	
																<form>																
																@endif


														</div>
													</div>
												</td>												
												@endif
												

											</tr>
											@empty
												<tr>
													<td colspan="7"> {{  trans('pages/ordercomments/default.No_data_available_to_display') }}</td>
												</tr>
										@endforelse
										</tbody>
										{!! $ordercomments -> withQueryString()->links('vendor.pagination.custom') !!}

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



</script>
@endsection