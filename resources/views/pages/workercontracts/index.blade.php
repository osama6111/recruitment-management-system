@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/workercontracts/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/workercontracts/default.breadcrumb_curent') }}</span>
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




							<div class="table-responsive country-table">
								<table style="margin-bottom: 20px;" class="table table-striped table-bordered mb-0 text-sm-nowrap text-lg-nowrap text-xl-nowrap">
									<thead>
										<tr>
											<th class="wd-lg-16p"> {{  trans('pages/workercontracts/labels.order_id') }}  </th>
											<th class="wd-lg-16p tx-right">  {{  trans('pages/workercontracts/labels.worker_id') }}  </t>
                                            <th class="wd-lg-16p tx-right">  {{  trans('pages/workercontracts/labels.client_id') }}  </t>
                                            <th class="wd-lg-16p tx-right">  {{  trans('pages/workercontracts/labels.contract_price') }}  </t>
											<th class="wd-lg-16p tx-right">  {{  trans('pages/workercontracts/labels.contract_created') }}  </t>

											<th class="wd-lg-16p tx-right"> {{  trans('pages/workercontracts/default.processes') }}  </th>
										</tr>
									</thead>
									<tbody>
										@forelse ($Employeements as $list)
										<tr>
											<td>{{ $list->order->id }}</td>
											<td>{{ $list->worker->worker_name }}</td>
											<td>{{ $list ->order->client->client_name }}</td>
											<td>{{ $list->contract_price }}</td>
											<td>{{ $list ->contract_created }}</td>

											<td>


												
												
											
											<div class="dropdown dropright">
												<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
												data-toggle="dropdown" type="button">  اخـتـر </button>
												<div class="dropdown-menu" style="top: 10px !important;">
													<form action=" {{ Route('workercontracts.destroy', $list ->id) }} " method="post">
														@method('delete')
														@csrf
	
														<button class="dropdown-item" type="submit"> <i class="las la-eye"></i> {{  trans(key: 'pages/workercontracts/default.delete') }}</button>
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

								{!! $Employeements -> withQueryString()->links('vendor.pagination.custom') !!}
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