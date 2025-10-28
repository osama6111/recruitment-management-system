@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pages/interviews/default.breadcrumb_home') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/interviews/default.breadcrumb_curent') }}</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="mb-3 mb-xl-0">
            @if(auth()->user()->can('Create Interview'))
            <a class="btn btn-outline-primary btn-block" href="{{ route('interviews.create') }}">
                {{ trans('pages/interviews/default.add_interviews') }}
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

                <div class="table-responsive">
                    <table class="table text-md-nowrap" id="example1">
                        <thead>
                            <tr>
                                @if(auth()->user()->can('Interviews View Serial Number'))   
                                <th class="wd-lg-14p">{{ trans('pages/orders/labels.serial_number') }}</th>
                                @endif 
                                @if(auth()->user()->can('Interviews View Client Name'))   
                                <th class="wd-lg-14p">{{ trans('pages/clients/labels.client_name') }}</th>
                                @endif 
                                @if(auth()->user()->can('Interviews View Date'))   
                                <th class="wd-lg-14p tx-right">{{ trans('pages/interviews/labels.date_day') }}</th>
                                @endif 
                                @if(auth()->user()->can('Interviews View Time'))   
                                <th class="wd-lg-14p tx-right">{{ trans('pages/interviews/labels.time_day') }}</th>
                                @endif 
                                @if(auth()->user()->can('Interviews View Location/Link'))   
                                <th class="wd-lg-14p tx-right">{{ trans('pages/interviews/labels.location_id') }}</th>
                                @endif 
                                @if(auth()->user()->can('Interviews View Choice'))   
                                <th class="wd-lg-14p tx-right">{{ trans('pages/interviews/default.choice') }}</th>
                                @endif 
                                @if(auth()->user()->can('Interviews View Type'))   
                                <th class="wd-lg-14p tx-right">{{ trans('pages/interviews/labels.interview_type') }}</th>
                                @endif 
                                @if(auth()->user()->can('Interviews View Actions'))   
                                <th class="wd-lg-14p tx-right">{{ trans('pages/interviews/default.processes') }}</th>
                                @endif 


                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($interviews as $interview)
                                <tr>

                                    @if(auth()->user()->can('Interviews View Serial Number'))   
                                    <td>{{ $interview->order->serial_number }}</td>
                                    @endif 
                                    @if(auth()->user()->can('Interviews View Client Name'))   
                                    <td>{{ $interview->order->client->client_name }}</td>
                                    @endif 
                                    @if(auth()->user()->can('Interviews View Date'))   
                                    <td>{{ $interview->date_day }}</td>
                                    @endif 
                                    @if(auth()->user()->can('Interviews View Time'))   
                                    <td>{{ $interview->time_day }}</td>
                                    @endif 
                                    @if(auth()->user()->can('Interviews View Location/Link'))   
                                    <td>{{ $interview->location }}</td>
                                    @endif 
                                    @if(auth()->user()->can('Interviews View Choice'))   
                                    <td>
                                        <a class="dropdown-item" href="">
                                            <i class="las la-eye"></i>
                                            {{ trans('pages/interviews/default.choice') }} {{ $interview->worker_lists->count() }}
                                            {{ trans('pages/interviews/default.from') }} {{ $interview->order->worker_counter }}
                                        </a>
                                    </td>                                    
                                    @endif 
                                    @if(auth()->user()->can('Interviews View Type'))   
                                    <td>{{ $interview->interview_type == 1 ? trans('pages/interviews/labels.interview_type_1') : trans('pages/interviews/labels.interview_type_2') }}</td>
                                    @endif 
                                    @if(auth()->user()->can('Interviews View Actions'))   
                                    <td>
                                        <div class="dropdown dropright">
                                            <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary" data-toggle="dropdown" type="button">
                                                {{ trans('pages/interviews/default.choice') }}
                                            </button>
                                            <div class="dropdown-menu" style="top: 10px !important;">
                                                @if(auth()->user()->can('Delete Interview'))
                                                <form action="{{ route('interviews.destroy', $interview->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/interviews/default.warnig_interviews') }}')">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="dropdown-item" type="submit">
                                                        <i class="las la-trash"></i> {{ trans('pages/interviews/default.delete') }}
                                                    </button>
                                                </form>
                                                @endif
                                                @if(auth()->user()->can('Edit Interview'))
                                                <a class="dropdown-item" href="{{ route('interviews.edit', $interview->id) }}">
                                                    <i class="las la-edit"></i> {{ trans('pages/interviews/default.edit') }}
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>                                    
                                    @endif 


                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">{{ trans('pages/interviews/default.No_data_available_to_display') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {!! $interviews -> withQueryString()->links('vendor.pagination.custom') !!}


                </div>
            </div>
        </div>
    </div>
</div>
<!-- row closed -->
@endsection

@section('js')
<script>
// يمكنك إضافة سكريبتات JavaScript هنا إذا لزم الأمر
</script>
@endsection
