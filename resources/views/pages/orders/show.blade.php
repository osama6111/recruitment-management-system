@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/orders/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orders/default.breadcrumb_curent') }}</span>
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
	


                            <div class="text-wrap">
                                <div class="example">
                                    <div class="panel panel-primary tabs-style-2">
                                        <div class=" tab-menu-heading">
                                            <div class="tabs-menu1">
                                                <!-- Tabs -->
                                                <ul class="nav panel-tabs main-nav-line">
                                                    @if ($isPaidInFull)
                                                    <li><a href="#tab4" class="nav-link active" data-toggle="tab"> اكـتـمـال </a></li>
                                                    @endif

            

                                                    <li><a href="#tab5" class="nav-link {{ $isPaidInFull == false ? 'active' : '' }}" data-toggle="tab"> تـعـلـيـق </a></li>
                                                    <li><a href="#tab6" class="nav-link" data-toggle="tab"> رفـض </a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="panel-body tabs-menu-body main-content-body-right border">
                                            <div class="tab-content">
                                                {{-- Start tab4 --}}

                                                @if ($isPaidInFull)
                                                <div class="tab-pane active" id="tab4">
                                                    <form action="{{ route('ordercompletion', $orders->id) }}" method="POST">
                                                        @csrf

                                                        <div class="row">
                                                            <div class="col col-lg-6">
                                                                <div class="form-group">
                                                                    <label for="examplesection1"> اسـم الـعـمـيـل  </label>
                                                                    <input readonly type="text" class="form-control" id="comment" name="comment" value="{{ old('client_name', $orders->client->client_name) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col col-lg-6">
                                                                <div class="form-group">
                                                                    <label for="examplesection1"> تـاريـخ الإقفـال  </label>
                                                                    <input type="date" class="form-control" id="completion_date" name="completion_date" value="{{ old('completion_date') }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col col-lg-6">
                                                                <div class="form-group">
                                                                    <label for="examplesection1"> المـبلغ الـمـطلوب  </label>
                                                                    <input readonly type="text" class="form-control" id="order_price_total" name="order_price_total" value="{{ \App\Models\OrderDetail::where('order_id', '=', $orders ->id)->sum('order_price_total')}}">
                                                                </div>
                                                            </div>
                                                            <div class="col col-lg-6">
                                                                <div class="form-group">
                                                                    <label for="examplesection1"> المدفوع  </label>
                                                                    <input type="text" class="form-control" id="total_paid" name="total_paid" value="{{ old('total_paid', $orders->payment_total) }}">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                                        </div>
                                                    </form>
                                                </div>
                                                @endif


                                                {{-- End tab4 --}}

                                                {{-- Start tab5 --}}
                                                <div class="tab-pane {{$isPaidInFull == False ? 'active' : ''}}" id="tab5">

                                                    <form action="{{ route('ordercomment', $orders->id) }}" method="POST">
                                                        @csrf

                                                        <div class="row">
                                                            <div class="col col-lg-12">
                                                                <div class="form-group">
                                                                    <label for="examplesection1"> سـبـب الـتـعـلـيـق </label>
                                                                    <input type="text" class="form-control" id="comment" name="comment">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                {{-- End tab5 --}}

                                                {{-- Start tab6 --}}
                                                <div class="tab-pane" id="tab6">
                                                    <form action="{{ route('orderrejection', $orders->id) }}" method="POST">
                                                    @csrf

                                                    <div class="row">
                                                        <div class="col col-lg-6">
                                                            <div class="form-group">
                                                                <label for="examplesection1"> اسـم الـعـمـيـل  </label>
                                                                <input readonly type="text" class="form-control" id="comment" name="comment" value="{{ old('client_name', $orders->client->client_name) }}">
                                                            </div>
                                                        </div>
                                                        <div class="col col-lg-6">
                                                            <div class="form-group">
                                                                <label for="examplesection1"> تـاريـخ الإقفـال  </label>
                                                                <input type="date" class="form-control" id="rejection_date" name="rejection_date" value="{{ old('rejection_date') }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col col-lg-6">
                                                            <div class="form-group">
                                                                <label for="examplesection1"> المـبلغ الـمـطلوب  </label>
                                                                <input readonly type="text" class="form-control" id="order_price_total" name="order_price_total" value="{{ old('total_paid', $orders->payment_total) }}">
                                                            </div>
                                                        </div>
                                                        <div class="col col-lg-6">
                                                            <div class="form-group">
                                                                <label for="examplesection1"> الـسبب   </label>
                                                                <input type="text" class="form-control" id="rejection_reason" name="rejection_reason" value="{{ old('rejection_reason') }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col col-lg-6">
                                                            <div class="form-group">
                                                                <label for="examplesection1"> ايبان   </label>
                                                                <input  type="text" class="form-control" id="iban_number" name="iban_number" value="{{ old('iban_number') }}">
                                                            </div>
                                                        </div>
                                                        <div class="col col-lg-6">
                                                            <div class="form-group">
                                                                <label for="examplesection1"> اسم البنك  </label>
                                                                <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ old('bank_name') }}">
                                                            </div>
                                                        </div>
                                                        


                                                    </div>

                                                    <div class="modal-footer">
                                                        <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                                    </div>
                                                    
                                                    </form>
                                                </div>
                                                {{-- Start tab6 --}}

                                            </div>
                                        </div>
                                    </div>
                                </div>
  

                            </div>




                            {{--  --}}
							</div>
						</div>
					</div>









					

				</div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
@endsection