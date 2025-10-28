@extends('layouts.master')
@section('css')


@endsection


@section('page-header')
<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto"> {{  trans('pages/reports/workerrport.breadcrumb_home') }} </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/  {{  trans('pages/reports/workerrport.title') }} </span>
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
                                            <h6 class="card-title mb-1"> {{  trans('pages/reports/workerrport.data_filter') }}  </h6>
                                        </div>
                                        <div aria-multiselectable="true" class="accordion" id="accordion" role="tablist">
                                            <div class="card mb-0">
                                                <div class="card-header" id="headingThree" role="tab">
                                                    <a aria-controls="collapseThree" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree">{{  trans('pages/reports/workerrport.data_filter_by_status_or_date') }}</a>
                                                </div>
                                                <div aria-labelledby="headingThree" class="collapse" data-parent="#accordion" id="collapseThree" role="tabpanel" style="">
                                                    <div class="card-body">
                                                        
                                                        <form action="{{ route('reports.workerrport') }}" method="GET" id="filter-form">

                                                            <div class="row">
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> {{  trans('pages/workers/labels.worker_name') }}  </label>
                                                                        <input type="text" class="form-control" id="worker_name" name="worker_name" value="{{ request('worker_name') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1">{{  trans('pages/workers/labels.residence_num') }}</label>
                                                                        <input type="text" class="form-control" id="residence_num" name="residence_num" value="{{ request('residence_num') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> {{  trans('pages/workers/labels.nationality') }}  </label>
                                                                        <input type="text" class="form-control" id="nationality" name="nationality" value="{{ request('nationality') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> {{  trans('pages/workers/labels.postion') }}  </label>
                                                                        <input type="text" class="form-control" id="postion" name="postion" value="{{ request('postion') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="mb-4">
                                                                        <p class="mg-b-10"> {{  trans('pages/workers/labels.residence_status_id') }}</p>
                                                                        <select name="residence_status_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                                            <option value="" selected disabled>-- {{  trans('pages/workers/default.choice') }}--</option> <!-- خيار افتراضي -->
                                                                            @foreach ($orderStatus as $status)
                                                                                <option value="{{ $status ->id }}" {{ request('status') == $status ->id ? 'selected' : '' }}>  {{ $status ->residence_status_name }}  </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="mb-4">
                                                                        <p class="mg-b-10"> {{  trans('pages/workers/labels.worker_status') }} </p>
                                                                        <select name="worker_status" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                                            <option value="" selected disabled>-- {{  trans('pages/workers/default.choice') }}--</option> <!-- خيار افتراضي -->
                                                                            <option value="1" {{ request('residence_status_id') == 1 ? 'selected' : '' }}>  {{  trans('pages/workers/labels.residence_status_id_1') }}   </option>
                                                                            <option value="2" {{ request('residence_status_id') == 2 ? 'selected' : '' }}> {{  trans('pages/workers/labels.residence_status_id_2') }} </option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                        
                                                            </div>
                                                        
                                                            <button class="btn ripple btn-primary" type="submit">{{  trans('pages/reports/workerrport.filter') }}</button>
                                                            <a class="btn ripple btn-primary" href="{{ route('reports.workerrport') }}" class="reset-button"> {{  trans('pages/reports/workerrport.reset') }}  </a>
                        
                        
                                                        </form>
                                                    </div>
                                                </div><!-- collapse -->

                                                <form style="margin-top: 20px;" action="{{ route('export.workerrport') }}" method="GET">
                                                     <input type="hidden" name="status" value="{{ request('status') }}">
                                                    <input type="hidden" name="from_date" value="{{ request('from_date') }}">
                                                    <input type="hidden" name="to_date" value="{{ request('to_date') }}">
                                                    <button class="btn ripple btn-primary" type="submit">{{  trans('pages/reports/workerrport.accel') }}</button>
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
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/workers/labels.worker_name') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/workers/labels.residence_num') }} </th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/workers/labels.residence_date') }} </th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/workers/labels.residence_status_id') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/workers/labels.worker_status') }} </th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/workers/labels.phone_number') }} </th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/workers/labels.nationality') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/workers/labels.postion') }} </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($reports as $key => $worker)
                                             <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $worker ->worker_name }}</td>
                                                <td>{{ $worker ->residence_num }}</td>
                                                <td>{{ $worker ->residence_date  }}</td>
                                                <td>{{ $worker ->residence_status_name }}</td>
                                                <td>{{ $worker ->worker_status == 1 ?  trans('pages/workers/labels.worker_status_1') : trans('pages/workers/labels.worker_status_2')   }}</td>
                                                <td>{{ $worker ->phone_number   }}</td>
                                                <td>{{ $worker ->nationality   }}</td>
                                                <td>{{ $worker ->postion_name   }}</td>

                                            </tr>

                                            @empty
                                            <tr>
                                                <td colspan="11"> {{  trans('pages/reports/workerrport.No_data_available_to_display') }} </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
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

