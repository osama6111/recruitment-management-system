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
                @if ($workers->count() > 0)
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="accordion accordion-dark" id="accordion2" role="tablist">
                            @foreach ($workers as $worker)
                            <form action="{{ route('employmentcontracts.update', $acceptances->id) }}" method="post">
                                @method('put')
                                @csrf
                                <div class="card mb-0">
                                    <div class="card-header" id="headingOne2{{ $worker->id }}" role="tab">
                                        <a class="float-right" data-toggle="collapse" href="#collapseOne2{{ $worker->id }}" class="collapsed">
                                            {{ $worker->worker->worker_name }}
                                        </a>
                                        <a class="float-left" data-toggle="collapse" href="#collapseOne2{{ $worker->id }}" class="collapsed">
                                            {{ $worker->worker->worker_status == 3 ? trans('pages/employmentcontracts/labels.contracted_done') : trans('pages/employmentcontracts/labels.wait_for_contracted') }}
                                        </a>
                                    </div>

                                    <div class="collapse show" id="collapseOne2{{ $worker->id }}" role="tabpanel">
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>{{ trans('pages/clients/labels.client_name') }}</label>
                                                <input type="text" class="form-control" value="{{ $worker->order->client->client_name }}" readonly>
                                            </div>

                                            <div class="form-group">
                                                <label>{{ trans('pages/employmentcontracts/labels.contract_date') }}</label>
                                                <input type="date" name="contract_date" class="form-control" value="{{ old('contract_date') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>{{ trans('pages/employmentcontracts/labels.c_year') }}</label>
                                                <input type="number" name="c_year" class="form-control" value="{{ old('c_year') }}" placeholder="{{ trans('pages/employmentcontracts/labels.c_year') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>{{ trans('pages/employmentcontracts/labels.c_month') }}</label>
                                                <input type="number" name="c_month" class="form-control" value="{{ old('c_month') }}" placeholder="{{ trans('pages/employmentcontracts/labels.c_month') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>{{ trans('pages/employmentcontracts/labels.c_day') }}</label>
                                                <input type="number" name="c_day" class="form-control" value="{{ old('c_day') }}" placeholder="{{ trans('pages/employmentcontracts/labels.c_day') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>{{ trans('pages/employmentcontracts/labels.contract_salary') }}</label>
                                                <input type="number" name="contract_salary" class="form-control" value="{{ old('contract_salary') }}" placeholder="{{ trans('pages/employmentcontracts/labels.contract_salary') }}">
                                            </div>

                                            <input type="hidden" name="worker_id" value="{{ $worker->worker->id }}">
                                            <div class="form-group">
                                                <button class="btn ripple btn-primary" type="submit">{{ trans('pages/employmentcontracts/default.save') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="card-body">
                        <div class="alert alert-danger">
                            <ul>
                                <li>{{ trans('pages/employmentcontracts/default.No_data_available_to_display') }}</li>
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('js')
@endsection
