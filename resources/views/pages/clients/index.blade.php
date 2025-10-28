@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
	<div class="my-auto">
		<div class="d-flex">
			<h4 class="content-title mb-0 my-auto">{{  trans('pages/clients/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/clients/default.breadcrumb_curent') }}</span>
		</div>
	</div>
	@if(auth()->user()->can('Create Client'))
	<div class="d-flex my-xl-auto right-content">
		<div class="mb-3 mb-xl-0">
			<a class="modal-effect btn btn-outline-primary btn-block" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8"> {{  trans('pages/clients/default.add_clients') }}  </a>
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
				<h6 class="modal-title">  {{  trans('pages/clients/default.add_clients') }}   </h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
			</div>
			<form action="{{ Route('clients.store') }}" method="post" enctype="multipart/form-data">
			@method('post')
            @csrf
            <div class="modal-body">
				<div class="row">
					<div class="col col-lg-6">
						<div class="form-group">
							<label for="examplesection1">{{  trans('pages/clients/labels.client_name') }} </label>
							<input type="text" class="form-control" id="client_name" name="client_name" >
						</div>
					</div>
					<div class="col col-lg-6">
						<div class="form-group">
							<label for="examplesection1">{{  trans('pages/clients/labels.company') }} </label>
							<input type="text" class="form-control" id="company" name="company" >
						</div>
					</div>
				</div>
				<div class="row">
						<div class="col col-lg-6">
							<div class="form-group">
								<label for="examplesection1">{{  trans('pages/clients/labels.field') }} </label>
								<input type="text" class="form-control" id="field" name="field">
							</div>
						</div>
						<div class="col col-lg-6">
							<div class="form-group">
								<label for="examplesection1"> {{  trans('pages/clients/labels.phone_number') }}   </label>
								<input type="text" class="form-control" id="phone_number" name="phone_number" >
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col col-lg-12">
							<div class="form-group">
								<label for="examplesection1"> {{  trans('pages/clients/labels.VAT_number') }}   </label>
								<input type="text" class="form-control" id="VAT_number" name="VAT_number" >
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col col-lg-12">
							<div> 
								<h5 class="text-muted card-sub-title">
									<code> {{  trans('pages/clients/default.attachment_format') }} </code>
								</h5>
							</div>
							<div class="col-sm-12 col-md-12">
								<input type="file" name="CR_upoad" class="dropify" accept=".pdf,.jpg, .png, image/jpeg, image/png"
										data-height="200" />
							</div>
							<br>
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
									@if(auth()->user()->can('Clients View Client Name'))
									<th class="wd-lg-16p"> {{  trans('pages/clients/labels.client_name') }}  </th>
									@endif
									@if(auth()->user()->can('Clients View Company'))
									<th class="wd-lg-16p tx-right">  {{  trans('pages/clients/labels.company') }}  </t>
										@endif
									@if(auth()->user()->can('Clients View Field'))
									<th class="wd-lg-16p tx-right"> {{  trans('pages/clients/labels.field') }} </th>
									@endif
									@if(auth()->user()->can('Clients View Cv Upload'))
									<th class="wd-lg-16p tx-right"> CR upoad </th>
									@endif
									@if(auth()->user()->can('Clients View Actions'))
									<th class="wd-lg-16p tx-right"> {{  trans('pages/clients/default.processes') }}  </th>
									@endif

								</tr>
							</thead>
							<tbody>
								@forelse ($clients as $client)
								<tr>
									@if(auth()->user()->can('Clients View Client Name'))
									<td>{{ $client ->client_name }}</td>
									@endif
									@if(auth()->user()->can('Clients View Company'))
									<td>{{ $client ->company }}</td>
										@endif
									@if(auth()->user()->can('Clients View Field'))
									<td>{{ $client ->field }}</td>
									@endif
									@if(auth()->user()->can('Clients View Cv Upload'))
									<td>
										<a href="{{ route('cr_upoad_download', $client->id) }}">
											<i class="las la-eye" style="font-size: 25px;"></i>
										</a>
									</td>
									@endif
									@if(auth()->user()->can('Clients View Actions'))
									
									<td>
										@if(auth()->user()->can('Clients'))
										<div class="dropdown">
											<button class="btn ripple btn-primary" data-toggle="dropdown" type="button">  {{  trans('pages/clients/default.choice') }} </button>
											<div class="dropdown-menu tx-13">
												{{-- @if(auth()->user()->can('Clients')) --}}
												{{-- <a class="dropdown-item btn btn-sm btn-info" href="{{ Route('clients.show', $client ->id) }}"> <i class="las la-eye"></i> {{  trans('pages/clients/default.show') }}</a> --}}
												{{-- @endif  --}}
												@if(auth()->user()->can('Edit Client'))
													<a class="dropdown-item modal-effect btn btn-sm btn-info"  data-target="#edit{{$client->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8edit"> <i class="las la-edit"></i> {{  trans(key: 'pages/clients/default.edit') }}</a>
												@endif
												@if(auth()->user()->can('Delete Client'))
												<form id="deleteForm" action="{{ URL::Route('clients.destroy', $client->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/clients/default.warnig_clients') }}')">
												@method('delete')
												@csrf
													<button class="dropdown-item btn btn-sm btn-info"> <i class="las la-trash"></i> {{  trans(key: 'pages/clients/default.delete') }} </button>
												</form>
												@endif
											</div>
										</div>
										@endif											
									</td>

									@endif									


							</tr>			
                            {{-- start edit modal --}}
                            <div class="modal fade" id="edit{{$client->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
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
                                            <form action="{{ Route('clients.update', $client ->id) }}" method="post" enctype="multipart/form-data">
                                                @method('put')
                                                @csrf
												<div class="row">
													<div class="col col-lg-6">
														<div class="form-group">
															<label for="examplesection1">{{  trans('pages/clients/labels.client_name') }} </label>
															<input type="text" class="form-control" id="client_name" name="client_name" value="{{ old('client_name', $client ->client_name) }}">
														</div>
													</div>
													<div class="col col-lg-6">
														<div class="form-group">
															<label for="examplesection1">{{  trans('pages/clients/labels.company') }} </label>
															<input type="text" class="form-control" id="company" name="company" value="{{ old('company', $client ->company) }}" >
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col col-lg-6">
														<div class="form-group">
															<label for="examplesection1">{{  trans('pages/clients/labels.field') }} </label>
															<input type="text" class="form-control" id="field" name="field" value="{{ old('field', $client ->field) }}">
														</div>
													</div>
													<div class="col col-lg-6">
														<div class="form-group">
															<label for="examplesection1"> {{  trans('pages/clients/labels.phone_number') }}   </label>
															<input type="text" class="form-control" id="phone_number" name="phone_number"  value="{{ old('phone_number', $client ->phone_number) }}">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col col-lg-12">
														<div class="form-group">
															<label for="examplesection1"> {{  trans('pages/clients/labels.VAT_number') }}   </label>
															<input type="text" class="form-control" id="VAT_number" name="VAT_number" value="{{ old('VAT_number', $client ->VAT_number) }}">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-sm-12 col-md-12 col-lg-12">
														<div> 
															<h5 class="text-muted card-sub-title">
																<code> {{  trans('pages/clients/default.attachment_format') }} </code>
															</h5>
														</div>
														<div class="custom-file">
															<label class="custom-file-label" for="customFile">
																{{ trans('pages/clients/labels.CR_upoad') }} 
																<span class="required">*</span>
															</label>
															<input class="custom-file-input"  accept=".pdf,.jpg, .png, image/jpeg, image/png" id="customFile" type="file" name="CR_upoad" value="{{ $client ->CR_upoad }}" >
														</div>
													</div>
												</div>
												<div class="modal-footer">
													<button class="btn ripple btn-primary" type="submit">{{ trans('pages/clients/default.submit') }}</button>
												</div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end edit modal --}}
                            {{-- start delete modal --}}
                            <div class="modal fade" id="delete{{$client->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/clients/default.delete') . ' ' . $client->client_name}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('clients.destroy', $client ->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/clients/default.warnig_contracts') }}')">
                                                @method('delete')
                                                @csrf
                                                {{trans('pages/clients/default.warnig_company')}}
                                                <br><br>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondry" data-dismiss="modal"> {{trans('pages/companies/default.close')}} </button>
                                                    <button type="submit" class="btn btn-danger"> {{trans('pages/companies/default.delete')}} </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end delete modal --}}
							@empty
							<tr>
								<td colspan="7">{{  trans(key: 'pages/clients/default.No_data_available_to_display') }}</td>
							</tr>
							@endforelse
						</tbody>
					</table>
					{!! $clients -> withQueryString()->links('vendor.pagination.custom') !!}

				</div>
			</div>   		
		</div>
	</div>
	</div>					

</div>
				<!-- row closed -->

@endsection
@section('js')

<script>

</script>
@endsection