@extends('layouts.master')

@section('page-header')
<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto"> {{  trans('pages/reports/order.breadcrumb_home') }} </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/  {{  trans('pages/reports/order.title') }} </span>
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
                                            <h6 class="card-title mb-1"> {{  trans('pages/reports/order.data_filter') }}   </h6>
                                        </div>
                                        <div aria-multiselectable="true" class="accordion" id="accordion" role="tablist">
                                            <div class="card mb-0">
                                                <div class="card-header" id="headingThree" role="tab">
                                                    <a aria-controls="collapseThree" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree">{{  trans('pages/reports/order.data_filter_by_status_or_date') }} </a>
                                                </div>
                                                <div aria-labelledby="headingThree" class="collapse" data-parent="#accordion" id="collapseThree" role="tabpanel" style="">
                                                    <div class="card-body">
                                                        
                                                        <form action="{{ route('reports.order') }}" method="GET" id="filter-form">
                                                            <div class="row">
                                                                <div class="col col-lg-3">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> {{  trans('pages/clients/labels.client_name') }}   </label>
                                                                        <input type="text" class="form-control" id="client_name" name="client_name" value="{{ request('client_name') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-3">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> {{  trans('pages/orders/labels.serial_number') }}</label>
                                                                        <input type="text" class="form-control" id="serial_number" name="serial_number" value="{{ request('serial_number') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="mb-4">
                                                                        <p class="mg-b-10"> {{  trans('pages/workers/labels.gender_id') }}</p>
                                                                        <select name="status" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                                        <option value="" selected disabled>--  {{  trans('pages/reports/order.choice') }}   --</option> <!-- خيار افتراضي -->
                                                                        @foreach ($orderStatus as $status)
                                                                                <option value="{{ $status ->id }}" {{ request('status') == $status ->id ? 'selected' : '' }}>  {{ $status ->status_name }}  </option>
                        
                                                                                @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> {{  trans('pages/reports/order.from') }} </label>
                                                                        <input type="date" class="form-control" id="from_date" name="from_date" value="{{ request('from_date') }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection2"> {{  trans('pages/reports/order.to') }} </label>
                                                                        <input type="date" class="form-control" id="to_date" name="to_date" value="{{ request('to_date') }}">
                                                                    </div>
                                                                </div>
                        
                                                            </div>
                                                        
                                                            <button class="btn ripple btn-primary" type="submit">{{  trans('pages/reports/order.filter') }}</button>
                                                            <a class="btn ripple btn-primary" href="{{ route('reports.order') }}" class="reset-button"> {{  trans('pages/reports/order.reset') }}   </a>
                        
                        
                                                        </form>
                                                    </div>
                                                </div><!-- collapse -->

                                                <form style="margin-top: 20px;" action="{{ route('export.orders') }}" method="GET">
                                                    <input type="hidden" name="status" value="{{ request('status') }}">
                                                    <input type="hidden" name="from_date" value="{{ request('from_date') }}">
                                                    <input type="hidden" name="to_date" value="{{ request('to_date') }}">
                                                    <button class="btn ripple btn-primary" type="submit">{{  trans('pages/reports/order.accel') }}</button>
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
                                                <th class="wd-14.2p border-bottom-0"> #  </th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/orders/labels.serial_number') }}</th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/clients/labels.client_name') }}</th>
                                                <th class="wd-14.2p border-bottom-0">{{  trans('pages/orders/labels.order_date') }}    </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/orders/labels.order_status_id') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/orders/labels.worker_counter') }}  </th>
                                                <th class="wd-14.2p border-bottom-0">  {{  trans('pages/orders/labels.contract_counter') }}</th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/orders/labels.interview_counter') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/orders/labels.order_value') }}  </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/orders/labels.Paid') }} </th>
                                                <th class="wd-14.2p border-bottom-0"> {{  trans('pages/orders/labels.Remaining') }} </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($reports as $key => $order)
                                            <tr>
                                                <td>{{ $key + 1}}</td>
                                                <td>{{ $order ->serial_number }}</td>
                                                <td>{{ $order ->client->client_name }}</td>
                                                <td>{{ $order ->order_date }}</td>
                                                <td>{{ $order->sataus->status_name }}</td>
                                                <td>{{ $order ->order_details_sum_order_qty ?? 0 }}</td>
                                                <td>{{ $order ->interview_count ?? 0 }}</td>
                                                <td>{{ $order ->contract_count ?? 0 }}</td>
                                                <td>{{ \App\Models\OrderDetail::where('order_id', '=', $order ->id)->sum('order_price_total') }}</td>
                                                <td>{{ \App\Models\OrderPayment::where('order_id', '=', $order ->id)->sum('price') }}</td>
                                                <td>{{ \App\Models\OrderDetail::where('order_id', '=', $order ->id)->sum('order_price_total') - \App\Models\OrderPayment::where('order_id', '=', $order ->id)->sum('price')  }}</td>
                                            </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7">{{  trans('pages/orders/default/.No_data_available_to_display') }} </td>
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

