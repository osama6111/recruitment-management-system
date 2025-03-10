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


                            <div class="card mb-0">
                                <div class="card-header" id="headingOne2" role="tab">
                                    <a aria-controls="collapseOne2" aria-expanded="true" data-toggle="collapse" href="#collapseOne2" class=""> في انتظار التـقـيـيـم  </a>
                                </div>
                                <div aria-labelledby="headingOne2" class="collapse show" data-parent="#accordion2" id="collapseOne2" role="tabpanel" style="">
                                    <div class="card-body">

                                        <form action="{{ Route('add_worker_evaluation_list', $interviews ->id) }}" method="post" enctype="multipart/form-data">

                                            @method('put')
                                            @csrf

                                        <div class="table-responsive mg-t-40">
                                            <table class="table table-invoice border text-md-nowrap mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="wd-20p"> حـالـة القـبـول </th>
                                                        <th class="wd-30p"> اسـم الـعـامـل </th>
                                                        <th class="wd-20p"> حـالـة الـعـامـل </th>
                                                        <th class="wd-40p"> ملاحظة </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($worker_lists as $worker_list)
                                                    <tr>
                                                        @php
                                                            $status = '';
                                                            if($worker_list->worker->worker_status == 1)
                                                            {
                                                                $status = ' متاح ';
                                                            }elseif($worker_list->worker->worker_status == 2)
                                                            {
                                                                $status = ' في مقـابـلة اخرى ';

                                                            }else{
                                                                $status = ' تم التوظيف ';

                                                            }
                                                        @endphp
                                                        
                                                        <td class="tx-15">
                                                            @if ($worker_list->emplpyement_status == 1)
                                                                <span class="badge badge-success">تم التعاقد</span>
                                                                
                                                            @else
                                                            <label class="ckbox">
                                                                <input name="{{ $worker_list->emplpyement_status == 1 ? '' : 'worker_id[]' }}"  
                                                                {{ $worker_list->accepts_status == 1 ? 'checked' : '' }} 
                                                                value="{{ $worker_list->worker->id }}" 
                                                                type="checkbox">
                                                                <span></span>
                                                            </label>
                                                            @endif
                                                        </td>

                                                        <td class="tx-15"> {{ $worker_list ->worker->worker_name }} </td>
                                                        <td class="tx-15"> {{ $status }} </td>
                                                        @if ($worker_list->emplpyement_status != 1)
                                                            <td class="tx-15"><textarea class="form-control" placeholder="مـلاحـظـة"  name="{{ $worker_list ->emplpyement_status == 1 ? '' :  'notes[]'}}"  rows="1"> {{ $worker_list ->notes != null ? $worker_list ->notes : '...'}} </textarea></td>
                                                        @else
                                                        <td class="tx-15"></td>

                                                        @endif

                                                        </tr> 
                                                    @endforeach                                       
                                                </tbody>
                                            </table>
                                            {!! $worker_lists -> withQueryString()->links('vendor.pagination.custom') !!}

                                            <div class="row">
                                                <div class="modal-footer">
                                                    <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                                </div>
                                            </div>
                                        </div>

                                        </form>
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