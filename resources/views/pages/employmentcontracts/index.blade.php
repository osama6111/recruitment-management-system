@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pages/employmentcontracts/default.breadcrumb_home') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/employmentcontracts/default.breadcrumb_curent') }}</span>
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

                {{-- Start session messages --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{-- End session messages --}}

                <div class="row">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    @if(auth()->user()->can('Employment Contracts View Serial Number'))    
                                    <th class="wd-lg-16p">{{ trans('pages/acceptances/labels.order_id') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Client Name'))    
                                    <th class="wd-lg-16p">{{ trans('pages/clients/labels.client_name') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Company Name'))    
                                    <th class="wd-lg-16p">{{ trans('pages/clients/labels.company') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Required Number'))    
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/employmentcontracts/labels.number_of_worker_neded') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Number Of Contracted Workers'))    
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/employmentcontracts/labels.number_of_contracted') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Actions'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/acceptances/default.processes') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($acceptances as $acceptance)
                                <tr>

                                    @if(auth()->user()->can('Employment Contracts View Serial Number'))    
                                    <td>{{ $acceptance->order->serial_number }}</td>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Client Name'))    
                                    <td>{{ $acceptance->order->client->client_name }}</td>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Company Name'))    
                                    <td>{{ $acceptance->order->client->company }}</td>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Required Number'))    
                                    <td>{{ \App\Models\AcceptanceArray::where('order_id', $acceptance->order_id)->count() }}</td>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Number Of Contracted Workers'))    
                                    <td>{{ \App\Models\Contract::where('order_id', $acceptance->order_id)->count() }}</td>
                                    @endif
                                    @if(auth()->user()->can('Employment Contracts View Actions'))   
                                    <td>
                                        <div class="dropdown dropright">
                                            <button class="btn ripple btn-primary" data-toggle="dropdown" type="button">
                                                {{ trans('pages/employmentcontracts/labels.contracted') }}
                                            </button>
                                            <div class="dropdown-menu" style="top: 10px !important;">
                                                @if(auth()->user()->can('Edit Employment Contracts'))
                                                <a class="dropdown-item" href="{{ route('employmentcontracts.edit', $acceptance->id) }}">
                                                    <i class="las la-edit"></i> {{ trans('pages/employmentcontracts/labels.contracted') }}
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>                                    
                                    @endif

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">{{ trans('pages/employmentcontracts/default.No_data_available_to_display') }}</td>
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
    // يمكنك إضافة أي كود جافا سكريبت هنا عند الحاجة
</script>
@endsection
