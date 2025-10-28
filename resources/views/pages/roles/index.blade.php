@extends('layouts.master')
@section('css')

@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/roles/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/roles/default.breadcrumb_curent') }}</span>
						</div>
					</div>
					@if(auth()->user()->can('Create Roles'))
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="btn btn-outline-primary btn-block" href="{{ route('roles.create') }}">{{  trans('pages/roles/default.add_roles') }} </a>
						</div>
					</div>
					@endif
				</div>
				<!-- breadcrumb -->
@endsection



@section('content')
				<!-- row -->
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
								<div class="table-responsive">
									<table id="example1" class="table key-buttons text-md-nowrap">
										<thead>
											<tr>
												@if(auth()->user()->can('Roles View Group Name'))   
												<th class="border-bottom-0">{{  trans('pages/roles/labels.name') }}</th>
												@endif
												@if(auth()->user()->can('Roles View Actions'))   
												<th class="border-bottom-0"> {{  trans('pages/roles/default.processes') }}</th>
												@endif
											</tr>
										</thead>
										<tbody>
										
                                        @foreach ($roles as $key => $role)
										
											<tr>

												@if(auth()->user()->can('Roles View Group Name'))   
                                                <td>{{ $role->name }}</td>
												@endif
												@if(auth()->user()->can('Roles View Actions'))   
												<td>
													<div class="dropdown dropdown-item">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" id="dropdownMenuButton" type="button"> {{  trans('pages/roles/default.processes') }} <i class="fas fa-caret-down ml-1"></i></button>
														<div  class="dropdown-menu tx-13">
															@if(auth()->user()->can('Show Roles'))
															<a  href="{{ route('roles.show', $role->id) }}" class="btn btn-outline-success dropdown-item"><i class="las la-eye"></i> {{  trans('pages/roles/default.show_roles') }}  </a>		
															@endif
															@if(auth()->user()->can('Edit Roles'))
                                                            <a  href="{{ route('roles.edit', $role->id) }}" class="btn btn-outline-success dropdown-item"><i class="las la-edit"></i> {{  trans('pages/roles/default.edit_roles') }}   </a>	
                                                            @endcan
															@if(auth()->user()->can('Delete Roles'))
															<form action="{{ route('roles.destroy', $role->id) }}" method="post">
																@csrf
																@method('DELETE')
																<button class="dropdown-item" type="submit">
																	<i class="las la-trash"></i> {{ trans('pages/roles/default.delete_roles') }}
																</button>

															</form>
                                                             @endcan			
														</div>
													</div>
												</td>												
												@endif

											</tr>



											
	

										@endforeach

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

