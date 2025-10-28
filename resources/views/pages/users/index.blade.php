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
					@if(auth()->user()->can('Create User'))
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="btn btn-outline-primary btn-block" href="{{ route('users.create') }}">{{  trans('pages/users/default.add_users') }} </a>
						</div>
					</div>
					@endif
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

								<div class="col-xl-12">
									<div class="card mg-b-20">
								
										<div class="card-body">
											<div class="table-responsive">
												<table id="example1" class="table key-buttons text-md-nowrap">
													<thead>
														<tr>

															@if(auth()->user()->can('Users View User Name'))   
															<th class="border-bottom-0">{{  trans('pages/users/labels.name') }}</th>
															@endif
															@if(auth()->user()->can('Users View Email'))   
															<th class="border-bottom-0"> {{  trans('pages/users/labels.email') }} </th>
															@endif
															@if(auth()->user()->can('Users View User Group'))   
															<th class="border-bottom-0">{{  trans('pages/users/labels.roles') }}</th>
															@endif
															@if(auth()->user()->can('Users View Actions'))   
															<th class="border-bottom-0"> {{  trans('pages/users/default.processes') }}</th>
															@endif

														</tr>
													</thead>
													<tbody>
													
													@foreach ($users as $user)
													
														<tr>

															@if(auth()->user()->can('Users View User Name'))   
															<td>{{ $user ->name}}</td>
															@endif
															@if(auth()->user()->can('Users View Email'))   
															<td>{{ $user ->email}}</td>
															@endif
															@if(auth()->user()->can('Users View User Group'))   
															<td>
																@if(!empty($user->getRoleNames()))
																	@foreach($user->getRoleNames() as $v)
																		<span class="badge badge-pill badge-success text-dark">{{ $v }}</span>
																	@endforeach
																@endif        
															</td>															
															@endif
															@if(auth()->user()->can('Users View Actions'))   
															<th class="border-bottom-0"> {{  trans('pages/users/default.processes') }}</th>
															@endif

															<td>
																<div class="dropdown dropdown-item">
																	<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
																	data-toggle="dropdown" id="dropdownMenuButton" type="button"> {{  trans('pages/users/default.processes') }} <i class="fas fa-caret-down ml-1"></i></button>
																	<div  class="dropdown-menu tx-13">
																		@if(auth()->user()->can('Show User'))
																		<a  href="{{ route('users.show',$user->id) }}" class="btn btn-outline-success dropdown-item"><i class="las la-eye"></i> {{  trans('pages/users/default.show') }}  </a>																			
																		@endif
																		@if(auth()->user()->can('Edit User'))
																		<a  href="{{ route('users.edit',$user->id) }}" class="btn btn-outline-success dropdown-item"><i class="las la-edit"></i> {{  trans('pages/users/default.edit') }}   </a>				
																		@endif
																		@if(auth()->user()->can('Delete User'))
																		<form action=" {{ URL::Route('users.destroy', $user ->id) }} " method="post">
																			@method('delete')
																			@csrf
																			<button class="dropdown-item" type="submit"> <i class="las la-trash"></i> {{  trans('pages/users/default.delete') }} </button>
																		</form>
																		@endif
																	</div>
																</div>
															</td>
														</tr>
								
								
								
														
			
								
													@endforeach
								
													</tbody>
												</table>
											</div>
										</div>
									</div>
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