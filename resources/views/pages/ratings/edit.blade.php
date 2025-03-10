@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/ratings/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orderpayment/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')



            <form action="{{ Route('ratings.update', $ratings ->id) }}" method="post">

                @method('put')
                @csrf


				<div class="row">
					<div class="col-xl-12">
						<div class="card mg-b-20">

                            @if ($workers ->count() > 0)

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


                                @foreach ($workers as $worker)

                                <div class="row">
                                    <div class="col col-lg-3" style="display: none;">
                                        <div class="form-group">
                                            <label for="examplesection1"> رقم الـعامـل  </label>
                                            <input readonly type="text" class="form-control" id="worker_id" name="worker_id[]" value="{{ $worker ->worker_id }}" >
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="form-group">
                                            <label for="examplesection1">اسـم الـعامـل </label>
                                            <input readonly type="text" class="form-control" id="" name="" value="{{ $worker ->worker->worker_name }}" >
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="form-group">
                                            <label for="examplesection1">الجنسية  </label>
                                            <input readonly type="text" class="form-control" id="" name="" value="{{ $worker->worker->worker_detail->nationality->nationality_name }}">
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="form-group">
                                            <label for="examplesection1"> الراتب  </label>
                                            <input readonly type="text" class="form-control" id="" name="" value="{{ $worker->worker->worker_detail->asking_sallary }}">
                                        </div>
                                    </div>
                                    <div class="col col-lg-3">
                                        <div class="mb-4">
                                            <p class="mg-b-10"> حالة التقييم </p>
                                            <select name="rating_status[]" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                <option value="1" selected> في الانتظار </option>
                                                <option value="2"> قبول  </option>
                                                <option value="3"> رفض  </option>
    
                                            </select>
                                        </div>
                                    </div>
                          
                                    </div>
                                
                                @endforeach




							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">حفظ</button>
                            </div>


                            @else
                            <div class="card-body">
                                <div class="alert alert-danger">
                                    <ul>
                                        <li> لا يوجد عمال لعرضهم </li>
                                    </ul>
                                </div>
                            
                            @endif
					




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


@endsection
