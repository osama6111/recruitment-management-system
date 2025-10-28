<div class="card mb-0">
    <div class="card-header" id="headingOne2" role="tab">
        <a data-toggle="collapse" href="#collapseOne2" aria-expanded="true">
            بـيـانـات المقابلة
        </a>
    </div>
    <div id="collapseOne2" class="collapse show" data-parent="#accordion2" role="tabpanel">
        <div class="card-body">
            <div class="row">
                <div class="col col-lg-4">
                    <div class="mb-4">
                        <p class="mg-b-10">{{ trans('pages/interviews/labels.order_id') }}</p>
                        <select id="order_id" name="order_id" class="form-control SlectBox">
                            <option value="" selected disabled>-- حدد --</option>
                            @foreach ($orders as $order)
                                <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                    {{ $order->serial_number }}
                                </option>
                            @endforeach
                        </select>
                        
                    </div>
                </div>

                <div class="col col-lg-4">
                    <div class="mb-4">
                        <p class="mg-b-10">{{ trans('pages/interviews/labels.interview_type') }}</p>
                        <select name="interview_type" class="form-control SlectBox">
                            <option value="" selected disabled>-- حدد --</option>
                            <option value="2" {{ old('interview_type') == 1 ? 'selected' : '' }}>
                                {{ trans('pages/interviews/labels.interview_type_1') }}
                            </option>                                                       
                             <option value="2" {{ old('interview_type') == 2 ? 'selected' : '' }}>
                                {{ trans('pages/interviews/labels.interview_type_2') }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col col-lg-4">
                    <div class="form-group">
                        <label for="examplesection1">{{ trans('pages/interviews/labels.location_id') }}</label>
                        <input type="text" class="form-control" id="location" name="location" value="{{ old('location') }}">
                    </div>
                </div>
                
            </div>

            <div class="row">
                <div class="col col-lg-6">
                    <div class="form-group">
                        <label for="examplesection1">{{ trans('pages/interviews/labels.date_day') }}</label>
                        <input type="date" class="form-control" id="date_day" name="date_day" value="{{ old('date_day') }}">
                    </div>
                </div>
            
                <div class="col col-lg-6">
                    <div class="form-group">
                        <label for="examplesection1">{{ trans('pages/interviews/labels.time_day') }}</label>
                        <input type="time" class="form-control" id="time_day" name="time_day" value="{{ old('time_day') }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--  -->
