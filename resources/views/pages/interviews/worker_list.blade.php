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


                            <div aria-multiselectable="true" class="accordion accordion-dark" id="accordion2" role="tablist">
                                <div class="card mb-0">
                                    <div class="card-header" id="headingOne2" role="tab">
                                        <a aria-controls="collapseOne2" aria-expanded="true" data-toggle="collapse" href="#collapseOne2" class=""> بـيـانـات الـطـلـب </a>
                                    </div>
                                    <div aria-labelledby="headingOne2" class="collapse show" data-parent="#accordion2" id="collapseOne2" role="tabpanel" style="">
                                        <div class="card-body">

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
                                <div class="card mb-0">
                                    <div class="card-header" id="headingTwo2" role="tab">
                                        <a aria-controls="collapseTwo2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseTwo2"> إخـتـر الـعـامـل </a>
                                    </div>
                                    <div aria-labelledby="headingTwo2" class="collapse" data-parent="#accordion2" id="collapseTwo2" role="tabpanel" style="">
                                        <div class="card-body">

                                            <form action="{{ route('worker_list', $interviews ->id) }}" method="get">
                                                @csrf
                                                @method('get')
                                               <div class="row">
                                                   <div class="form-group">
                                                       <button style="height: 35px;" type="submit" class="btn btn-primary btn-block biw btn_add" id="add-order-form-btn btn_add"><i class="fa fa-plus"></i>  اضـف الـمـحـدد  </button>
                                                   </div>
                                               </div>

                                               <div class="row">
                                                   <div class="table-responsive">
                                                       <table class="table text-md-nowrap" id="example1">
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
                                                           <tbody id="os_id">

                                                               @foreach ($workers as $worker)
                                                               <tr>
                                                                   <td><input onclick="addChecked(this);" name="box[]" id="box" data-name="{{ $worker ->worker_name }}" data-employeement="{{ $worker ->worker_status }}" data-interviewid="{{ $interviews ->id }}" data-workerid="{{ $worker ->id }}" data-residencestatus="{{ $worker ->residence_status ->residence_status_name }}" data-askingsallary="{{ $worker ->worker_detail ->asking_sallary }}" data-currentsalary="{{ $worker ->worker_detail ->current_salary }}" data-potition="{{ $worker ->worker_detail ->potition->postion_name }}" data-nationality="{{ $worker ->worker_detail ->nationality->nationality_name }}" {{ in_array($worker ->id, $list_ids) ? 'checked' : '' }} type="checkbox" class="box"  value="{{$worker ->id}}"></td>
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
                                <div class="card mb-0">
                                    <div class="card-header" id="headingThree2" role="tab">
                                        <a aria-controls="collapseThree2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree2"> حفظ الـبـيـانـات </a>
                                    </div>
                                    <div aria-labelledby="headingThree2" class="collapse" data-parent="#accordion2" id="collapseThree2" role="tabpanel" style="">
                                        <div class="card-body">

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



                                                <div class="pends" id="pends">

                                                    @if ($interviews->worker_lists->count() > 0)

                                                        @foreach ($interviews->worker_lists as $list)

                                                        <div class="row">
                                                            <div class="col col-lg-3" style="display: none">
                                                               <div class="form-group">
                                                                   <input type="text" class="form-control" id="worker_id" name="{{ $list ->emplpyement_status == 1 ? '' :  'worker_id[]'}}" value=" {{ $list ->worker_id }} " >
                                                               </div>
                                                               </div>
                                                               <div class="col col-lg-3" style="display: none">
                                                                   <div class="form-group">
                                                                       <input type="text" class="form-control" id="interview_id" name="{{ $list ->emplpyement_status == 1 ? '' :  'interview_id[]'}}" value=" {{ $list ->interview_id }} " >
                                                                   </div>
                                                               </div>
                                                               <div class="col col-lg-3">
                                                                   <div class="form-group">
                                                                       <input type="text" class="form-control" id="worker_name" name="" value=" {{ $list ->worker->worker_name }} " >
                                                                   </div>
                                                               </div>
                                                               <div class="col col-lg-2">
                                                                   <div class="form-group">
                                                                       <input type="text" class="form-control" id="nationality" name="" value=" {{ $list ->worker->worker_detail->nationality->nationality_name }} ">
                                                                   </div>
                                                               </div>
                                                               <div class="col col-lg-2">
                                                                   <div class="form-group">
                                                                       <input type="text" class="form-control" id="potition" name="" value=" {{ $list ->worker->worker_detail->potition->postion_name }} ">
                                                                   </div>
                                                               </div>

                                                               <div class="col col-lg-2">
                                                                   <div class="form-group">
                                                                       <input type="text" class="form-control" id="current_salary" name="" value=" {{ $list ->worker->worker_detail->current_salary }} ">
                                                                   </div>
                                                               </div>
                                                               <div class="col col-lg-2">
                                                                   <div class="form-group">
                                                                       <input type="text" class="form-control" id="asking_sallary" name="" value=" {{ $list ->worker->worker_detail->asking_sallary }} ">
                                                                   </div>
                                                               </div>

                                                               <div class="col col-lg-1" id="dele_btn">
                                                                   <div class="form-group">
                                                                       <input required name="dele[]" id="dele" type="hidden" value=" {{ $list ->worker_id }} ">
                                                                           <a onclick="removeOrder(this);" href="javascript:void(0);">
                                                                               <i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>
                                                                           </a>
                                                                   </div>
                                                               </div>
                                                               </div>

                                                        @endforeach

                                                    @endif

                                                </div>

                                                <div class="row">
                                                    <div class="modal-footer">
                                                        <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                                    </div>
                                                </div>



                                            </form>
                                        </div>
                                    </div><!-- collapse -->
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

function addChecked(t) {
    if ($(t).is(':checked')) {
        $(t).attr('checked', 'checked');
    } else {
        $(t).attr('checked', false);
    }
}

$('button.biw').click(function(evt) {
    evt.preventDefault();

    $(".box:checked").each(function() {
        var workerid = $(this).data('workerid');

        // التحقق مما إذا كان العامل موجودًا بالفعل
        if ($("#pends input[value='" + workerid + "']").length > 0) {
            return; // إذا كان موجودًا، لا تضفه مرة أخرى
        }

        var name = $(this).data('name'),
            interviewid = $(this).data('interviewid'),
            askingsallary = $(this).data('askingsallary'),
            currentsalary = $(this).data('currentsalary'),
            potition = $(this).data('potition'),
            nationality = $(this).data('nationality'),
            employeement = $(this).data('employeement');


        $('#pends').append('<div class="row"> ' +
            '<div class="col col-lg-3" style="display: none">  ' +
            '<div class="form-group">' +
            '<input type="text" id"worker_id" class="form-control" ' + (employeement != 3 ? "name='worker_id[]'" : "name=''") + ' value="' + workerid + '" >' +
            '</div>' +
            '</div>' +
            '<div class="col col-lg-3" style="display: none">' +
            '<div class="form-group">' +
            '<input type="text" id"interview_id" class="form-control" name="interview_id[]" value="' + interviewid + '" >' +
            '</div>' +
            '</div>' +
            '<div class="col col-lg-3">' +
            '<div class="form-group">' +
            '<input type="text" id"worker_name" class="form-control" value="' + name + '" readonly>' +
            '</div>' +
            '</div>' +
            '<div class="col col-lg-2">' +
            '<div class="form-group">' +
            '<input type="text" id"nationality" class="form-control" value="' + nationality + '" readonly>' +
            '</div>' +
            '</div>' +
            '<div class="col col-lg-2">' +
            '<div class="form-group">' +
            '<input type="text" id"potition" class="form-control" value="' + potition + '" readonly>' +
            '</div>' +
            '</div>' +
            '<div class="col col-lg-2">' +
            '<div class="form-group">' +
            '<input type="text" id"currentsalary" class="form-control" value="' + currentsalary + '" readonly>' +
            '</div>' +
            '</div>' +
            '<div class="col col-lg-2">' +
            '<div class="form-group">' +
            '<input type="text" id"askingsallary" class="form-control" value="' + askingsallary + '" readonly>' +
            '</div>' +
            '</div>' +
            '<div class="col col-lg-1" id="dele_btn">' +
            '<div class="form-group">' +
            '<input required id="worker_id" name="dele[]" type="hidden" value="' + workerid + '">' +
            '<a onclick="removeOrder(this);" href="javascript:void(0);">' +
            '<i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>' +
            '</a>' +
            '</div>' +
            '</div>' +
            '</div>');
    });
});

// function removeOrder(t) {
//     var curent_id = $(t).parent().find('input[name*=dele]').val();

//     $(".box:checked").each(function() {
//         if ($(this).val() == curent_id) {
//             $(this).prop("checked", false);
//         }
//     });
//     $(t).closest('.row').remove();
// }


            
            
            
            
            
function removeOrder(t) {
    var deletedRow = $(t).closest('.row'); // الحصول على الصف المحذوف
    var workerId = deletedRow.find('#worker_id').val();
    
    var workerName = deletedRow.find('#worker_name').val() || 'غير معروف';
    var nationality = deletedRow.find('#nationality').val() || 'غير معروف';
    var position = deletedRow.find('#potition').val() || 'غير معروف';
    var currentSalary = deletedRow.find('#current_salary').val() || 'غير محدد';
    var askingSalary = deletedRow.find('#asking_sallary').val() || 'غير محدد';

    // إلغاء تحديد العامل من القائمة المؤقتة
    $(".box:checked").each(function() {
        if ($(this).val() == workerId) {
            $(this).prop("checked", false); // إزالة التحديد
        }
    });

    // الحصول على كائن DataTable
    var table = $('#example1').DataTable();

    // التحقق مما إذا كان العامل موجودًا بالفعل في الجدول
    if ($(`#example1 tbody input[value="${workerId}"]`).length === 0) {
        // إضافة العامل إلى الجدول
        table.row.add([
            `<input onclick="addChecked(this);" name="box[]" id="box" 
                data-name="${workerName}" 
                data-workerid="${workerId}" 
                data-nationality="${nationality}" 
                data-potition="${position}" 
                data-currentsalary="${currentSalary}" 
                data-askingsallary="${askingSalary}" 
                type="checkbox" class="box" value="${workerId}">`,
            workerName,
            nationality,
            position,
            currentSalary,
            askingSalary,
            '<span class="badge badge-success">تم الاسترجاع</span>'
        ]).draw(false); // تحديث الجدول بدون إعادة تحميل الصفحة

        console.log(`تمت إعادة العامل: ${workerName} إلى الجدول`);
    } else {
        console.log(`❌ العامل ${workerName} موجود بالفعل في الجدول`);
    }

    // حذف الصف من القائمة المؤقتة
    deletedRow.remove();
}



</script>
@endsection
