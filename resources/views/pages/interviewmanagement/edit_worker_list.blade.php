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

                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="card overflow-hidden">
                                        <div class="card-header pb-0">
                                            <h3 class="card-title"></h3>
                                            <p class="text-muted card-sub-title mb-0"></p>
                                        </div>
                                        <div class="card-body">
                                            <div class="panel-group1" id="accordion11">
                                                <div class="panel panel-default  mb-4">
                                                    <div class="panel-heading1 bg-primary ">
                                                        <h4 class="panel-title1">
                                                            <a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion11" href="#collapseFour1" aria-expanded="false"> بـيـانـات الـطـلـب <i class="fe fe-arrow-left ml-2"></i></a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapseFour1" class="panel-collapse collapse" role="tabpanel" aria-expanded="false" style="">
                                                        <div class="panel-body border">

                                                            <div class="table-responsive mg-t-40">
                                                                <table class="table table-invoice border text-md-nowrap mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="wd-20p">{{  trans('pages/orders/labels.nationality_id') }}</th>
                                                                            <th class="wd-40p">{{  trans('pages/orders/labels.postion_id') }}</th>
                                                                            <th class="tx-center">{{  trans('pages/orders/labels.order_qty') }}</th>
                                                                            <th class="tx-right">{{  trans('pages/orders/labels.salary') }} </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($detils as $detil)
                
                                                                            <tr>
                                                                                <td> {{ $detil ->nationality->nationality_name }} </td>
                                                                                <td class="tx-12"> {{ $detil ->position->postion_name }} </td>
                                                                                <td class="tx-center">{{ $detil ->order_qty }}</td>
                                                                                <td class="tx-right">{{ $detil ->salary }}</td>
                                                                            </tr>
                                                            
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="panel panel-default mb-4">
                                                    <div class="panel-heading1  bg-primary">
                                                        <h4 class="panel-title1">
                                                            <a class="accordion-toggle mb-0 collapsed" data-toggle="collapse" data-parent="#accordion11" href="#collapseFive2" aria-expanded="false"> اخـتر الـعـمـال <i class="fe fe-arrow-left ml-2"></i></a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapseFive2" class="panel-collapse collapse" role="tabpanel" aria-expanded="false" style="">
                                                        <div class="panel-body border">

                                                            <form action="{{ route('edit_worker_list', $interviews ->order_id) }}" method="post">
                                                             @csrf
                                                             @method('post')
                                                            <div class="row">
                                                                <div class="form-group">
                                                                    <button style="height: 35px;" type="submit" class="btn btn-primary btn-block biw" id="add-order-form-btn"><i class="fa fa-plus"></i>  اضـف الـمـحـدد  </button>
                                                                </div>
                                                            </div>
                                
                                                            <div class="row">
                                                                <div class="table-responsive">
                                                                    <table class="table" id="base_table" >
                                                                        <thead>
                                                                            <tr>
                                                                                <th class="wd-10p border-bottom-0"> حدد  </th>
                                                                                <th class="wd-16p border-bottom-0">  الـعـامـل </th>
                                                                                <th class="wd-16p border-bottom-0"> الـجـنـسـيـة</th>
                                                                                <th class="wd-14p border-bottom-0">الـمـهـنـة</th>
                                                                                <th class="wd-14p border-bottom-0"> ر/ حالي  </th>
                                                                                <th class="wd-14p border-bottom-0">  ر / متوقع  </th>
                                                                                <th class="wd-14p border-bottom-0">  الإقـامـة </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>

                                                                            @foreach ($workers as $worker)
                                                                            <tr>
                                                                                <td><input name="box[]" id="box" type="checkbox" class="box" {{ in_array($worker ->id, $ids) || in_array($worker ->id, $woker_id_edit_arrays) ? 'checked' : '' }}  value="{{$worker ->id}}"></td>
                                                                                <td>{{ $worker ->worker_name }}</td>
                                                                                <td>{{ $worker ->worker_detail ->nationality->nationality_name }}</td>
                                                                                <td>{{ $worker ->worker_detail ->potition->postion_name }}</td>
                                                                                <td>{{ $worker ->worker_detail ->current_salary }}</td>
                                                                                <td>{{ $worker ->worker_detail ->asking_sallary }}</td>
                                                                                <td>{{ $worker ->residence_status ->residence_status_name }}</td>

                                                                            </tr>
                                                                            @endforeach
                                                               
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                
                                                            </div>
                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="panel panel-default mb-4">
                                                    <div class="panel-heading1  bg-primary">
                                                        <h4 class="panel-title1">
                                                            <a class="accordion-toggle mb-0 collapsed" data-toggle="collapse" data-parent="#accordion11" href="#collapseFive3" aria-expanded="false"> حفظ <i class="fe fe-arrow-left ml-2"></i></a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapseFive3" class="panel-collapse collapse" role="tabpanel" aria-expanded="false" style="">
                                                        <div class="panel-body border">

                                                            <form action="{{ Route('add_worker_list', $interviews ->id) }}" method="post" enctype="multipart/form-data">

                                                                @method('put')
                                                                @csrf
                                                                    <div class="row" style="margin-bottom: 10px">

                                                                <div class="col col-lg-3">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1"> الـعـامـل </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <p class="mg-b-10"> الـجـنـسـيـة </p>
                                                                </div>
                                                                <div class="col col-lg-2">
                                                                    <p class="mg-b-10"> الـمـهـنـة </p>
                                                                </div>
                                
                                                                <div class="col col-lg-2">
                                                                    <div class="form-group">
                                                                        <label for="examplesection1">   ر/ حالي </label>
                                                                    </div>
                                                                </div>
                                
                                                                
                                                                <div class="col col-lg-2">
                                                                  <div class="form-group">
                                                                      <label for="examplesection1">  ر / متوقع  </label>
                                                                  </div>
                                                              </div>
                                                                
                                                                <div class="col col-lg-1">
                                                                    <label for="examplesection1"> حـذف </label>
                                                                </div>
                                
                                                                    </div>

                                                            
                                                                    @if (!empty($workers_lists) || $workers_lists != false)
                                                                @foreach ($workers_lists as $workers_list)
                                                                <div class="row">

                                                                    <div class="col col-lg-3" style="display: none">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" id="" name="worker_id[]" value="{{ $workers_list ->id }}" >
                                                                        </div>
                                                                    </div>
                                                                    <div class="col col-lg-3" style="display: none">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" id="" name="interview_id" value="{{ $interviews ->id }}" >
                                                                        </div>
                                                                    </div>
                                                                    <div class="col col-lg-3">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" id="" name="" value="{{ $workers_list ->worker_name }}" >
                                                                        </div>
                                                                    </div>
                                    
                                                                    <div class="col col-lg-2">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" id="" name="" value="{{ $workers_list ->worker_detail ->nationality->nationality_name }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col col-lg-2">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" id="" name="" value="{{ $workers_list ->worker_detail ->potition->postion_name }}">
                                                                        </div>
                                                                    </div>
                                    
                                                                    <div class="col col-lg-2">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" id="" name="" value="{{ $workers_list ->worker_detail ->current_salary }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col col-lg-2">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" id="" name="" value="{{ $workers_list ->worker_detail ->asking_sallary }}">
                                                                        </div>
                                                                    </div>
                                    
                                                                    <div class="col col-lg-1" id="dele_btn">
                                                                        <div class="form-group">
                                                                            <input required name="dele[]" id="dele" type="hidden" value="{{ $workers_list ->id }}">
                                                                                <a onclick="removeOrder(this);" href="javascript:void(0);">
                                                                                  <i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>
                                                                                </a>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                @endforeach
                                                                <div class="row">
                                                                    <div class="modal-footer">
                                                                        <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                                                    </div>
                                                                </div>
                                                                    @endif



                                                            </form>
                                                


                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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


function removeOrder(t)
{
    var curent_id = $(t).parent().find('input[name*=dele]').val();
    var selectedIds = [];
            
    $(".box:checked").each(function()
    {
        if($(this).val() == curent_id && $(this).is(':checked'))
        {
            $(this).removeAttr('checked');
        }
        const divToDelete = $(t).parent().parent().parent();
        divToDelete.remove();
    });
}



</script>
@endsection