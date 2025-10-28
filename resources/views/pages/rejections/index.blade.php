@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pages/rejections/default.breadcrumb_home') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/rejections/default.breadcrumb_curent') }}</span>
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
                
                <div class="table-responsive">
                    <table class="table text-md-nowrap" id="example1">
                        <thead>
                            <tr>
                                @if(auth()->user()->can('Rejecteds View Serial Number'))       
                                <th class="wd-lg-16p">{{ trans('pages/orders/labels.serial_number') }}</th>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Client Name'))        
                                <th class="wd-lg-16p">{{ trans('pages/clients/labels.client_name') }}</th>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Company Name'))        
                                <th class="wd-lg-16p">{{ trans('pages/clients/labels.company') }}</th>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Total Rejected'))       
                                <th class="wd-lg-16p tx-right">{{ trans('pages/rejections/labels.rejection_count') }}</th>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Actions'))       
                                <th class="wd-lg-16p tx-right">{{ trans('pages/rejections/default.processes') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rejections as $rejection)
                            <tr>

                                @if(auth()->user()->can('Rejecteds View Serial Number'))       
                                <td>{{ $rejection->order->serial_number }}</td>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Client Name'))        
                                <td>{{ $rejection->order->client->client_name }}</td>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Company Name'))        
                                <td>{{ $rejection->order->client->company }}</td>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Total Rejected'))       
                                <td>{{ $rejection->rejectionArrays()->count() }}</td>
                                @endif
                                @if(auth()->user()->can('Rejecteds View Actions'))       
                                <td>
                                    <div class="dropdown dropright">
                                        <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary" data-toggle="dropdown" type="button">
                                            {{ trans('pages/acceptances/default.choice') }}
                                        </button>
                                        <div class="dropdown-menu" style="top: 10px !important;">
                                            @if(auth()->user()->can('Back Rejected'))
                                            <a class="dropdown-item" href="{{ route('rejections.edit', $rejection->id) }}">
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
                                <td colspan="3" class="text-center">{{ trans('pages/acceptances/default.No_data_available_to_display') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {!! $rejections -> withQueryString()->links('vendor.pagination.custom') !!}

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
// يمكنك إضافة أي سكريبتات هنا إذا لزم الأمر
</script>
@endsection
