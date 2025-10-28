@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
	<div class="my-auto">
		<div class="d-flex">
			<h4 class="content-title mb-0 my-auto">{{  trans('pages/adsgates/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/adsgates/default.breadcrumb_curent') }}</span>
		</div>
	</div>
	@if(auth()->user()->can('Create How Know Us'))
	<div class="d-flex my-xl-auto right-content">
		<div class="mb-3 mb-xl-0">
			<a class="modal-effect btn btn-outline-primary btn-block" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8"> {{  trans('pages/adsgates/default.add_adsgates') }}  </a>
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
				<h6 class="modal-title">  {{  trans('pages/adsgates/default.add_adsgates') }}   </h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
			</div>
			<form action="{{ Route('adsgates.store') }}" method="post" >
			@method('post')
            @csrf
            <div class="modal-body">
				<div class="row">
					<div class="col col-lg-12">
						<div class="form-group">
							<label for="examplesection1">{{  trans('pages/adsgates/labels.ads_gate_name') }} </label>
							<input type="text" class="form-control" id="ads_gate_name" name="ads_gate_name" >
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
									@if(auth()->user()->can('How Know Us View Postion Name'))  
									<th class="wd-lg-16p"> {{  trans('pages/adsgates/labels.ads_gate_name') }}  </th>
									@endif
									@if(auth()->user()->can('How Know Us View Actions'))  
									<th class="wd-lg-16p tx-right"> {{  trans('pages/adsgates/default.processes') }}  </th>
									@endif
								</tr>
							</thead>
							<tbody>
								@forelse ($adsgates as $adsgate)
								<tr>

									@if(auth()->user()->can('How Know Us View Postion Name'))  
									<td>{{ $adsgate ->ads_gate_name }}</td>
									@endif
									@if(auth()->user()->can('How Know Us View Actions'))  
									<td>
										<div class="dropdown">
											<button class="btn ripple btn-primary" data-toggle="dropdown" type="button">  - </button>
											<div class="dropdown-menu tx-13">
												@if(auth()->user()->can('Edit How Know Us'))  
												<a class="dropdown-item modal-effect btn btn-sm btn-info"  data-target="#edit{{$adsgate->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8edit"> <i class="las la-edit"></i> {{  trans(key: 'pages/adsgates/default.edit') }}</a>
												@endif
												@if(auth()->user()->can('Delete How Know Us'))  
												<form id="deleteForm" action="{{ URL::Route('adsgates.destroy', $adsgate->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/adsgates/default.warnig_adsgates') }}')">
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
                            <div class="modal fade" id="edit{{$adsgate->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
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
                                            <form action="{{ Route('adsgates.update', $adsgate ->id) }}" method="post">
                                                @method('put')
                                                @csrf
												<div class="row">
													<div class="col col-lg-12">
														<div class="form-group">
															<label for="examplesection1">{{  trans('pages/adsgates/labels.ads_gate_name') }} </label>
															<input type="text" class="form-control" id="ads_gate_name" name="ads_gate_name" value="{{ old('ads_gate_name', $adsgate ->ads_gate_name) }}">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="modal-footer">
														<button class="btn ripple btn-primary" type="submit">{{ trans('pages/adsgates/default.submit') }}</button>
													</div>
												</div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end edit modal --}}
                            {{-- start delete modal --}}
                            <div class="modal fade" id="delete{{$adsgate->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/adsgates/default.delete') . ' ' . $adsgate->ads_gate_name}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('adsgates.destroy', $adsgate ->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/adsgates/default.warnig_contracts') }}')">
                                                @method('delete')
                                                @csrf
                                                {{trans('pages/adsgates/default.warnig_company')}}
                                                <br><br>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondry" data-dismiss="modal"> {{trans('pages/adsgates/default.close')}} </button>
                                                    <button type="submit" class="btn btn-danger"> {{trans('pages/adsgates/default.delete')}} </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end delete modal --}}
							@empty
							<tr>
								<td colspan="7">{{  trans(key: 'pages/adsgates/default.No_data_available_to_display') }}</td>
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