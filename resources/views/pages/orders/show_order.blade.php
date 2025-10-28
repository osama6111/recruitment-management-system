@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">{{ trans('pages/orders/show_order.breadcrumb_home') }}</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/orders/show_order.breadcrumb_curent') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <form action="{{ Route('orders.update', $orders->id) }}" method="post" enctype="multipart/form-data">
        @method('put')
        @csrf

        <div class="card">
            <div class="card-body">
                <div class="main-content-label mg-b-5">
                    Order Imfomation
                </div>
                <p class="mg-b-20">  </p>
                <div class="row row-sm">
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label style="text-align: center"> {{ trans('pages/orders/labels.client_id') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" placeholder="Input box (disabled)" type="text" fdprocessedid="2v1bt" value="{{ old('client_name', $orders ->client->client_name) }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.client_nationality') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ old('client_nationality', $orders ->client_nationality) }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.order_transfer_file') }}</label>
                        <div class="col-sm-6 col-md-3 mg-t-10 mg-sm-t-0">
                            <a href="{{ route('order_transfer_file_download', $orders->id) }}" style="width: 300px;" class="btn btn-primary btn-with-icon btn-block">
                                <i class="typcn typcn-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        @if ($orders->orderRejections)
        <div class="card">
            <div class="card-body">
                <div class="main-content-label mg-b-5">
                    {{ trans('pages/orders/show.reject') }}
                </div>
                <p class="mg-b-20"></p>

                <div class="row row-sm">
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label style="text-align: center"> {{  trans('pages/orderrejections/labels.order_id') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" placeholder="Input box (disabled)" type="text" fdprocessedid="2v1bt" value="{{ $orders->serial_number }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orderrejections/labels.rejection_date') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $orders->orderRejections->rejection_date }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.order_transfer_file') }}</label>
                        <div class="col-sm-6 col-md-3 mg-t-10 mg-sm-t-0">
                            <a href="{{ route('rejection_file_download', $orders->orderRejections->id) }}" style="width: 300px;" class="btn btn-primary btn-with-icon btn-block">
                                <i class="typcn typcn-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row row-sm">
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label style="text-align: center"> {{  trans('pages/orderrejections/labels.rejection_reason') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" placeholder="Input box (disabled)" type="text" fdprocessedid="2v1bt" value="{{ $orders->orderRejections->rejection_reason }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orderrejections/labels.iban_number') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $orders->orderRejections->iban_number }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orderrejections/labels.bank_name') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $orders->orderRejections->bank_name }}">
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="main-content-label mg-b-5">
                    General Account
                </div>
                <p class="mg-b-20"></p>

                <div class="row row-sm">
          
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label>  Total Of Wokers </label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detils->sum('order_qty') }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> Total of Price </label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detils->sum('order_price_total') }}">
                    </div>
       
                </div>


            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="main-content-label mg-b-5">
                    Order Details Imfomation
                </div>
                <p class="mg-b-20"></p>
                @foreach ($detils as $detil)

                    <div class="row row-sm">
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.order_qty') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detil->order_qty }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.nationality') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detil->nationalities }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.hours_duty') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detil->hours_duty }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.postion') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detil->postions }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.salary') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detil->salary }}">
                    </div>
                    <div class="col-lg mg-t-10 mg-lg-t-0">
                        <label> {{ trans('pages/orders/labels.order_value') }}</label>
                        <input style="text-align: center" class="form-control" disabled="" type="text" fdprocessedid="2v1bt" value="{{ $detil->order_price_total }}">
                    </div>
                    </div>

                @endforeach

            </div>
        </div>




      
        </div>
    </form>
@endsection

@section('js')
@endsection