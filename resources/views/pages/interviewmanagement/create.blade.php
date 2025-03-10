@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/interviews/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orderpayment/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')


            <form action="{{ Route('interviews.store') }}" method="post" enctype="multipart/form-data">

                @method('post')
                @csrf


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






                            {{--  --}}


                            <div class="row">

                                <div class="col col-lg-4">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/interviews/labels.order_id') }}</p>
                                        <select name="order_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                            <option value="" selected disabled>-- حدد  --</option>
                                            @foreach ($orders as $order)
                                                <option value="{{ $order ->id }}">{{ $order ->id }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col col-lg-4">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/interviews/labels.interview_type') }}</p>
                                        <select name="interview_type" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                            <option value="" selected disabled>-- حدد  --</option>
                                            <option value="1">{{  trans('pages/interviews/labels.interview_type_1') }}</option>
                                            <option value="2">{{  trans('pages/interviews/labels.interview_type_2') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col col-lg-4">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/interviews/labels.location_id') }}</p>
                                        <select name="location_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                        <option value="" selected disabled>-- حدد  --</option>
                                            @foreach ($locations as $location)
                                                <option value="{{ $location ->id }}">{{  $location ->location_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/interviews/labels.date_day') }} </label>
                                        <input type="date" class="form-control" id="date_day" name="date_day" >
                                    </div>
                                </div>

                                <div class="col col-lg-6">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/interviews/labels.time_day') }} </label>
                                        <input type="time" class="form-control" id="time_day" name="time_day" >
                                    </div>
                                </div>

                            </div>




							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">حفظ</button>
                            </div>
						</div>
					</div>









					

				</div>
            </form>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')

<script>


</script>
@endsection
