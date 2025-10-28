<div class="tab-pane {{ !$isPaidInFull ? 'active' : '' }}" id="tab6">
    <form action="{{ route('orderrejection', $orders->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    
    <div class="row">
        <div class="col col-lg-6">
            <div class="form-group">
                <label for="examplesection1">{{  trans('pages/clients/labels.client_name') }} </label>
                <input readonly type="text" class="form-control" id="" name="" value="{{ old('client_name', $orders->client->client_name) }}">
            </div>
        </div>
        <div class="col col-lg-6">
            <div class="form-group">
                <label for="examplesection1"> {{  trans('pages/orders/labels.rejection_date') }} </label>
                <input type="date" class="form-control" id="rejection_date" name="rejection_date" value="{{ old('rejection_date', '') }}">
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col col-lg-6">
            <div class="form-group">
                <label for="examplesection1"> {{  trans('pages/orders/labels.order_price_total') }} </label>
                <input readonly type="text" class="form-control" id="order_price_total" name="order_price_total" value="{{ old('order_price_total', $orders->payment_total) }}">
            </div>
        </div>
        <div class="col col-lg-6">
            <div class="form-group">
                <label for="examplesection1"> {{  trans('pages/orders/labels.rejection_reason') }}   </label>
                <input type="text" class="form-control" id="rejection_reason" name="rejection_reason" value="{{ old('rejection_reason', '') }}">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col col-lg-6">
            <div class="form-group">
                <label for="examplesection1"> {{  trans('pages/orders/labels.iban_number') }}   </label>
                <input  type="text" class="form-control" id="iban_number" name="iban_number" value="{{ old('iban_number', '') }}">
            </div>
        </div>
        <div class="col col-lg-6">
            <div class="form-group">
                <label for="examplesection1"> {{  trans('pages/orders/labels.bank_name') }}   </label>
                <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ old('bank_name') }}">
            </div>
        </div>

        <div class="col-lg-12">
            <p class="mg-b-10">{{ trans('pages/orders/labels.rejection_file') }}</p>
            <div class="custom-file">
                <input class="custom-file-input" id="customFile" type="file" name="rejection_file">
                <label class="custom-file-label" for="customFile">{{ trans('pages/orders/labels.rejection_file') }}</label>
            </div>
        </div>
        


    </div>

    <div class="modal-footer">
        <button class="btn ripple btn-primary" type="submit">{{  trans('pages/orders/default.save') }}</button>
    </div>
    
    </form>
</div>