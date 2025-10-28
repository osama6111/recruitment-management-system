@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/workers/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/workers/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')


            <form action="{{ Route('workers.update', $workers->id) }}" method="post" enctype="multipart/form-data">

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
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.worker_name') }} </label>
                                        <input type="text" class="form-control" id="worker_name" name="worker_name" value="{{ old('worker_name', $workers ->worker_name) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.phone_number') }} </label>
                                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $workers ->worker_detail->phone_number) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.dop') }} </label>
                                        <input type="date" class="form-control" id="dop" name="dop" value="{{ old('dop', $workers ->worker_detail->dop) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.email') }} </label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $workers ->worker_detail->email) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col col-lg-4">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/workers/labels.gender_id') }}</p>
                                        <select name="gender_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                        <option value="" selected disabled>-- {{ trans('pages/workers/default.choice') }}  --</option>
                                        @foreach ($genders as $gender)
                                                <option value="{{ $gender ->id }}" {{ old('gender_id', $workers->worker_detail->gender_id ?? '') == $gender->id ? 'selected' : '' }}>{{ $gender ->gender_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col col-lg-4">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.nationality') }} </label>
                                        <input type="text" class="form-control" id="nationality" name="nationality" value="{{ old('email', $workers ->worker_detail->nationality) }}">
                                    </div>
           
                                </div>
                                
                                <div class="col col-lg-4">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/workers/labels.postion') }}</p>
                                        <select name="postion_id" class="form-control">
                                        <option value="" selected disabled>-- {{ trans('pages/workers/default.choice') }}--</option>
                                        @foreach ($postions as $postion)
                                        <option value="{{ $postion->id }}" {{ old('', $workers ->worker_detail->postion_id) == $postion->id ? 'selected' : '' }}>
                                            {{ $postion->postion_name }}
                                        </option>                                           
                                         @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col col-lg-4">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.residence_num') }} </label>
                                        <input type="text" class="form-control" id="residence_num" name="residence_num" value="{{ old('residence_num', $workers ->residence_num) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-4">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/workers/labels.residence_status_id') }}</p>
                                        <select name="residence_status_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                        <option value="" selected disabled>-- حدد الـنـوع --</option>
                                        @foreach ($residences as $residence)
                                                <option value="{{ $residence ->id }}" {{ old('residence_status_id', $workers->residence_status_id ?? '') == $residence ->id ? 'selected' : '' }}>{{ $residence ->residence_status_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col col-lg-4">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.residence_date') }} </label>
                                        <input type="date" class="form-control" id="residence_date" name="residence_date" value="{{ old('residence_date', $workers ->residence_date) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.number_of_transfer') }} </label>
                                        <input type="text" class="form-control" id="number_of_transfer" name="number_of_transfer" value="{{ old('number_of_transfer', $workers ->worker_detail->number_of_transfer) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.location') }} </label>
                                        <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $workers ->worker_detail->location) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.current_salary') }} </label>
                                        <input type="text" class="form-control" id="current_salary" name="current_salary" value="{{ old('current_salary', $workers ->worker_detail->current_salary) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-3">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.asking_sallary') }} </label>
                                        <input type="text" class="form-control" id="asking_sallary" name="asking_sallary" value="{{ old('asking_sallary', $workers ->worker_detail->asking_sallary) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.accommodation') }} </label>
                                        <input type="text" class="form-control" id="accommodation" name="accommodation" value="{{ old('accommodation', $workers ->worker_detail->accommodation) }}">
                                    </div>
                                </div>
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.IBAN') }} </label>
                                        <input type="text" class="form-control" id="IBAN" name="IBAN" value="{{ old('IBAN', $workers ->worker_detail->IBAN) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col col-lg-6">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/workers/labels.ads_gate_id') }}</p>
                                        <select name="ads_gate_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                        <option value="" selected disabled>-- {{ trans('pages/workers/default.choice') }}  --</option>
                                        @foreach ($AdsGates as $add)
                                                <option value="{{ $add ->id }}" {{ old('ads_gate_id', $workers->worker_detail->ads_gate_id  ?? '') == $add ->id ? 'selected' : '' }}>{{ $add ->ads_gate_name  }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/workers/labels.outsource_reference') }} </label>
                                        <input type="text" class="form-control" id="outsource_reference" name="outsource_reference" value="{{ old('outsource_reference', $workers ->worker_detail->outsource_reference) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col col-lg-12">
                                    <div> 
                                        <h5 class="text-muted card-sub-title">
                                            <code> * png, jpg, jpeg, pdf </code>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="custom-file">
                                        <label class="custom-file-label" for="customFile">
                                            {{  trans('pages/workers/labels.profile_image') }} 
                                            <span class="required"></span>
                                        </label>
                                        <input class="custom-file-input" id="customFile" type="file" name="profile_image" value="{{ old('profile_image', $workers ->worker_detail->profile_image) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="custom-file">
                                        <label class="custom-file-label" for="customFile">
                                            {{  trans('pages/workers/labels.cv_file') }} 
                                            <span class="required"></span>
                                        </label>
                                        <input class="custom-file-input" id="customFile" type="file" name="cv_file" value="{{ old('cv_file', $workers ->worker_detail->cv_file) }}">
                                    </div>
                                </div>
                            </div>



























							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">حفظ</button>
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