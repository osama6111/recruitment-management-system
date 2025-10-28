@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pages/orders/default.breadcrumb_home') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ 
                <a href="{{ route('orders.index') }}">{{ trans('pages/orders/default.breadcrumb_curent') }}</a>
            </span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="mb-3 mb-xl-0">
            @if(auth()->user()->can('Add Order Payment'))
            <a class="btn btn-outline-primary btn-block" href="{{ route('add_payment', $orders->id) }}">
                {{ trans('pages/orderpayment/default.add_payment') }}
            </a>
            @endif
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
                <!-- Start session messages -->
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <!-- End session messages -->

                <div class="row row-sm">
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-primary-transparent">
                                        <i class="icon-layers text-primary"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">{{ $orders->client->client_name }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-success-transparent">
                                        <i class="icon-rocket text-success"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13">{{ trans('pages/orderpayment/labels.comper_payed') }}</h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">{{ \App\Models\OrderPayment::where('order_id', $orders->id)->sum('price') }} </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-danger-transparent">
                                        <i class="icon-paypal text-danger"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13">{{ trans('pages/orderpayment/labels.remaine') }}</h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">{{ \App\Models\OrderDetail::where('order_id', $orders->id)->sum('order_price_total') - \App\Models\OrderPayment::where('order_id', $orders->id)->sum('price') }} </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive country-table">
                    <table class="table table-striped table-bordered text-center">
                        <thead>
                            <tr>
                                @if(auth()->user()->can('Orders Payment View Payment')) 
                                <th>{{ trans('pages/orderpayment/labels.price') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Payment Type'))  
                                <th>{{ trans('pages/orderpayment/labels.pay_type') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Payment Date'))  
                                <th>{{ trans('pages/orderpayment/labels.pay_date') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Download Receipt')) 
                                <th>{{ trans('pages/orderpayment/labels.show_receipt') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Actions'))  
                                <th>{{ trans('pages/orderpayment/default.processes') }}</th>
                                @endif

                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                            <tr>

                                @if(auth()->user()->can('Orders Payment View Payment')) 
                                <td>{{ $payment->price }}</td>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Payment Type'))  
                                <td>{{ $payment->pay_type == 1 ? trans('pages/orderpayment/labels.pay_cash') : trans('pages/orderpayment/labels.pay_card') }}</td>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Payment Date'))  
                                <td>{{ $payment->pay_date }}</td>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Download Receipt'))
                                <td>
                                    <a href="{{ route('payment.download', $payment->id) }}">
                                        <i class="las la-eye" style="font-size: 25px;"></i>
                                    </a>
                                </td>
                                @endif
                                @if(auth()->user()->can('Orders Payment View Actions'))  
                                <td>
                                    <div class="dropdown">
                                        <button class="btn ripple btn-primary" data-toggle="dropdown">
                                            {{ trans('pages/orderpayment/default.choice') }}
                                        </button>
                                        <div class="dropdown-menu tx-13">
                                            @if(auth()->user()->can('Delete Order Payment'))
                                            <form action="{{ route('payment_delete', $payment->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/contracts/default.warnig_contracts') }}')">
                                                @method('put')
                                                @csrf
                                                <button class="dropdown-item" type="submit">
                                                    <i class="las la-trash"></i> {{ trans('pages/orders/default.delete') }}
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                @endif


                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">{{ trans('pages/orderpayment/default.No_data_available_to_display') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // تحسين فتح الروابط في نافذة جديدة عند تغيير القائمة
    document.querySelector('select')?.addEventListener('change', function() {
        window.open(this.value, '_blank');
    });
</script>
@endsection
