@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/contracts/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/contracts/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')


            <form action="{{ Route('contracts.update', $contracts->id) }}" method="post" enctype="multipart/form-data">

                @method('put')
                @csrf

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
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1"> {{  trans('pages/workers/labels.worker_name') }} </label>
                                        <input readonly type="text" class="form-control" id="worker_name" name="worker_name" value="{{ old('worker_name', $contracts ->worker->worker_name) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1"> {{  trans('pages/clients/labels.client_name') }} </label>
                                        <input readonly type="text" class="form-control" id="client_name" name="client_name" value="{{ old('client_name', $contracts ->order->client->client_name) }}">
                                    </div>
                                </div>
                            </div>

                            
                            <div class="row">
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.current_salary') }}</label>
                                        <input type="number" class="form-control" id="current_salary" name="current_salary" value="{{ old('current_salary', $contracts ->worker->worker_detail->current_salary) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1"> {{  trans('pages/workers/labels.asking_sallary') }}</label>
                                        <input type="number" class="form-control" id="asking_sallary" name="asking_sallary" value="{{ old('asking_sallary', $contracts ->worker->worker_detail->asking_sallary) }}">
                                    </div>
                                </div>
                            </div>

    




















							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">{{  trans('pages/workers/default.save') }}</button>
                            </div>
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