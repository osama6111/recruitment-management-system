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

                            {{--  --}}
		

                            <div class="row row-sm">
                                <div class="col-lg-4">
                                    <div class="card mg-b-20">
                                        <div class="card-body">
                                            <div class="pl-0">
                                                <div class="main-profile-overview">
                                                    <div class="main-img-user profile-user">
                                                        <img alt="" src="{{URL::asset('assets/img/faces/6.jpg')}}"><a class="fas fa-camera profile-edit" href="JavaScript:void(0);"></a>
                                                    </div>
                                                    <div class="d-flex justify-content-between mg-b-20">
                                                        <div>
                                                            <h5 class="main-profile-name">{{ $workers->worker_name }}</h5>
                                                            <p class="main-profile-name-text"> مـهـنـدس </p>
                                                        </div>
                                                    </div>
                                                    <h6>يعـمـل الان في </h6>
                                                    <div class="main-profile-bio">
                                                        {{-- pleasure rationally encounter but because pursue consequences that are extremely painful.occur in which toil and pain can procure him some great pleasure.. <a href="">More</a> --}}
                                                    </div><!-- main-profile-bio -->
                                                    {{-- <div class="row">
                                                        <div class="col-md-4 col mb20">
                                                            <h5>947</h5>
                                                            <h6 class="text-small text-muted mb-0">Followers</h6>
                                                        </div>
                                                        <div class="col-md-4 col mb20">
                                                            <h5>583</h5>
                                                            <h6 class="text-small text-muted mb-0">Tweets</h6>
                                                        </div>
                                                        <div class="col-md-4 col mb20">
                                                            <h5>48</h5>
                                                            <h6 class="text-small text-muted mb-0">Posts</h6>
                                                        </div>
                                                    </div> --}}
                                                    {{-- <hr class="mg-y-30">
                                                    <label class="main-content-label tx-13 mg-b-20">Social</label>
                                                    <div class="main-profile-social-list">
                                                        <div class="media">
                                                            <div class="media-icon bg-primary-transparent text-primary">
                                                                <i class="icon ion-logo-github"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                <span>Github</span> <a href="">github.com/spruko</a>
                                                            </div>
                                                        </div>
                                                        <div class="media">
                                                            <div class="media-icon bg-success-transparent text-success">
                                                                <i class="icon ion-logo-twitter"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                <span>Twitter</span> <a href="">twitter.com/spruko.me</a>
                                                            </div>
                                                        </div>
                                                        <div class="media">
                                                            <div class="media-icon bg-info-transparent text-info">
                                                                <i class="icon ion-logo-linkedin"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                <span>Linkedin</span> <a href="">linkedin.com/in/spruko</a>
                                                            </div>
                                                        </div>
                                                        <div class="media">
                                                            <div class="media-icon bg-danger-transparent text-danger">
                                                                <i class="icon ion-md-link"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                <span>My Portfolio</span> <a href="">spruko.com/</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="mg-y-30">
                                                    <h6>Skills</h6>
                                                    <div class="skill-bar mb-4 clearfix mt-3">
                                                        <span>HTML5 / CSS3</span>
                                                        <div class="progress mt-2">
                                                            <div class="progress-bar bg-primary-gradient" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 85%"></div>
                                                        </div>
                                                    </div> --}}
                                                    <!--skill bar-->
                                                    {{-- <div class="skill-bar mb-4 clearfix">
                                                        <span>Javascript</span>
                                                        <div class="progress mt-2">
                                                            <div class="progress-bar bg-danger-gradient" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 89%"></div>
                                                        </div>
                                                    </div> --}}
                                                    <!--skill bar-->
                                                    {{-- <div class="skill-bar mb-4 clearfix">
                                                        <span>Bootstrap</span>
                                                        <div class="progress mt-2">
                                                            <div class="progress-bar bg-success-gradient" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 80%"></div>
                                                        </div>
                                                    </div> --}}
                                                    <!--skill bar-->
                                                    {{-- <div class="skill-bar clearfix">
                                                        <span>Coffee</span>
                                                        <div class="progress mt-2">
                                                            <div class="progress-bar bg-info-gradient" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 95%"></div>
                                                        </div>
                                                    </div> --}}
                                                    <!--skill bar-->
                                                </div><!-- main-profile-overview -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="row row-sm">
                                        <div class="col-sm-12 col-xl-6 col-lg-12 col-md-12">
                                            <div class="card ">
                                                <div class="card-body">
                                                    <div class="counter-status d-flex md-mb-0">
                                                        <div class="counter-icon bg-primary-transparent">
                                                            <i class="icon-layers text-primary"></i>
                                                        </div>
                                                        <div class="mr-auto">
                                                            <h5 class="tx-13">عدد التـقـديـم</h5>
                                                            <h2 class="mb-0 tx-22 mb-1 mt-1">5</h2>
                                                            <p class="text-muted mb-0 tx-11"><i class="si si-arrow-up-circle text-success mr-1"></i>   تـم الـقـبـول   </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-xl-6 col-lg-12 col-md-12">
                                            <div class="card ">
                                                <div class="card-body">
                                                    <div class="counter-status d-flex md-mb-0">
                                                        <div class="counter-icon bg-danger-transparent">
                                                            <i class="icon-paypal text-danger"></i>
                                                        </div>
                                                        <div class="mr-auto">
                                                            <h5 class="tx-13"> تـم الرفض</h5>
                                                            <h2 class="mb-0 tx-22 mb-1 mt-1">4</h2>
                                                            <p class="text-muted mb-0 tx-11"><i class="si si-arrow-up-circle text-success mr-1"></i></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="tabs-menu ">
                                                <!-- Tabs -->
                                                <ul class="nav nav-tabs profile navtab-custom panel-tabs">
                                                    <li class="active">
                                                        <a href="#home" data-toggle="tab" aria-expanded="true"> <span class="visible-xs"><i class="las la-user-circle tx-16 mr-1"></i></span> <span class="hidden-xs"> الـبـيانـات </span> </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#profile" data-toggle="tab" aria-expanded="false" class=""> <span class="visible-xs"><i class="las la-images tx-15 mr-1"></i></span> <span class="hidden-xs">الإنترفيو</span> </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#settings" data-toggle="tab" aria-expanded="false" class="active"> <span class="visible-xs"><i class="las la-cog tx-16 mr-1"></i></span> <span class="hidden-xs">يعـمـل فـي</span> </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content border-left border-bottom border-right border-top-0 p-4">
                                                <div class="tab-pane" id="home">

                                                    {{--  --}}

                                                    <div class="col-lg-12">
                                                        <form class="form-horizontal">
            
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.phone_number') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="{{  trans('pages/workers/labels.phone_number') }}" value="{{ $workers ->worker_detail->phone_number }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.dop') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="{{  trans('pages/workers/labels.dop') }}" value="{{ $workers ->worker_detail->dop }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.email') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="{{  trans('pages/workers/labels.email') }}" value="{{ $workers ->worker_detail->email }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.gender_id') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($genders as $gender)
                                                                                <option id="{{ $gender ->id }}" @selected($gender ->id == $workers ->worker_detail->gender_id)>{{ $gender ->gender_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.nationality') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($nationalities as $nationality)
                                                                            <option value="{{ $nationality ->id }}" @selected($nationality ->id == $workers ->worker_detail->nationality_id)>{{ $nationality ->nationality_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.postion') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($postions as $postion)
                                                                            <option value="{{ $postion ->id }}" @selected($postion ->id == $workers ->worker_detail->postion_id)>{{ $postion ->postion_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
            
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label"> {{  trans('pages/workers/labels.residence_num') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder=" " value="{{ old('residence_num', $workers ->residence_num) }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.residence_status_id') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($residences as $residence)
                                                                            <option value="{{ $residence ->id }}" @selected($residence ->id == $workers ->residence_status_id)>{{ $residence ->residence_status_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label"> {{  trans('pages/workers/labels.residence_date') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="date" class="form-control" placeholder="" value="{{ old('residence_date', $workers ->residence_date) }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.number_of_transfer') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="Nick Name" value="{{ old('residence_date', $workers ->worker_detail->number_of_transfer) }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.location') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($locations as $location)
                                                                            <option value="{{ $location ->id }}" @selected($location ->id == $workers ->worker_detail->location_id)>{{ $location ->location_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.current_salary') }} </label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="" value="{{ old('current_salary', $workers ->worker_detail->current_salary) }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.asking_sallary') }} </label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="" value="{{ old('asking_sallary', $workers ->worker_detail->asking_sallary) }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.accommodation_id') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($accommodations as $accommodation)
                                                                            <option value="{{ $accommodation ->id }}" @selected($accommodation ->id == $workers ->worker_detail->accommodation_id)>{{ $accommodation ->accommodation_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.IBAN') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="" value="{{ old('IBAN', $workers ->worker_detail->IBAN) }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.ads_gate_id') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($AdsGates as $add)
                                                                            <option value="{{ $add ->id }}" @selected($add ->id == $workers ->worker_detail->ads_gate_id)>{{ $add ->ads_gate_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.outsource_reference') }} </label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="" value="{{ old('outsource_reference', $workers ->worker_detail->outsource_reference) }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.profile_image') }} </label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        {{-- <input readonly type="text" class="form-control" placeholder="" value="{{ old('outsource_reference', $workers ->worker_detail->outsource_reference) }}"> --}}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/workers/labels.cv_file') }} </label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        {{-- <input readonly type="text" class="form-control" placeholder="" value="{{ old('outsource_reference', $workers ->worker_detail->outsource_reference) }}"> --}}
                                                                    </div>
                                                                </div>
                                                            </div>





            
                                                        </form>
                                            </div>

                                                    {{--  --}}
                                                </div>
                                                <div class="tab-pane" id="profile">
                                          
                                                </div>
                                                <div class="tab-pane active" id="settings">
                                 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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