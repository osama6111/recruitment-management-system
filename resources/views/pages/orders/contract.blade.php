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

                            <form action="{{ Route('contract_add', $order_id) }}" method="post" enctype="multipart/form-data">

                                @method('put')
                                @csrf
                    

                            <div aria-multiselectable="true" class="accordion accordion-dark" id="accordion2" role="tablist">
                                @foreach ($workers as $List)

                                <div class="card mb-0">
                                    <div class="card-header" id="headingOne2{{$List ->id}}" role="tab" >
                                        <a style="float: right" aria-controls="collapseOne2{{$List ->id}}" aria-expanded="false" data-toggle="collapse" href="#collapseOne2{{$List ->id}}" class="collapsed"> {{ $List ->worker->worker_name }}  </a>
                                        <a style="float: left" aria-controls="collapseOne2{{$List ->id}}" aria-expanded="false" data-toggle="collapse" href="#collapseOne2{{$List ->id}}" class="collapsed">  {{ $List ->worker->worker_status == 3 ? 'تـم الـتـعـاقد' : ' فـي انـتـظـار الـتـعـاقـد ' }}  </a>

                                    </div>
                              
                                   
                                    <div aria-labelledby="headingOne2{{$List ->id}}" class="collapse show" data-parent="#accordion2" id="collapseOne2{{$List ->id}}" role="tabpanel" style="">
                                        <div class="card-body">

                                            <div class="card-body">
                                                <div class="mb-4 main-content-label"></div>
                                                    <div class="mb-4 main-content-label"> -</div>
                                                    <div class="form-group" style="display: none">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <label class="form-label">رقـم الـطـلـب</label>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <input readonly type="text" name="order_id" class="form-control" placeholder=" رقـم الـطـلـب " value=" {{ $order_id }} " fdprocessedid="xi3y18">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <label class="form-label">الـعـمـيـل</label>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <input readonly type="text" class="form-control" placeholder=" الـعـمـيـل " value=" {{ $List ->order->client->client_name }} " fdprocessedid="xi3y18">
                                                            </div>
                                                        </div>
                                                    </div>
                                                     

                                                    <div class="form-group" style="display: none">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <label class="form-label"> الـعـامل  </label>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <input {{ $List ->worker->worker_status == 3 ? 'readonly' : '' }} type="text" name="{{ $List ->worker->worker_status == 3 ? '' : 'worker_id[]' }}" class="form-control" value="{{ $List ->worker->id }}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <label class="form-label"> قـيـمـة الـعـقد </label>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <input {{ $List ->worker->worker_status == 3 ? 'readonly' : '' }}  type="number" name="{{ $List ->worker->worker_status == 3 ? '' : 'contract_price[]' }}"   class="form-control" placeholder=" قـيـمـة الـعـقد " value="{{ $List ->contract_price != null ? $List ->contract_price : '0.00' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <label class="form-label">  يـنـتـهي الـعـقـد فـي   </label>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <input {{ $List ->worker->worker_status == 3 ? 'readonly' : '' }} type="date" name="{{ $List ->worker->worker_status == 3 ? '' : 'contract_expire[]' }}"  class="form-control" placeholder=" يـنـتـهي الـعـقـد فـي " value="{{ $List ->contract_expire != null ? $List ->contract_expire : '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                  
                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                @endforeach

                                <div class="card-footer">
                                    <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                </div>
                            </div>

                            </form>


{{-- 
                            <div aria-multiselectable="true" class="accordion accordion-dark" id="accordion2" role="tablist">

                                @foreach ($Lists as $List)

                                <div class="card mb-0">
                                    <div class="card-header" id="headingOne2" role="tab">
                                        <a aria-controls="collapseOne2" aria-expanded="true" data-toggle="collapse" href="#{{ $List ->id }}" class=""> بـيـانـات الـطـلـب </a>
                                    </div>
                                    <div aria-labelledby="headingOne2" class="collapse show" data-parent="#accordion2" id="{{ $List ->id }}" role="tabpanel" style="">
                                        <div class="card-body">

                         jsj

                                        </div>
                                    </div>
                                </div>
                                
                                @endforeach


                            </div> --}}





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
<script>

// <script>

// $('#options').on('click','li', function(e) {
// $('#dropdown').click();

// var element = $(this).html();
// var i = $('i', element).attr('class');

// var val = "<i class='"+i+"'></i> &nbsp;";
// $('#options-display').html(val + $(this).data('value') );
// });
// 

// var select = document.querySelector('select');


// select.addEventListener('change', function() {
//   var url = this.value;
//   window.open(url, '_blank');
// });


</script>
@endsection