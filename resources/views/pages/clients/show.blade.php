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
                                                            <h5 class="main-profile-name">{{ $clients->client_name }}</h5>
                                                            {{-- <p class="main-profile-name-text"> مـهـنـدس </p> --}}
                                                        </div>
                                                    </div>
                                                    {{-- <h6>يعـمـل الان في </h6> --}}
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
                                        <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                                            <div class="card ">
                                                <div class="card-body">
                                                    <div class="counter-status d-flex md-mb-0">
                                                        <div class="counter-icon bg-primary-transparent">
                                                            <i class="icon-layers text-primary"></i>
                                                        </div>
                                                        <div class="mr-auto">
                                                            <h5 class="tx-13"> الطـلـبـات</h5>
                                                            <h2 class="mb-0 tx-22 mb-1 mt-1">{{ $order_count }}</h2>
                                                            <p class="text-muted mb-0 tx-11"><i class="si si-arrow-up-circle text-success mr-1"></i>   تـم الـقـبـول   </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                                            <div class="card ">
                                                <div class="card-body">
                                                    <div class="counter-status d-flex md-mb-0">
                                                        <div class="counter-icon bg-success-transparent">
                                                            <i class="icon-rocket text-success"></i>
                                                        </div>
                                                        <div class="mr-auto">
                                                            <h5 class="tx-13">  المـوظـفـيـن </h5>
                                                            <h2 class="mb-0 tx-22 mb-1 mt-1">0</h2>
                                                            <p class="text-muted mb-0 tx-11"><i class="si si-arrow-up-circle text-success mr-1"></i></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                                            <div class="card ">
                                                <div class="card-body">
                                                    <div class="counter-status d-flex md-mb-0">
                                                        <div class="counter-icon bg-danger-transparent">
                                                            <i class="icon-paypal text-danger"></i>
                                                        </div>
                                                        <div class="mr-auto">
                                                            <h5 class="tx-13">  الرفـض </h5>
                                                            <h2 class="mb-0 tx-22 mb-1 mt-1">0</h2>
                                                            <p class="text-muted mb-0 tx-11"><i class="si si-arrow-up-circle text-success mr-1"></i>       تم </p>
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
                                                        <a href="#home" data-toggle="tab" aria-expanded="true" class="active"> <span class="visible-xs"><i class="las la-user-circle tx-16 mr-1"></i></span> <span class="hidden-xs"> الـبـيانـات </span> </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#profile" data-toggle="tab" aria-expanded="false"> <span class="visible-xs"><i class="las la-images tx-15 mr-1"></i></span> <span class="hidden-xs">الإنترفيو</span> </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#settings" data-toggle="tab" aria-expanded="false" > <span class="visible-xs"><i class="las la-cog tx-16 mr-1"></i></span> <span class="hidden-xs">الـدفـعـات</span> </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#employment" data-toggle="tab" aria-expanded="false"> <span class="visible-xs"><i class="las la-cog tx-16 mr-1"></i></span> <span class="hidden-xs">تـم توظـيـف</span> </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#refound" data-toggle="tab" aria-expanded="false"> <span class="visible-xs"><i class="las la-cog tx-16 mr-1"></i></span> <span class="hidden-xs">  مـرفـوضـة  </span> </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content border-left border-bottom border-right border-top-0 p-4">
                                                <div class="tab-pane active" id="home">

                                                    {{--  --}}

                                                    <div class="col-lg-12">
                                                        <form class="form-horizontal">
            
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/clients/labels.client_name') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="{{  trans('pages/clients/labels.client_name') }}" value="{{ $clients ->client_name }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/clients/labels.phone_number') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="{{  trans('pages/clients/labels.phone_number') }}" value="{{ $clients ->phone_number }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/clients/labels.VAT_number') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <input readonly type="text" class="form-control" placeholder="{{  trans('pages/clients/labels.VAT_number') }}" value="{{ $clients ->VAT_number }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/clients/labels.company_id') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($companies as $companiy)
                                                                                <option id="{{ $companiy ->id }}" @selected($companiy ->id == $clients ->company_id)>{{ $companiy ->company_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">{{  trans('pages/clients/labels.field_id') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <select readonly class="form-control" data-select2-id="1" tabindex="-1">
                                                                            @foreach ($fields as $field)
                                                                            <option value="{{ $field ->id }}" @selected($field ->id == $clients ->field_id)>{{ $field ->field_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label"> {{  trans('pages/clients/labels.CR_upoad') }}</label>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        {{-- <input readonly type="text" class="form-control" placeholder=" " value="{{ old('CR_upoad', $clients ->CR_upoad) }}"> --}}
                                                                    </div>
                                                                </div>
                                                            </div>

                                              





            
                                                        </form>
                                            </div>

                                                    {{--  --}}
                                                </div>
                                                <div class="tab-pane" id="profile">
                                          
                                                </div>
                                                <div class="tab-pane" id="settings">

                                                    <div class="table-responsive country-table">
                                                        <table style="margin-bottom: 20px;" class="table table-striped table-bordered mb-0 text-sm-nowrap text-lg-nowrap text-xl-nowrap">
                                                            <thead>
                                                                <tr>
                                                                    <th class="wd-lg-16p"> رقـم الـطـلب  </th>
                                                                    <th class="wd-lg-16p"> دفع  </th>
                                                                    <th class="wd-lg-16p tx-right">  نوع الدفع  </t>
                                                                    <th class="wd-lg-16p tx-right"> بتاريخ </th>
                        
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($payments as $payment)
                                                                <tr>
                                                                    <td><a href="{{ URL::Route('show_payment', $payment ->order_id) }}"> {{ $payment ->order_id }} </a></td>
                                                                    <td>{{ $payment ->price }}</td>
                                                                    <td>{{ $payment ->pay_type == 1 ? 'كـاش' : 'شـبـكـة'  }}</td>
                                                                    <td>{{ $payment ->pay_date  }}</td>
                                                                </tr>
                        
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="7"> لا تـوجـد بـيـانـات لـعـرضـهـا </td>
                                                                    </tr>
                        
                        
                                    
                                                            @endforelse
                                                            </tbody>
                                                        </table>
                                                        {!! $payments -> withQueryString()->links('vendor.pagination.custom') !!}

                        
                                                    </div>
                                             
                                                </div>

                                                <div class="tab-pane" id="employment">


                                             
                                                </div>
                                                <div class="tab-pane" id="refound">
                                             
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