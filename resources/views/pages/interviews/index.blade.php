@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/interviews/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/interviews/default.breadcrumb_curent') }}</span>
						</div>
					</div>
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="btn btn-outline-primary btn-block" href="{{ route('interviews.create') }}"> {{  trans('pages/interviews/default.add_interviews') }}  </a>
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
												<th class="wd-lg-16p"> {{  trans('pages/interviews/labels.order_id') }}  </th>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/interviews/labels.date_day') }}  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/interviews/labels.time_day') }}  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/interviews/labels.location_id') }}  </t>
												<th class="wd-lg-16p tx-right">  الإخـتـيـار  </t>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/interviews/labels.interview_type') }}  </t>
	
												<th class="wd-lg-16p tx-right"> {{  trans('pages/interviews/default.processes') }}  </th>
											</tr>
										</thead>
										<tbody>
											@forelse ($interviews as $interview)
											<tr>
												<td>{{ $interview ->order->serial_number }}</td>
												<td>{{ $interview ->date_day }}</td>
												<td>{{ $interview ->time_day }}</td>
	
												
	
												<td>{{ $interview ->location ->location_name }}</td>
												<td> <a class="dropdown-item" href="{{ URL::Route('show_worker_evaluation_list', $interview ->id) }}"> <i class="las la-eye"></i>   اختيار {{ $interview ->worker_lists->count() }} من اصل {{ $interview ->order->worker_counter }}  </a>  </td>
												<td>{{ $interview ->interview_type == 1 ? trans('pages/interviews/labels.interview_type_1') : trans('pages/interviews/labels.interview_type_2') }}</td>
	
	
												
	
	
												<td>
	
	
													
													
												@if ($interview ->close_status != 1)
												
												<div class="dropdown dropright">
													<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
													data-toggle="dropdown" type="button">  اخـتـر </button>
													<div class="dropdown-menu" style="top: 10px !important;">
														{{-- <a class="dropdown-item" href="{{ URL::Route('interviews.show', $interview ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.show') }}</a> --}}
														<form action=" {{ URL::Route('interviews.destroy', $interview ->id) }} " method="post">
															@method('delete')
															@csrf
			
															{{-- <button class="dropdown-item" type="submit"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.delete') }}</button> --}}
	
														</form>
	
	
														
															<a class="dropdown-item" href="{{ Route('interviews.edit', $interview ->id) }}" type="submit"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.edit') }}</a> 
	
	
														
	
														{{-- <a class="dropdown-item" href="{{ Route('sheare', $interview ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.sheare') }}</a> --}}
	
													</div>
												</div>
												
												@endif
	
	 
													 
	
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