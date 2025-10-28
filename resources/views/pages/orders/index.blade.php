@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">
                {{ trans('pages/orders/default.breadcrumb_home') }}
            </h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">
                / {{ trans('pages/orders/default.breadcrumb_curent') }}
            </span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="mb-3 mb-xl-0">
            @if(auth()->user()->can('Create Order'))
            <a class="btn btn-outline-primary btn-block" href="{{ route('orders.create') }}">
                {{ trans('pages/orders/default.add_orders') }}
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
                
                {{-- Session Messages --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{-- End Session Messages --}}

                <div class="table-responsive">
                    <table class="table text-md-nowrap" id="example1">
                        <thead>
                            <tr>
                                @if(auth()->user()->can('Orders View Serial Number'))   
                                <th>{{ trans('pages/orders/labels.serial_number') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Client Name')) 
                                <th>{{ trans('pages/orders/labels.client_id') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Company Name'))   
                                <th>{{ trans('pages/clients/labels.company') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Order Location'))   
                                <th>{{ trans('pages/orders/labels.client_nationality') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Quantity'))   
                                <th>{{ trans('pages/orders/labels.order_qty') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Nationality'))   
                                <th>{{ trans('pages/orders/labels.nationality') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Salary'))   
                                <th>salary</th>
                                @endif
                                @if(auth()->user()->can('Orders View Position'))   
                                <th>{{ trans('pages/orders/labels.postion') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Date'))   
                                <th>{{ trans('pages/orders/labels.order_date') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Status'))   
                                <th>{{ trans('pages/orders/labels.order_status_id') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Price'))   
                                <th>{{ trans('pages/orders/labels.order_value') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Paid'))   
                                <th>{{ trans('pages/orders/labels.Paid') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Remaining'))   
                                <th>{{ trans('pages/orders/labels.Remaining') }}</th>
                                @endif
                                @if(auth()->user()->can('Orders View Actions'))   
                                <th>{{ trans('pages/orders/default.processes') }}</th>
                                @endif

                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>

                                    @if(auth()->user()->can('Orders View Serial Number'))   
                                    <td>{{ $order->serial_number }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Client Name')) 
                                    <td>{{ $order->client->client_name }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Company Name'))   
                                    <td>{{ $order->client->company }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Order Location'))   
                                    <td>{{ $order->client_nationality }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Quantity'))   
                                    <td>
                                        @foreach ($order->orderDetails as $Details)
                                        {{ $Details->order_qty }} <br>
                                        @endforeach
                                    </td>                                   
                                    @endif
                                    @if(auth()->user()->can('Orders View Nationality'))   
                                    <td>
                                        @foreach ($order->orderDetails as $Details)
                                        {{ $Details->nationalities }} <br>
                                        @endforeach
                                        </td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Salary'))   
                                    <td>
                                        @foreach ($order->orderDetails as $Details)
                                        {{ $Details->order_salary_total }} <br>
                                        @endforeach
                                    </td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Position'))   
                                    <td>
                                        @foreach ($order->orderDetails as $Details)
                                        {{ $Details->postions }} <br>
                                        @endforeach
                                    </td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Date'))   
                                    <td>{{ $order->order_date }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Status'))   
                                    <td>{{ $order->sataus->status_name }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Price'))   
                                    <td>{{ \App\Models\OrderDetail::where('order_id', $order->id)->sum('order_price_total') }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Paid'))   
                                    <td>{{ \App\Models\OrderPayment::where('order_id', $order->id)->sum('price') }}</td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Remaining'))   
                                    <td>
                                        {{
                                            \App\Models\OrderDetail::where('order_id', $order->id)->sum('order_price_total') - 
                                            \App\Models\OrderPayment::where('order_id', $order->id)->sum('price')
                                        }}
                                    </td>
                                    @endif
                                    @if(auth()->user()->can('Orders View Actions'))   
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn ripple btn-primary" data-toggle="dropdown" type="button">
                                                ...
                                            </button>
                                            <div class="dropdown-menu tx-13">

                                                @if(auth()->user()->can('Orders View Actions'))   
                                                <a class="dropdown-item" href="{{ route('show_order', $order->id) }}">
                                                    <i class="las la-eye"></i> {{ trans('pages/orders/default.show_order') }}
                                                </a>
                                                @endif
                                                @if(auth()->user()->can('Orders View Status'))
                                                <a class="dropdown-item" href="{{ route('orders.show', $order->id) }}">
                                                    <i class="las la-eye"></i> {{ trans('pages/orders/default.change_status') }}
                                                </a>
                                                @endif
                                                @if(auth()->user()->can('Show Order Payment'))
                                                <a class="dropdown-item" href="{{ route('show_payment', $order->id) }}">
                                                    <i class="las la-eye"></i> {{ trans('pages/orders/default.payment') }}
                                                </a>
                                                @endif
                                                @if(auth()->user()->can('Edit Order'))
                                                <a class="dropdown-item" href="{{ route('orders.edit', $order->id) }}">
                                                    <i class="fas fa-edit"></i> {{ trans('pages/orders/default.edit') }}
                                                </a>
                                                @endif
                                                @if(auth()->user()->can('Delete Order'))
                                                <form id="deleteForm" action="{{ route('orders.destroy', $order->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/orders/default.warnig_orders') }}')">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="dropdown-item text-danger">
                                                        <i class="fas fa-trash"></i> {{ trans('pages/orders/default.delete') }}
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
                                    <td colspan="8" class="text-center">
                                        {{ trans('pages/orders/default.No_data_available_to_display') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {!! $orders -> withQueryString()->links('vendor.pagination.custom') !!}

                </div>
            </div>
        </div>
    </div>
</div>
<!-- row closed -->
@endsection

@section('js')
@endsection