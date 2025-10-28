@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">
                    {{ trans('pages/workers/default.breadcrumb_home') }}
                </h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">
                    / {{ trans('pages/workers/default.breadcrumb_curent') }}
                </span>
            </div>
        </div>

        <div class="d-flex my-xl-auto right-content">
            <div class="d-flex" style="gap: 10px;">
                @if(auth()->user()->can('Create Worker'))
                <a class="btn btn-outline-primary" href="{{ route('workers.create') }}">
                    {{ trans('pages/workers/default.add_worker') }}
                </a>            
                @endif
                @if(auth()->user()->can('Import Worker'))
                <a class="btn btn-outline-primary" href="{{ route('import.form') }}">
                    {{ trans('pages/workers/default.excel') }}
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

                    {{-- start session messages --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    {{-- end session messages --}}

                    <div class="row">
                        <div class="table-responsive">
                            <table class="table text-md-nowrap" id="example1">
                                <thead>
                                    <tr>
                                        @if(auth()->user()->can('Workers View Worker Name')) 
                                        <th class="wd-lg-11p">{{ trans('pages/workers/labels.worker_name') }}</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Position'))
                                        <th class="wd-lg-11p">{{ trans('pages/workers/labels.postion') }}</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Accommodation')) 
                                        <th class="wd-lg-11p">{{ trans('pages/workers/labels.accommodation') }}</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Igama Number'))
                                        <th class="wd-lg-11p tx-right">{{ trans('pages/workers/labels.residence_num') }}</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Igama Date'))
                                        <th class="wd-lg-11p tx-right">{{ trans('pages/workers/labels.residence_date') }}</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Igama Status')) 
                                        <th class="wd-lg-11p tx-right">{{ trans('pages/workers/labels.residence_status_id') }}</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Cv File')) 
                                        <th class="wd-lg-11p tx-right">Cv File</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Profile Image')) 
                                        <th class="wd-lg-11p tx-right">Profile Image</th>
                                        @endif
                                        @if(auth()->user()->can('Workers View Actions')) 
                                        <th class="wd-lg-11p tx-right">{{ trans('pages/workers/default.processes') }}</th>
                                        @endif

                                    </tr>
                                    
                                </thead>
                                <tbody>
                                    @forelse ($workers as $worker)
                                        <tr>

                                            @if(auth()->user()->can('Workers View Worker Name')) 
                                            <td>{{ $worker->worker_name }}</td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Position'))
                                            <td>{{ $worker->worker_detail->potition->postion_name }}</td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Accommodation')) 
                                            <td>{{ $worker->worker_detail->accommodation }}</td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Igama Number'))
                                            <td>{{ $worker->residence_num }}</td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Igama Date'))
                                            <td>{{ $worker->residence_date }}</td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Igama Status')) 
                                            <td>{{ $worker->residence_status->residence_status_name }}</td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Cv File')) 
                                            <td>
                                                <a href="{{ route('cv_file_download', $worker->id) }}">
                                                    <i class="las la-eye" style="font-size: 25px;"></i>
                                                </a>
                                            </td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Profile Image')) 
                                            <td>
                                                <a href="{{ route('profile_image_download', $worker->id) }}">
                                                    <i class="las la-eye" style="font-size: 25px;"></i>
                                                </a>
                                            </td>
                                            @endif
                                            @if(auth()->user()->can('Workers View Actions')) 
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn ripple btn-primary" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        {{ trans('pages/workers/default.choice') }}
                                                    </button>
                                                    <div class="dropdown-menu tx-13">
                                                        {{-- @if(auth()->user()->can('Show Worker'))
                                                        <a class="dropdown-item btn btn-sm btn-info" href="{{ route('workers.show', $worker->id) }}">
                                                            <i class="las la-eye"></i> {{ trans('pages/workers/default.show') }}
                                                        </a>
                                                        @endif --}}
                                                        @if(auth()->user()->can('Edit Worker'))
                                                        <a class="dropdown-item btn btn-sm btn-info" href="{{ route('workers.edit', $worker->id) }}">
                                                            <i class="las la-pen"></i> {{ trans('pages/workers/default.edit') }}
                                                        </a>
                                                        @endif
                                                        @if(auth()->user()->can('Delete Worker'))
                                                        <form id="deleteForm" action="{{ route('workers.destroy', $worker->id) }}" method="post" onsubmit="return confirm('{{ trans('pages/workers/default.warnig_worker') }}')">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="dropdown-item btn btn-sm btn-info">
                                                                <i class="las la-trash"></i> {{ trans('pages/workers/default.delete') }}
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
                                            <td colspan="7">{{ trans('pages/workers/default.No_data_available_to_display') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            {!! $workers -> withQueryString()->links('vendor.pagination.custom') !!}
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



</script>
@endsection
