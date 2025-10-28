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
                / {{ trans('pages/acceptances/default.breadcrumb_curent') }}
            </span>
        </div>
    </div>
</div>
<!-- breadcrumb -->
@endsection

@section('content')

<form action="{{ route('acceptances.update', $acceptances->id) }}" method="post">
    @method('put')
    @csrf

    <div class="row">
        <div class="col-xl-12">
            <div class="card mg-b-20">

                @if ($workers->count() > 0)
                <div class="card-body">

                    <!-- Start session messages -->
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                            <li> {{ $error }} </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <!-- End session messages -->

                    @foreach ($workers as $worker)
                    <div class="row">
                        <input type="hidden" name="worker_id[]" value="{{ $worker->id }}">

                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>{{ trans('pages/workers/labels.worker_name') }}</label>
                                <input type="text" class="form-control" value="{{ $worker->worker->worker_name }}" readonly>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>{{ trans('pages/workers/labels.nationality') }}</label>
                                <input type="text" class="form-control" value="{{ $worker->worker->worker_detail->nationality }}" readonly>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>{{ trans('pages/workers/labels.asking_sallary') }}</label>
                                <input type="text" class="form-control" value="{{ $worker->worker->worker_detail->asking_sallary }}" readonly>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="mb-4">
                                <p class="mg-b-10">{{ trans('pages/ratings/labels.rating_status') }}</p>
                                <select name="rating_status[]" class="form-control SlectBox">
                                    <option value="2" selected>{{ trans('pages/ratings/labels.rating_status_2') }}</option>
                                    <option value="1">{{ trans('pages/ratings/labels.rating_status_1') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>

                <div class="modal-footer">
                    <button class="btn ripple btn-primary" type="submit">
                        {{ trans('pages/ratings/default.save') }}
                    </button>
                </div>

                @else
                <div class="card-body">
                    <div class="alert alert-danger">
                        <ul>
                            <li>{{ trans('pages/ratings/default.No_data_available_to_display') }}</li>
                        </ul>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</form>

@endsection

@section('js')
@endsection
