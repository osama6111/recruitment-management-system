@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pages/contracts/default.breadcrumb_home') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/contracts/default.breadcrumb_curent') }}</span>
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
                            <li> {{ $error }} </li>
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
                                    @if(auth()->user()->can('Contracts View Serial Number')) 
                                    <th class="wd-lg-16p">{{ trans('pages/orders/labels.serial_number') }}</th>
                                    @endif
                                    @if(auth()->user()->can('EContracts View Worker Name'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/contracts/labels.worker_id') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Client Name'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/contracts/labels.work_with') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Company Name'))  
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/clients/labels.company') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Salary'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/contracts/labels.contract_salary') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Contract Date'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/contracts/labels.contract_date') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Contract End Date'))  
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/contracts/labels.contract_end') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Actions'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/contracts/default.processes') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($contracts as $contract)
                                <tr>

                                    @if(auth()->user()->can('Contracts View Serial Number')) 
                                    <td>{{ $contract->order->serial_number }}</td>
                                    @endif
                                    @if(auth()->user()->can('EContracts View Worker Name'))   
                                    <td>{{ $contract->worker->worker_name ?? '-' }}</td>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Client Name'))   
                                    <td>{{ $contract->order->client->client_name ?? '-' }}</td>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Company Name'))  
                                    <td>{{ $contract->order->client->company ?? '-' }}</td>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Salary'))   
                                    <td>{{ $contract->contract_salary }}</td>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Contract Date'))   
                                    <td>{{ $contract->contract_date }}</td>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Contract End Date'))  
                                    <td>{{ $contract->contract_end }}</td>
                                    @endif
                                    @if(auth()->user()->can('Contracts View Actions'))   
                                    <td>
                                        <div class="dropdown dropright">
                                            <button class="btn ripple btn-primary" data-toggle="dropdown" type="button">
                                                {{ trans('pages/contracts/default.choice') }}
                                            </button>
                                            <div class="dropdown-menu" style="top: 10px !important;">
                                                @if(auth()->user()->can('Delete Contracts'))
                                                <form action="{{ URL::Route('contracts.destroy', $contract->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/contracts/default.warnig_contracts') }}')">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="dropdown-item" type="submit">
                                                        <i class="las la-trash"></i> {{ trans('pages/contracts/default.delete') }}
                                                    </button>
                                                </form>
                                                @endif
                                                @if(auth()->user()->can('End Contracts'))
                                                <a class="dropdown-item" href="{{ Route('contracts.edit', $contract->id) }}">
                                                    <i class="las la-edit"></i> {{ trans('pages/contracts/default.end_contracted') }}
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    @endif

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        {{ trans('pages/contracts/default.No_data_available_to_display') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {!! $contracts -> withQueryString()->links('vendor.pagination.custom') !!}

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
    // يمكنك إضافة أكواد JavaScript هنا إذا لزم الأمر
</script>
@endsection
