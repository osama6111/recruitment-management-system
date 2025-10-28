@extends('layouts.master')
@section('css')

@endsection


@section('page-header')
<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto"> {{  trans('pages/reports/contractreport.breadcrumb_home') }} </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/  {{  trans('pages/reports/contractreport.title') }} </span>
			</div>
		</div>
	</div>
<!-- breadcrumb -->
@endsection

@section('content')

@if($errors->any())

<div class="alert alert-danger alert-dismissible fade show" role="alert">
	<ul>
		@foreach ($errors->all() as $error)
			<li> {{$error}} </li>
		@endforeach
	</ul>
</div>

@endif


@if (session()->has('success'))
	<div class="col-xl-12">
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="close">
				<span aria-hidden="true">&times;</span>
			</button>
			<strong>{{ session()->get('success') }}</strong>
		</div>
	</div>	
@endif

@if (session()->has('error'))
	<div class="col-xl-12">
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="close">
				<span aria-hidden="true">&times;</span>
			</button>
			<strong>{{ session()->get('error') }}</strong>
		</div>
	</div>	
@endif



<div class="row">
	<div class="col-xl-12">
		<div class="card mg-b-20">




            
            {{-- start table --}}


            <div class="row">
                <div class="col-xl-12">
 

                    <div class="col-xl-12">
                        <div class="card mg-b-20">
                            <div class="card-header pb-0">
                                <div class="d-flex justify-content-between">
                                    <div class="card-body">
                                        <div>
                                            <h6 class="card-title mb-1"> {{  trans('pages/reports/contractreport.data_filter') }} </h6>
                                        </div>
                                        <div aria-multiselectable="true" class="accordion" id="accordion" role="tablist">
                                            <div class="card mb-0">
                                                <div class="card-header" id="headingThree" role="tab">
                                                    <a aria-controls="collapseThree" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree">{{  trans('pages/reports/contractreport.data_filter_by_status_or_date') }}</a>
                                                </div>
                                                <div aria-labelledby="headingThree" class="collapse" data-parent="#accordion" id="collapseThree" role="tabpanel" style="">
                                                    <div class="card-body">
                                                        
                                                        <form action="{{ route('reports.contractreport') }}" method="GET" id="filter-form">

                                                            <div class="row">
                                                                <div class="col col-lg-3">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1">{{  trans('pages/workers/labels.worker_name') }}</label>
                                                                        <input type="text" class="form-control" id="worker_name" name="worker_name" value="{{ request('worker_name') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1">{{  trans('pages/orders/labels.serial_number') }}</label>
                                                                        <input type="text" class="form-control" id="serial_number" name="serial_number" value="{{ request('serial_number') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> {{  trans('pages/interviews/labels.serial_number') }}</label>
                                                                        <input type="text" class="form-control" id="interview_serial_number" name="interview_serial_number" value="{{ request('interview_serial_number') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-3">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1">{{  trans('pages/reports/contractreport.end_throw') }} </label>
                                                                        <input type="text" class="form-control" id="end_date_status" name="end_date_status" value="{{ request('end_date_status') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="mb-4">
                                                                        <p class="mg-b-10"> الحالة </p>
                                                                        <select name="status" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                                        <option value="" selected disabled>-- {{  trans('pages/reports/contractreport.status') }}--</option> <!-- خيار افتراضي -->
                                                                            <option value="0" {{ request('status') == 0 ? 'selected' : '' }}> {{  trans('pages/reports/contractreport.status_0') }}</option>
                                                                            <option value="1" {{ request('status') == 1 ? 'selected' : '' }}>  {{  trans('pages/reports/contractreport.status_1') }} </option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                        
                                                            </div>
                                                        
                                                            <button class="btn ripple btn-primary" type="submit">{{  trans('pages/reports/contractreport.filter') }}</button>
                                                            <a class="btn ripple btn-primary" href="{{ route('reports.contractreport') }}" class="reset-button"> {{  trans('pages/reports/contractreport.reset') }}</a>
                        
                        
                                                        </form>
                                                    </div>
                                                </div><!-- collapse -->

                                                <form style="margin-top: 20px;" action="{{ route('export.contractreport') }}" method="GET">
                                                     <input type="hidden" name="status" value="{{ request('status') }}">
                                                    <input type="hidden" name="from_date" value="{{ request('from_date') }}">
                                                    <input type="hidden" name="to_date" value="{{ request('to_date') }}">
                                                    <button class="btn ripple btn-primary" type="submit">{{  trans('pages/reports/contractreport.accel') }}</button>
                                                </form>
                                            </div>
                                        </div><!-- accordion -->
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example1" class="table key-buttons text-md-nowrap">
                                        <thead>
                                            <tr>
                                                <th class="wd-14.2p border-bottom-0"> # </th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/orders/labels.serial_number') }}</th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/interviews/labels.serial_number') }}</th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/workers/labels.worker_name') }}</th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/contracts/labels.contract_date') }} </th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/contracts/labels.contract_end') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/contracts/labels.contract_salary') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/contracts/labels.end_thow') }}</th>


                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($reports as $key => $detail)
                                             <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $detail ->serial_number }}</td>
                                                <td>{{ $detail ->interview_id }}</td>
                                                <td>{{ $detail ->worker_name  }}</td>
                                                <td>{{ $detail ->contract_date }}</td>
                                                <td>{{ $detail ->contract_end }}</td>
                                                <td>{{ $detail ->contract_salary }}</td>
                                                <td>{{ $detail ->days_remaining }} day</td>

                                            </tr>

                                            @empty
                                            <tr>
                                                <td colspan="5"> {{  trans('pages/reports/contractreport.No_data_available_to_display') }} </td>
                                            </tr>
                                            @endforelse
                                    </table>
                                    {!! $reports -> withQueryString()->links('vendor.pagination.custom') !!}

                                </div>
                            </div>
                            
                        </div>
                    </div>





                  
                </div>
            </div>
		</div>
	</div>
</div>


@endsection

@section('js')
<!-- Internal Data tables -->





@endsection

