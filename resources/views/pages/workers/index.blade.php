@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/workers/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/workers/default.breadcrumb_curent') }}</span>
						</div>
					</div>
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="btn btn-outline-primary btn-block" href="{{ route('workers.create') }}"> {{  trans('pages/workers/default.add_worker') }}  </a>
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
												<th class="wd-lg-16p"> {{  trans('pages/workers/labels.worker_name') }}  </th>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/workers/labels.residence_num') }}  </t>
												<th class="wd-lg-16p tx-right"> {{  trans('pages/workers/labels.residence_date') }} </th>
												<th class="wd-lg-16p tx-right"> {{  trans('pages/workers/labels.residence_status_id') }} </th>
												<th class="wd-lg-16p tx-right"> {{  trans('pages/workers/default.processes') }}  </th>
											</tr>
										</thead>
										<tbody>
											@forelse ($workers as $worker)
											<tr>
				
												<td>{{ $worker ->worker_name }}</td>
												<td>{{ $worker ->residence_num }}</td>
												<td>{{ $worker ->residence_date }}</td>
												<td>{{ $worker ->residence_status->residence_status_name }}</td>
												
	
	
												<td>
	
	
													<div class="dropdown">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" type="button">  اخـتـر </button>
														<div class="dropdown-menu tx-13">
															<a class="dropdown-item btn btn-sm btn-info" href="{{ Route('workers.show', $worker ->id) }}"> <i class="las la-eye"></i> {{  trans('pages/workers/default.show') }}</a>
															<a class="dropdown-item btn btn-sm btn-info" href="{{ Route('workers.edit', $worker ->id) }}"> <i class="las la-pen"></i> {{  trans('pages/workers/default.edit') }}</a>
	
															<form id="deleteForm" action="{{ URL::Route('workers.destroy', $worker->id) }}" method="post">
																@method('delete')
																@csrf

																<button class="dropdown-item btn btn-sm btn-info"> <i class="las la-trash"></i> حذف </button>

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
@endsection