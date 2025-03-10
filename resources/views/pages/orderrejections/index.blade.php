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
	
												<th class="wd-lg-16p"> {{  trans('pages/orderrejections/labels.order_id') }}  </th>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.client_id') }}  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.rejection_date') }}  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.rejection_reason') }}  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.iban_number') }}  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/orderrejections/labels.bank_name') }}  </t>
												<th class="wd-lg-16p tx-right"> {{  trans('pages/orderrejections/default.processes') }}  </th>
												
											</tr>
										</thead>
										<tbody>
											@forelse ($orderrejections as $orderrejection)
											<tr>
					
												<td>{{ $orderrejection ->order_id }}</td>
												<td>{{ $orderrejection ->order->client->client_name }}</td>
												<td>{{ $orderrejection ->rejection_date }}</td>
												<td>{{ $orderrejection ->rejection_reason }}</td>
												<td>{{ $orderrejection ->iban_number }}</td>
												<td>{{ $orderrejection ->bank_name }}</td>
	
	
												<td>
	
	
																					
												<div class="dropdown dropright">
													<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
													data-toggle="dropdown" type="button">  اخـتـر </button>
													<div class="dropdown-menu" style="top: 10px !important;">
							
	
															<form action="{{ Route('orderrejections.update', $orderrejection ->id) }}" method="post">
	
															@method('put')
															@csrf
																<button class="dropdown-item" type="submit"> <i class="las la-eye"></i>  استرجاع </button> 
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



</script>
@endsection