@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
	<div class="my-auto">
		<div class="d-flex">
			<h4 class="content-title mb-0 my-auto">{{  trans('pages/residences/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/residences/default.breadcrumb_curent') }}</span>
		</div>
	</div>
	@if(auth()->user()->can('Create Igama'))
	<div class="d-flex my-xl-auto right-content">
		<div class="mb-3 mb-xl-0">
			<a class="modal-effect btn btn-outline-primary btn-block" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8"> {{  trans('pages/residences/default.add_residences') }}  </a>
		</div>
	</div>
	@endif
</div>
<!-- breadcrumb -->
@endsection
@section('content')


<!--Start Modal Create -->
<div class="modal" id="modaldemo8">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content modal-content-demo">
			<div class="modal-header">
				<h6 class="modal-title">  {{  trans('pages/residences/default.add_residences') }}   </h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
			</div>
			<form action="{{ Route('residences.store') }}" method="post" >
			@method('post')
            @csrf
            <div class="modal-body">
				<div class="row">
					<div class="col col-lg-12">
						<div class="form-group">
							<label for="examplesection1">{{  trans('pages/residences/labels.residence_name') }} </label>
							<input type="text" class="form-control" id="residence_name" name="residence_status_name" >
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn ripple btn-primary" type="submit">{{  trans('pages/clients/default.submit') }}</button>
				<button class="btn ripple btn-secondary" data-dismiss="modal" type="button">{{  trans('pages/clients/default.close') }}</button>
			</div>
			</form>
		</div>
	</div>
</div>

<!--End Modal Create -->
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
									@if(auth()->user()->can('Igama View Igam status Name'))  
									<th class="wd-lg-16p"> {{  trans('pages/residences/labels.residence_name') }}  </th>
									@endif
									@if(auth()->user()->can('Igama View Actions'))  
									<th class="wd-lg-16p tx-right"> {{  trans('pages/residences/default.processes') }}  </th>
									@endif
								</tr>
							</thead>
							<tbody>
								@forelse ($residences as $residence)
								<tr>

									@if(auth()->user()->can('Igama View Igam status Name'))  
									<td>{{ $residence ->residence_status_name }}</td>
									@endif
									@if(auth()->user()->can('Igama View Actions'))  
									<td>
										<div class="dropdown">
											<button class="btn ripple btn-primary" data-toggle="dropdown" type="button">  {{  trans('pages/residences/default.choice') }} </button>
											<div class="dropdown-menu tx-13">

												@if(auth()->user()->can('Edit Igama'))  
												<a class="dropdown-item modal-effect btn btn-sm btn-info"  data-target="#edit{{$residence->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8edit"> <i class="las la-edit"></i> {{  trans(key: 'pages/residences/default.edit') }}</a>
												@endif
												@if(auth()->user()->can('Delete Igama'))  
												<form id="deleteForm" action="{{ URL::Route('residences.destroy', $residence->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/residences/default.warnig_residences') }}')">
												@method('delete')
												@csrf
													<button class="dropdown-item btn btn-sm btn-info"> <i class="las la-trash"></i> {{  trans(key: 'pages/clients/default.delete') }} </button>
												</form>
												@endif
											</div>
										</div>
									</td>									
									@endif

							</tr>			
                            {{-- start edit modal --}}
                            <div class="modal fade" id="edit{{$residence->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/clients/default.edit_clients')}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('residences.update', $residence ->id) }}" method="post">
                                                @method('put')
                                                @csrf
												<div class="row">
													<div class="col col-lg-12">
														<div class="form-group">
															<label for="examplesection1">{{  trans('pages/residences/labels.residence_name') }} </label>
															<input type="text" class="form-control" id="residence_name" name="residence_status_name" value="{{ old('residence_name', $residence ->residence_status_name) }}">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="modal-footer">
														<button class="btn ripple btn-primary" type="submit">{{ trans('pages/residences/default.submit') }}</button>
													</div>
												</div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end edit modal --}}
                            {{-- start delete modal --}}
                            <div class="modal fade" id="delete{{$residence->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/residences/default.delete') . ' ' . $residence->residence_status_name}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('residences.destroy', $residence ->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/residences/default.warnig_contracts') }}')">
                                                @method('delete')
                                                @csrf
                                                {{trans('pages/residences/default.warnig_company')}}
                                                <br><br>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondry" data-dismiss="modal"> {{trans('pages/residences/default.close')}} </button>
                                                    <button type="submit" class="btn btn-danger"> {{trans('pages/residences/default.delete')}} </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end delete modal --}}
							@empty
							<tr>
								<td colspan="7">{{  trans(key: 'pages/residences/default.No_data_available_to_display') }}</td>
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

@endsection
@section('js')
@endsection