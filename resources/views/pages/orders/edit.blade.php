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
    <form action="{{ Route('orders.update', $orders->id) }}" method="post" enctype="multipart/form-data">
        @method('put')
        @csrf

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
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <p class="mg-b-10">{{ trans('pages/orders/labels.client_id') }}</p>
                            <select name="client_id" class="form-control SlectBox">
                                <option value="" selected disabled>-- {{ trans('pages/orders/default.choice') }} --</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" @selected($client->id == $orders->client_id)>{{ $client->client_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ trans('pages/orders/labels.client_nationality') }}</label>
                            <input type="text" class="form-control" name="client_nationality" value="{{ old('client_nationality', $orders ->client_nationality) }}">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <p class="mg-b-10">{{ trans('pages/orders/labels.order_transfer_file') }}</p>
                        <div class="custom-file">
                            <input class="custom-file-input" type="file" name="order_transfer_file" value="{{ old('order_transfer_file', $orders->order_transfer_file) }}">
                            <label class="custom-file-label">{{ trans('pages/orders/labels.order_transfer_file') }}</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <button class="btn btn-primary btn-block biw" id="add-order-form-btn">
                            <i class="fa fa-plus"></i> {{ trans('pages/orders/default.add') }}
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-1">
                        <label>{{ trans('pages/orders/labels.order_qty') }}</label>
                    </div>
                    @foreach ([
                        'nationality' => 'pages/orders/labels.nationality',
                        'hours_duty' => 'pages/orders/labels.hours_duty',
                        'postion' => 'pages/orders/labels.postion',
                        'salary' => 'pages/orders/labels.salary',
                        'order_value' => 'pages/orders/labels.order_value',
    
    
                    ] as $field => $label)
                        <div class="col-lg-2">
                            <p class="mg-b-10">{{ trans($label) }}</p>
                        </div>
                    @endforeach
                    <div class="col-lg-1">
                        <label>{{ trans('pages/orders/default.delete') }}</label>
                    </div>
                </div>

                <div class="showResults" id="showResults">
                  @php
                      $orderDetails = old('order_qty') ? collect(old('order_qty')) : $detils;
                  @endphp
                  @foreach ($orderDetails as $index => $detil)
                  <div class="row root" data-repeater-item>
                      <div class="col col-lg-1">
                          <div class="form-group">
                              <input type="text" class="form-control" name="order_qty[]" value="{{ old("order_qty.$index", $detil->order_qty ?? '') }}">
                          </div>
                      </div>
                      <div class="col col-lg-2">
                          <div class="form-group">
                              <input type="text" class="form-control" name="nationalities[]" value="{{ old("nationalities.$index", $detil->nationalities ?? '') }}">
                          </div>
                      </div>
                      <div class="col col-lg-2">
                        <div class="form-group">
                            <input type="text" class="form-control" name="hours_duty[]" value="{{ old("hours_duty.$index", $detil->hours_duty ?? '') }}">
                        </div>
                    </div>
                      <div class="col col-lg-2">
                          <div class="form-group">
                              <input type="text" class="form-control" name="postions[]" value="{{ old("postions.$index", $detil->postions ?? '') }}">
                          </div>
                      </div>
                      <div class="col col-lg-2">
                          <div class="form-group">
                              <input type="text" class="form-control" name="salary[]" value="{{ old("salary.$index", $detil->salary ?? '') }}">
                          </div>
                      </div>
                      <div class="col col-lg-2">
                          <div class="form-group">
                              <input type="text" class="form-control" name="order_price_total[]" value="{{ old("order_price_total.$index", $detil->order_price_total ?? '') }}">
                          </div>
                      </div>
                      <div class="col col-lg-1" id="dele_btn" style="font-size:25px">
                          <a onclick="removeOrder(this);" href="javascript:void(0);">
                              <i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>
                          </a>
                      </div>
                  </div>
                  @endforeach
              </div>

                <div class="modal-footer">
                    <button class="btn ripple btn-primary" type="submit">{{ trans('pages/orders/default.save') }}</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('js')
    <script>
        $('button.biw').click(function(evt) {
            evt.preventDefault();
            $('#showResults').append(`
                <div class="row root" data-repeater-item>
                    <div class="col-lg-1">
                        <input type="text" class="form-control" name="order_qty[]">
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" name="nationalities[]">
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" name="hours_duty[]">
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" name="postions[]">
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" name="salary[]">
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" name="order_price_total[]">
                    </div>
                    <div class="col-lg-1 text-center">
                        <a onclick="removeOrder(this);" href="javascript:void(0);" class="btn btn-danger btn-sm">X</a>
                    </div>
                </div>`);
        });

        function removeOrder(element) {
            $(element).closest('.row').remove();
        }
    </script>
@endsection