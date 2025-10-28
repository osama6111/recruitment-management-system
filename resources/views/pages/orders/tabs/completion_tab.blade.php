<div class="tab-pane {{ $isPaidInFull ? 'active' : '' }}" id="tab4">
    <form action="{{ route('ordercompletion', $orders->id) }}" method="POST">
        @csrf

        <div class="row">
            <div class="col col-lg-6">
                <div class="form-group">
                    <label for="examplesection1">{{  trans('pages/clients/labels.client_name') }} </label>
                    <input readonly type="text" class="form-control" id="" name="" value="{{  $orders->client->client_name }}">
                </div>
            </div>
            <div class="col col-lg-6">
                <div class="form-group">
                    <label for="examplesection1"> {{  trans('pages/orders/labels.completion_date') }} </label>
                    <input type="date" class="form-control" id="completion_date" name="completion_date" value="{{ old('completion_date', '') }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col col-lg-6">
                <div class="form-group">
                    <label for="examplesection1"> {{  trans('pages/orders/labels.order_price_total') }} </label>
                    <input readonly type="text" class="form-control" id="" name="" value="{{ \App\Models\OrderDetail::where('order_id', '=', $orders ->id)->sum('order_price_total')}}">
                </div>
            </div>
            <div class="col col-lg-6">
                <div class="form-group">
                    <label for="examplesection1"> {{  trans('pages/orders/labels.total_paid') }}  </label>
                    <input type="text" class="form-control" id="total_paid" name="total_paid" value="{{ old('total_paid', $orders->payment_total) }}">
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn ripple btn-primary" type="submit">{{  trans('pages/orders/default.save') }}</button>
        </div>
    </form>
</div>