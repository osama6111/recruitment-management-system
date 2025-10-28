@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto"> 
                {{ trans('pages/acceptances/default.breadcrumb_home') }} 
            </h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">
                / {{ trans('pages/acceptances/default.title') }}
            </span>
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
                
                {{-- عرض رسائل الأخطاء --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="row">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    @if(auth()->user()->can('Accepteds View Serial Number'))                                    <th class="wd-lg-16p">{{ trans('pages/orders/labels.serial_number') }}</th>
                                    <th class="wd-lg-16p">{{ trans('pages/orders/labels.serial_number') }}</th>                                    
                                    @endif
                                    @if(auth()->user()->can('Accepteds View Client Namer'))   
                                    <th class="wd-lg-16p">{{ trans('pages/clients/labels.client_name') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Accepteds View Company Name'))   
                                    <th class="wd-lg-16p">{{ trans('pages/clients/labels.company') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Accepteds View Total Accepted'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/acceptances/labels.acceptance_count') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Accepteds View Actions'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/acceptances/default.processes') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($acceptances as $acceptance)
                                    <tr>

                                        @if(auth()->user()->can('Accepteds View Serial Number'))                                    <th class="wd-lg-16p">{{ trans('pages/orders/labels.serial_number') }}</th>
                                        <td>{{ $acceptance->order->serial_number }}</td>
                                        @endif
                                        @if(auth()->user()->can('Accepteds View Client Namer'))   
                                        <td>{{ $acceptance->order->client->client_name }}</td>
                                        @endif
                                        @if(auth()->user()->can('Accepteds View Company Name'))   
                                        <td>{{ $acceptance->order->client->company }}</td>
                                        @endif
                                        @if(auth()->user()->can('Accepteds View Total Accepted'))   
                                        <td>{{ \App\Models\AcceptanceArray::where('order_id', $acceptance->order_id)->count() }}</td>
                                        @endif
                                        @if(auth()->user()->can('Accepteds View Actions'))   
                                        <td>
                                            <div class="dropdown dropright">
                                                <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
                                                    data-toggle="dropdown" type="button">
                                                    {{ trans('pages/acceptances/default.choice') }}
                                                </button>
                                                <div class="dropdown-menu" style="top: 10px !important;">
                                                    @if(auth()->user()->can('Back Accepted'))
                                                    <a class="dropdown-item" href="{{ route('acceptances.edit', $acceptance->id) }}">
                                                        <i class="las la-eye"></i> {{ trans('pages/acceptances/default.back') }}
                                                    </a>
                                                    @endif                                            
                                                </div>
                                            </div>
                                        </td>                                        
                                        @endif

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7"> {{ trans('pages/acceptances/default.No_data_available_to_display') }} </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {!! $acceptances -> withQueryString()->links('vendor.pagination.custom') !!}

                    </div>
                </div> 

            </div>
        </div>
    </div>
</div>
<!-- row closed -->
@endsection

@section('js')
<script>
// يمكنك إضافة سكريبتات هنا إن لزم الأمر
</script>
@endsection
