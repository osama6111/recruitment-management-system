@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/rejections/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orderpayment/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')



            <form action="{{ Route('rejections.update', $rejection ->id) }}" method="post">

                @method('put')
                @csrf


				<div class="row">
					<div class="col-xl-12">
						<div class="card mg-b-20">

                            @if ($workers ->count() > 0)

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


                                @foreach ($workers as $worker)

                                <div class="row">
                                    <div class="col col-lg-3" style="display: none;">
                                        <div class="form-group">
                                            <label for="examplesection1"> {{  trans('pages/workers/labels.worker_id') }} </label>
                                            <input readonly type="text" class="form-control" id="worker_id" name="worker_id[]" value="{{ $worker ->worker_id }}" >
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="form-group">
                                            <label for="examplesection1">  {{  trans('pages/workers/labels.worker_name') }}   </label>
                                            <input readonly type="text" class="form-control" id="" name="" value="{{ $worker ->worker->worker_name }}" >
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="form-group">
                                            <label for="examplesection1">{{  trans('pages/workers/labels.nationality') }}  </label>
                                            <input readonly type="text" class="form-control" id="" name="" value="{{ $worker->worker->worker_detail->nationality }}">
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="form-group">
                                            <label for="examplesection1"> {{  trans('pages/workers/labels.asking_sallary') }}  </label>
                                            <input readonly type="text" class="form-control" id="" name="" value="{{ $worker->worker->worker_detail->asking_sallary }}">
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="mb-4">
                                            <p class="mg-b-10"> {{  trans('pages/ratings/labels.rating_status') }}   </p>
                                            <select name="rating_status[]" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                <option value="3" selected> {{  trans('pages/ratings/labels.rating_status_3') }}  </option>
                                                <option value="1" > {{  trans('pages/ratings/labels.rating_status_1') }}</option>
    
                                            </select>
                                        </div>
                                    </div>
                          
                                    </div>
                                
                                @endforeach




							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">{{  trans('pages/rejections/default.save') }}</button>
                            </div>


                            @else
                            <div class="card-body">
                                <div class="alert alert-danger">
                                    <ul>
                                        <li>{{  trans('pages/rejections/default.No_data_available_to_display') }}</li>
                                    </ul>
                                </div>
                            
                            @endif
					




						</div>
					</div>









					

				</div>
            </form>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')


@endsection
