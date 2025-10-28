<div class="tab-pane {{ !$isPaidInFull ? 'active' : '' }}" id="tab5">

    <form action="{{ route('ordercomment', $orders->id) }}" method="POST">
        @csrf

        <div class="row">
            <div class="col col-lg-12">
                <div class="form-group">
                    <label for="examplesection1">{{  trans('pages/orders/labels.comment') }}</label>
                    <input type="text" class="form-control" id="comment" name="comment" value="{{ old('comment', '') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn ripple btn-primary" type="submit">{{  trans('pages/orders/default.save') }}</button>
            </div>
        </div>
    </form>
</div>