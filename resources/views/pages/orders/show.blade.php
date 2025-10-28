@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">{{ trans('pages/orders/default.breadcrumb_home') }}</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/orders/default.breadcrumb_curent') }}</span>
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

                    <div class="text-wrap">
                        <div class="example">
                            <div class="panel panel-primary tabs-style-2">
                                <div class="tab-menu-heading">
                                    <div class="tabs-menu1">
                                        <ul class="nav panel-tabs main-nav-line">

                                        @if(optional($orders->orderCompletions)->count() > 0)
                                            <li><a href="#tab5" class="nav-link {{ !$isPaidInFull ? 'active' : '' }}" data-toggle="tab">{{ trans('pages/orders/show.commet') }}</a></li>
                                            @if(optional($orders->orderCompletions)->count() < 0)
                                            <li><a href="#tab6" class="nav-link" data-toggle="tab">{{ trans('pages/orders/show.reject') }}</a></li>
                                            @endif
                                        @elseif(optional($orders->orderComments)->count() > 0)
                                            @if ($isPaidInFull)
                                            <li><a href="#tab4" class="nav-link active" data-toggle="tab">{{ trans('pages/orders/show.complete') }}</a></li>
                                            @endif
                                            <li><a href="#tab6" class="nav-link {{ !$isPaidInFull ? 'active' : '' }}" data-toggle="tab">{{ trans('pages/orders/show.reject') }}</a></li>
                                        @elseif(optional($orders->orderRejections)->count() > 0)
                                            @if ($isPaidInFull)
                                            <li><a href="#tab4" class="nav-link active" data-toggle="tab">{{ trans('pages/orders/show.complete') }}</a></li>
                                            @endif
                                            <li><a href="#tab5" class="nav-link {{ !$isPaidInFull ? 'active' : '' }}" data-toggle="tab">{{ trans('pages/orders/show.commet') }}</a></li>
                                        @else
                                            @if ($isPaidInFull)
                                            <li><a href="#tab4" class="nav-link active" data-toggle="tab">{{ trans('pages/orders/show.complete') }}</a></li>
                                            @endif
                                            <li><a href="#tab5" class="nav-link {{ !$isPaidInFull ? 'active' : '' }}" data-toggle="tab">{{ trans('pages/orders/show.commet') }}</a></li>
                                            <li><a href="#tab6" class="nav-link" data-toggle="tab">{{ trans('pages/orders/show.reject') }}</a></li>
                                        @endif
                                        

{{--                                             
                                            @if ($isPaidInFull)
                                                <li><a href="#tab4" class="nav-link active" data-toggle="tab">{{ trans('pages/orders/show.complete') }}</a></li>
                                            @endif
                                            <li><a href="#tab5" class="nav-link {{ !$isPaidInFull ? 'active' : '' }}" data-toggle="tab">{{ trans('pages/orders/show.commet') }}</a></li>
                                            <li><a href="#tab6" class="nav-link" data-toggle="tab">{{ trans('pages/orders/show.reject') }}</a></li>
                                       --}}
                                        </ul>
                                    </div>
                                </div>
                                <div class="panel-body tabs-menu-body main-content-body-right border">
                                    <div class="tab-content">

                                    @if(optional($orders->orderCompletions)->count() > 0)
                                        @include('pages.orders.tabs.comment_tab', ['orders' => $orders])
                                        @if(optional($orders->orderCompletions)->count() < 0)
                                        @include('pages.orders.tabs.rejection_tab', ['orders' => $orders])
                                        @endif
                                    @elseif(optional($orders->orderComments)->count() > 0)
                                        @if ($isPaidInFull)
                                        @include('pages.orders.tabs.completion_tab', ['orders' => $orders])
                                        @endif
                                        @include('pages.orders.tabs.rejection_tab', ['orders' => $orders])
                                    @elseif(optional($orders->orderRejections)->count() > 0)
                                        @if ($isPaidInFull)
                                        @include('pages.orders.tabs.completion_tab', ['orders' => $orders])
                                        @endif
                                        @include('pages.orders.tabs.comment_tab', ['orders' => $orders])
                                    @else
                                        @if ($isPaidInFull)
                                        @include('pages.orders.tabs.completion_tab', ['orders' => $orders])
                                        @endif
                                        {{-- Comment Tab --}}
                                        @include('pages.orders.tabs.comment_tab', ['orders' => $orders])
                                        {{-- Rejection Tab --}}
                                        @include('pages.orders.tabs.rejection_tab', ['orders' => $orders])
                                    @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
@endsection
