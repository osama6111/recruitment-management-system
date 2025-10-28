@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/ordercompletions/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/ordercompletions/default.breadcrumb_curent') }}</span>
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
												@if(auth()->user()->can('Order Completions View Serial Number'))  
												<th class="wd-lg-14p"> {{  trans('pages/orders/labels.serial_number') }}  </th>
												@endif
												@if(auth()->user()->can('Order Completions View Client Name'))  
												<th class="wd-lg-14p">  {{  trans('pages/ordercompletions/labels.client_id') }}  </t>
												@endif
												@if(auth()->user()->can('Order Completions View Company'))  
												<th class="wd-lg-14p">{{ trans('pages/clients/labels.company') }}</th>
												@endif
												@if(auth()->user()->can('Order Completions View Order Location')) 
												<th class="wd-lg-14p">{{ trans('pages/orders/labels.client_nationality') }}</th>
												@endif
												@if(auth()->user()->can('Order Completions View Completion Date'))  
												<th class="wd-lg-14p">  {{  trans('pages/ordercompletions/labels.completion_date') }}  </t>
												@endif
												@if(auth()->user()->can('Order Completions View Total Paid'))  
												<th class="wd-lg-14p">  {{  trans('pages/ordercompletions/labels.total_paid') }}  </t>
												@endif
												@if(auth()->user()->can('Order Completions View Actions')) 
												<th class="wd-lg-14p"> {{  trans('pages/ordercompletions/default.processes') }}  </th>
												@endif
											</tr>
										</thead>
										<tbody>
											@forelse ($ordercompletions as $ordercompletion)
											<tr>

												@if(auth()->user()->can('Order Completions View Serial Number'))  
												<td>{{ $ordercompletion ->order->serial_number }}</td>
												@endif
												@if(auth()->user()->can('Order Completions View Client Name'))  
												<td>{{ $ordercompletion ->order->client->client_name }}</td>
												@endif
												@if(auth()->user()->can('Order Completions View Company'))  
												<td>{{ $ordercompletion->order->client->company }}</td>
												@endif
												@if(auth()->user()->can('Order Completions View Order Location')) 
												<td>{{ $ordercompletion->order->client_nationality }}</td>
												@endif
												@if(auth()->user()->can('Order Completions View Completion Date'))  
												<td>{{ $ordercompletion ->completion_date }}</td>
												@endif
												@if(auth()->user()->can('Order Completions View Total Paid'))  
												<td>{{ $ordercompletion ->total_paid }}</td>
												@endif
												@if(auth()->user()->can('Order Completions View Actions')) 
												<td>
																					
													<div class="dropdown dropright">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" type="button">  {{  trans('pages/ordercompletions/default.choice') }} </button>
														<div class="dropdown-menu" style="top: 10px !important;">
															@if(auth()->user()->can('Orders View Status'))
															<a class="dropdown-item" href="{{ route('orders.show', $ordercompletion->order->id) }}">
																<i class="las la-eye"></i> {{ trans('pages/orders/default.change_status') }}
															</a>
															@endif

															@if(auth()->user()->can('Order Completions Back'))

															<form action="{{ route('ordercompletions.update', $ordercompletion->id) }}" method="POST">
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
													<td colspan="7"> {{  trans('pages/ordercompletions/default.No_data_available_to_display') }}</td>
												</tr>
	
	
				
										@endforelse
										</tbody>
									</table>
									{!! $ordercompletions -> withQueryString()->links('vendor.pagination.custom') !!}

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