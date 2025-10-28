@extends('layouts.master')
@section('css')


@endsection
@section('page-header')
<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto">{{  trans('pages/users/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/users/default.breadcrumb_curent') }}</span>
			</div>
		</div>
		<div class="d-flex my-xl-auto right-content">
			<div class="mb-0 mb-xl-0">
				<a class="btn btn-outline-primary btn-block" href="{{ route('users.index') }}"> {{  trans('pages/users/default.back') }}  </a>
			</div>
		</div>
	</div>
<!-- breadcrumb -->
@endsection



@section('content')
				<!-- row -->
				<div class="row">

					<div class="col-xl-12">
						<div class="card mg-b-20">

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
	
							<div class="card-body">
								
								<div class="table-responsive">
									<table id="example1" class="table key-buttons text-md-nowrap">
										<thead>
											<tr>
												<th class="border-bottom-0"> {{  trans('pages/users/labels.name') }}</th>
												<th class="border-bottom-0">{{  trans('pages/users/labels.email') }} </th>
												<th class="border-bottom-0"> {{  trans('pages/users/labels.roles') }}</th>
											</tr>
										</thead>
										<tbody>
										
										
											<tr>
												<td>{{ $user ->name}}</td>
												<td>{{ $user ->email}}</td>
												<td>
                                                    @if(!empty($user->getRoleNames()))
                                                        @foreach($user->getRoleNames() as $v)
                                                            <span class="badge badge-pill badge-success text-dark">{{ $v }}</span>
                                                        @endforeach
                                                    @endif        
                                                </td>
											</tr>




										</tbody>
									</table>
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




<!--  -->
