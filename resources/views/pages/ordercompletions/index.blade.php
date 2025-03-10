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
												<th class="wd-lg-16p"> {{  trans('pages/ordercompletions/labels.order_id') }}  </th>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/ordercompletions/labels.client_id') }}  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/ordercompletions/labels.completion_date') }}  </t>
													<th class="wd-lg-16p tx-right">  {{  trans('pages/ordercompletions/labels.total_paid') }}  </t>
	
												<th class="wd-lg-16p tx-right"> {{  trans('pages/ordercompletions/default.processes') }}  </th>
											</tr>
										</thead>
										<tbody>
											@forelse ($ordercompletions as $ordercompletion)
											<tr>
												<td>{{ $ordercompletion ->order_id }}</td>
												<td>{{ $ordercompletion ->order->client->client_name }}</td>
												<td>{{ $ordercompletion ->completion_date }}</td>
												<td>{{ $ordercompletion ->total_paid }}</td>
	
												<td>
	
	
																					
												<div class="dropdown dropright">
													<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
													data-toggle="dropdown" type="button">  اخـتـر </button>
													<div class="dropdown-menu" style="top: 10px !important;">
							
	
															<form action="{{ Route('ordercompletions.update', $ordercompletion ->id) }}" method="post">
	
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