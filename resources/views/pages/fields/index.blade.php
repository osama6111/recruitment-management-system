@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/fields/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/fields/default.breadcrumb_curent') }}</span>
						</div>
					</div>
					<div class="d-flex my-xl-auto right-content">
						<div class="mb-3 mb-xl-0">
							<a class="modal-effect btn btn-outline-primary btn-block" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8"> {{  trans('pages/fields/default.add_field') }}  </a>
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
				<h6 class="modal-title">  {{  trans('pages/fields/default.add_field') }}   </h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
			</div>
			<form action="{{ Route('fields.store') }}" method="post">

			@method('post')
            @csrf
                <div class="modal-body">

					<div class="row">
						<div class="col col-lg-12">
							<div class="form-group">
								<label for="examplesection1">{{  trans('pages/fields/labels.field_name') }} </label>
								<input type="text" class="form-control" id="field_name" name="field_name" >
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
												<th class="border-bottom-0">{{  trans('pages/fields/labels.field_name') }}</th>
												<th class="border-bottom-0"> {{  trans('pages/fields/default.processes') }}  </th>

											</tr>
										</thead>
										<tbody>
											@foreach ($fields as $field)
											<tr>
				
												<td>{{ $field ->field_name }}</td>
				
												<td>
													<a class="modal-effect btn btn-sm btn-info" id="btn_edit" data-target="#edit{{$field->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8edit"><i class="las la-pen"></i> {{  trans('pages/fields/default.edit') }}  </a>				
													<a class="modal-effect btn btn-sm btn-danger" id="btn_delete" data-target="#delete{{$field->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8delete"><i class="las la-trash"></i> {{  trans('pages/fields/default.delete') }}  </a>
												</td>
											</tr>




                            {{-- start edit modal --}}

                            <div class="modal fade" id="edit{{$field->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/grade/default.edit_grade')}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('fields.update', $field ->id) }}" method="post">
                                                @method('put')
                                                @csrf
												<div class="row">
													<div class="col col-lg-12">
														<div class="form-group">
															<label for="examplesection1">{{  trans('pages/fields/labels.field_name') }} </label>
															<input type="text" class="form-control" id="field_name" name="field_name" value="{{ $field ->field_name }}">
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

                            <div class="modal fade" id="delete{{$field->id}}" tabindex="-1" role="dialog" aria-labelledby="examplemodallabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: Cairo, sans-serif;" class="modal-title" id="examplemodallabel"> {{trans('pages/fields/default.delete') . ' ' . $field->field_name}} </h5>
                                            <button type="button" class="close" data-dismiss='modal' aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{-- add_form --}}
                                            <form action="{{ Route('fields.destroy', $field ->id) }}" method="post">
                                                @method('delete')
                                                @csrf

                                                {{trans('pages/fields/default.warnig_field')}}

                                                <br><br>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondry" data-dismiss="modal"> {{trans('pages/fields/default.close')}} </button>
                                                    <button type="submit" class="btn btn-danger"> {{trans('pages/fields/default.delete')}} </button>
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