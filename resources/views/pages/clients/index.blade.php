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
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="modal-effect btn btn-outline-primary btn-block" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8"> {{  trans('pages/clients/default.add_clients') }}  </a>
						</div>
					</div>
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
									<code> * صيغة المرفق png, jpg, jpeg, pdf </code>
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
					<button class="btn ripple btn-primary" type="submit">حفظ</button>
					<button class="btn ripple btn-secondary" data-dismiss="modal" type="button">الغاء</button>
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
												<th class="wd-lg-16p"> {{  trans('pages/clients/labels.client_name') }}  </th>
												<th class="wd-lg-16p tx-right">  {{  trans('pages/clients/labels.company') }}  </t>
												<th class="wd-lg-16p tx-right"> {{  trans('pages/clients/labels.field') }} </th>
												<th class="wd-lg-16p tx-right"> {{  trans('pages/clients/default.processes') }}  </th>
			
											</tr>
										</thead>
										<tbody>
											@forelse ($clients as $client)
											<tr>
				
												<td>{{ $client ->client_name }}</td>
												<td>{{ $client ->company }}</td>
												<td>{{ $client ->field }}</td>
												<td>
	
													<div class="dropdown">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" type="button">  اخـتـر </button>
														<div class="dropdown-menu tx-13">
															<a class="dropdown-item btn btn-sm btn-info" href="{{ Route('clients.show', $client ->id) }}"> <i class="las la-eye"></i> {{  trans('pages/clients/default.show') }}</a>
															<a class="dropdown-item modal-effect btn btn-sm btn-info"  data-target="#edit{{$client->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8edit"> <i class="las la-edit"></i> {{  trans(key: 'pages/clients/default.edit') }}</a>
	
															<form id="deleteForm" action="{{ URL::Route('clients.destroy', $client->id) }}" method="post">
																@method('delete')
																@csrf

																<button class="dropdown-item btn btn-sm btn-info"> <i class="las la-trash"></i> {{  trans(key: 'pages/clients/default.delete') }} </button>

															</form>
														</div>
													</div>
												
												</td>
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
                                            <form action="{{ Route('clients.update', $client ->id) }}" method="post">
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
													<div class="col col-lg-12">
														<div> 
															<h5 class="text-muted card-sub-title">
																<code> * صيغة المرفق png, jpg, jpeg, pdf </code>
															</h5>
														</div>
														<div class="col-sm-12 col-md-12">
															<input type="file" name="CR_upoad" class="dropify" accept=".pdf,.jpg, .png, image/jpeg, image/png"
																	data-height="200" value="{{ old('CR_upoad', $client ->CR_upoad) }}"/>
														</div>
														<br>
													</div>
												</div>
												<div class="modal-footer">
													<button class="btn ripple btn-primary" type="submit">حفظ</button>
													<button class="btn ripple btn-secondary" data-dismiss="modal" type="button">الغاء</button>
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
                                            <form action="{{ Route('clients.destroy', $client ->id) }}" method="post">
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
												<td colspan="7"> لا تـوجـد بـيـانـات لـعـرضـهـا </td>
											</tr>
	
	
			
									@endforelse
	
	
				
		
				
														
										</tbody>
									</table>
								</div>
							</div>   

							{{--  --}}

							

		

				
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