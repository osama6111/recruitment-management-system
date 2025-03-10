@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/companies/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/companies/default.breadcrumb_curent') }}</span>
						</div>
					</div>
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="modal-effect btn btn-outline-primary btn-block" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8"> {{  trans('pages/companies/default.add_company') }}  </a>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')


<!--Start Modal Create -->
<div class="modal" id="modaldemo8">
	<div class="modal-dialog" role="document">
		<div class="modal-content modal-content-demo">
			<div class="modal-header">
				<h6 class="modal-title">  {{  trans('pages/companies/default.add_company') }}   </h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
			</div>
			<form action="{{ Route('companies.store') }}" method="post">

			@method('post')
            @csrf
                <div class="modal-body">

					<div class="row">
						<div class="col col-lg-12">
							<div class="form-group">
								<label for="examplesection1">{{  trans('pages/companies/labels.company_name') }} </label>
								<input type="text" class="form-control" id="company_name" name="company_name" >
							</div>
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
								<div class="table-responsive">
									<table id="example1" class="table key-buttons text-md-nowrap">
										<thead>
											<tr>
												<th class="border-bottom-0">{{  trans('pages/companies/labels.company_name') }}</th>
												<th class="border-bottom-0"> {{  trans('pages/companies/default.processes') }}  </th>

											</tr>
										</thead>
										<tbody>
											@foreach ($companies as $company)
											<tr>
				
												<td>{{ $company ->company_name }}</td>
				
												<td>
													<a class="modal-effect btn btn-sm btn-info" id="btn_edit" data-target="#edit{{$company->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8edit"><i class="las la-pen"></i> {{  trans('pages/companies/default.edit') }}  </a>				
													<a class="modal-effect btn btn-sm btn-danger" id="btn_delete" data-target="#delete{{$company->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8delete"><i class="las la-trash"></i> {{  trans('pages/companies/default.delete') }}  </a>
												</td>
											</tr>




                            {{-- start edit modal --}}

                            <div class="modal fade" id="edit{{$company->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/companies/default.edit_company')}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('companies.update', $company ->id) }}" method="post">
                                                @method('put')
                                                @csrf
												<div class="row">
													<div class="col col-lg-12">
														<div class="form-group">
															<label for="examplesection1">{{  trans('pages/companies/labels.company_name') }} </label>
															<input type="text" class="form-control" id="company_name" name="company_name" value="{{ $company ->company_name }}">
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
                            </div>


                            {{-- end edit modal --}}
							

                            {{-- start delete modal --}}

                            <div class="modal fade" id="delete{{$company->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/fields/default.delete') . ' ' . $company->company_name}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('companies.destroy', $company ->id) }}" method="post">
                                                @method('delete')
                                                @csrf

                                                {{trans('pages/companies/default.warnig_company')}}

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