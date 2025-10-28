@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pages/ratings/default.breadcrumb_home') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/ratings/default.breadcrumb_curent') }}</span>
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
                        <li> {{ $error }} </li>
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
                                    @if(auth()->user()->can('Ratings View Serial Number'))   
                                    <th class="wd-lg-16p">{{ trans('pages/orders/labels.serial_number') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Client Name'))   
                                    <th class="wd-lg-16p">{{ trans('pages/clients/labels.client_name') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Company Name'))   
                                    <th class="wd-lg-16p">{{ trans('pages/clients/labels.company') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Required Number'))  
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/ratings/labels.required_number') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Accepted'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/ratings/labels.accepted') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Rejected'))  
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/ratings/labels.rejected') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Waiting'))   
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/ratings/labels.waiting') }}</th>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Actions'))  
                                    <th class="wd-lg-16p tx-right">{{ trans('pages/ratings/default.processes') }}</th>
                                    @endif

                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ratings as $rating)
                                <tr>

                                    @if(auth()->user()->can('Ratings View Serial Number'))   
                                    <td>{{ $rating->order->serial_number }}</td>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Client Name'))   
                                    <td>{{ $rating->order->client->client_name }}</td>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Company Name'))   
                                    <td>{{ $rating->order->client->company }}</td>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Required Number'))  
                                    <td>{{ $rating->order->detail->sum('order_qty') }}</td>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Accepted'))   
                                    <td>{{ $rating->order->acceptanceArrays->count() }}</td>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Rejected'))  
                                    <td>{{ $rating->order->rejectionArray->count() }}</td>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Waiting'))   
                                    <td>{{ $rating->order->interviewWorkers->count() }}</td>
                                    @endif
                                    @if(auth()->user()->can('Ratings View Actions'))  
                                    <td>
                                        <div class="dropdown dropright">
                                            <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
                                                data-toggle="dropdown" type="button">
                                                {{ trans('pages/ratings/default.choice') }}
                                            </button>
                                            <div class="dropdown-menu text-center" style="top: 10px !important;">
                                                @if(auth()->user()->can('Edit Rating'))
                                                <a class="dropdown-item" href="{{ route('ratings.edit', $rating->id) }}">
                                                    <i class="las la-eye"></i> {{ trans('pages/ratings/default.rating') }}
                                                </a>
                                                @endif

                                            </div>
                                        </div>
                                    </td>
                                    @endif

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7">{{ trans('pages/ratings/default.No_data_available_to_display') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {!! $ratings -> withQueryString()->links('vendor.pagination.custom') !!}

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // يمكنك إضافة أي سكربت هنا لاحقًا
</script>
@endsection
