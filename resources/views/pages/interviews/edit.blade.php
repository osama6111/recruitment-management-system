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


            <form action="{{ Route('interviews.update', $interviews ->id) }}" method="post" enctype="multipart/form-data">

                @method('put')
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



                            <div aria-multiselectable="true" class="accordion accordion-dark" id="accordion2" role="tablist">

                                <div class="card mb-0">
                                    <div class="card-header" id="headingOne2" role="tab">
                                        <a aria-controls="collapseOne2" aria-expanded="true" data-toggle="collapse" href="#collapseOne2" class=""> بـيـانـات المقابلة </a>
                                    </div>
                                    <div aria-labelledby="headingOne2" class="collapse show" data-parent="#accordion2" id="collapseOne2" role="tabpanel" style="">
                                        <div class="card-body">

                                            <div class="row">

                                                <div class="col col-lg-4">
                                                    <div class="mb-4">
                                                        <p class="mg-b-10"> {{  trans('pages/interviews/labels.order_id') }}</p>
                                                        <select name="order_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                            <option value="" selected disabled>-- حدد  --</option>
                                                            @foreach ($orders as $order)
                                                                <option value="{{ $order ->id }}" @selected($interviews ->order_id = $order ->id)>{{ $order ->serial_number }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                
                                                <div class="col col-lg-4">
                                                    <div class="mb-4">
                                                        <p class="mg-b-10"> {{  trans('pages/interviews/labels.interview_type') }}</p>
                                                        <select name="interview_type" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                            <option value="" selected disabled>-- حدد  --</option>
                                                            <option value="1" @selected($interviews ->interview_type = 1)>{{  trans('pages/interviews/labels.interview_type_1') }}</option>
                                                            <option value="2" @selected($interviews ->interview_type = 2)>{{  trans('pages/interviews/labels.interview_type_2') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                
                                                <div class="col col-lg-4">
                                                    <div class="mb-4">
                                                        <p class="mg-b-10"> {{  trans('pages/interviews/labels.location_id') }}</p>
                                                        <select name="location_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                        <option value="" selected disabled>-- حدد  --</option>
                                                            @foreach ($locations as $location)
                                                                <option value="{{ $location ->id }}" @selected($interviews ->location_id = $location ->id)>{{  $location ->location_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                
                
                                            <div class="row">
                                                <div class="col col-lg-6">
                                                    <div class="form-group">
                                                        <label for="examplesection1">{{  trans('pages/interviews/labels.date_day') }} </label>
                                                        <input type="date" class="form-control" id="date_day" name="date_day" value="{{ old('date_day', $interviews ->date_day) }}">
                                                    </div>
                                                </div>
                
                                                <div class="col col-lg-6">
                                                    <div class="form-group">
                                                        <label for="examplesection1">{{  trans('pages/interviews/labels.time_day') }} </label>
                                                        <input type="time" class="form-control" id="time_day" name="time_day" value="{{ old('time_day', $interviews ->time_day) }}">
                                                    </div>
                                                </div>
                
                                            </div>

         
                                        </div>
                                    </div>
                                </div>
                                <div class="card mb-0">
                                    <div class="card-header" id="headingThree2" role="tab">
                                        <a aria-controls="collapseThree2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree2">  إخـتـر الـعـامـل </a>
                                    </div>
                                    <div aria-labelledby="headingThree2" class="collapse" data-parent="#accordion2" id="collapseThree2" role="tabpanel" style="">
                                        <div class="card-body">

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
                                                                <td><input onclick="addChecked(this);" name="box[]" id="box" data-name="{{ $worker ->worker_name }}" data-employeement="{{ $worker ->worker_status }}" data-workerid="{{ $worker ->id }}" data-residencestatus="{{ $worker ->residence_status ->residence_status_name }}" data-askingsallary="{{ $worker ->worker_detail ->asking_sallary }}" data-currentsalary="{{ $worker ->worker_detail ->current_salary }}" data-potition="{{ $worker ->worker_detail ->potition->postion_name }}" data-nationality="{{ $worker ->worker_detail ->nationality->nationality_name }}" {{ in_array($worker ->id, $list_ids) ? 'checked' : '' }} type="checkbox" class="box"  value="{{$worker ->id}}"></td>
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
                                        </div>
                                    </div>
                                </div>

                                <div class="card mb-0">
                                    <div class="card-header" id="headingfour2" role="tab">
                                        <a aria-controls="collapsefour2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapsefour2"> حفظ الـبـيـانـات </a>
                                    </div>
                                    <div aria-labelledby="headingfour2" class="collapse" data-parent="#accordion2" id="collapsefour2" role="tabpanel" style="">
                                        <div class="card-body">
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
                                                           <input type="text" class="form-control" id="worker_id" name="worker_id[]" value="{{ $list ->worker_id }}" >
                                                       </div>
                                                       </div>
                                                       <div class="col col-lg-3" style="display: none">
                                                           <div class="form-group">
                                                               <input type="text" class="form-control" id="interview_id" name="interview_id[]" value="{{ $list ->interview_id }}" >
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
                                                               <input required name="dele[]" id="dele" type="hidden" value="{{ $list ->worker_id }}">
                                                                   <a onclick="removeOrder(this);" href="javascript:void(0);">
                                                                       <i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>
                                                                   </a>
                                                           </div>
                                                       </div>
                                                       </div>

                                                @endforeach

                                            @endif
                                            
                                            </div>                                
                                        </div>
                                    </div>
                                </div>
                            </div>





                            {{--  --}}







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

    $(document).ready(function () {
        // تنفيذ الكود عند تغيير قيمة order_id
        $(document).on("change", "#order_id", function () {
            let orderId = $(this).val(); // الحصول على orderId الجديد
    
            if (!orderId) {
                console.warn("لم يتم تحديد Order ID، لن يتم تنفيذ الطلب.");
                return;
            }
    
            console.log("تم تغيير orderId إلى:", orderId);
    
            $.ajax({
                url: "{{ url('/dashboard/available_worker') }}/" + orderId,
                type: 'GET',
                success: function (response) {
                    console.log("Available workers:", response);
    
                    // التحقق مما إذا كان هناك عمال متاحين
                    if (response.length === 0) {
                        $('#example1 tbody').html('<tr><td colspan="7">لا يوجد عمال متاحين</td></tr>');
                        return;
                    }
    
                    // تفريغ الجدول قبل إدراج البيانات الجديدة
                    $('#example1 tbody').empty();
    
                    $.each(response, function (index, worker) {
                        var row = `
                            <tr>
                                <td>
                                    <input onclick="addChecked(this);" 
                                        name="box[]" 
                                        id="box" 
                                        data-name="${worker.worker_name}" 
                                        data-employeement="${worker.worker_status}" 
                                        data-workerid="${worker.id}" 
                                        data-residencestatus="${worker.residence_status.residence_status_name}" 
                                        data-askingsallary="${worker.worker_detail.asking_salary}" 
                                        data-currentsalary="${worker.worker_detail.current_salary}" 
                                        data-potition="${worker.worker_detail.potition.postion_name}" 
                                        data-nationality="${worker.worker_detail.nationality.nationality_name}" 
                                        type="checkbox" class="box" value="${worker.id}">
                                </td>
                                <td>${worker.worker_name}</td>
                                <td>${worker.worker_detail.nationality.nationality_name}</td>
                                <td>${worker.worker_detail.potition.postion_name}</td>
                                <td>${worker.worker_detail.current_salary}</td>
                                <td>${worker.worker_detail.asking_salary}</td>
                                <td>${worker.residence_status.residence_status_name}</td>
                            </tr>
                        `;
                        $('#example1 tbody').append(row);
                    });
                },
                error: function (xhr) {
                    console.error("Error fetching workers:", xhr.responseText);
                    $('#example1 tbody').html('<tr><td colspan="7">حدث خطأ أثناء جلب البيانات</td></tr>');
                }
            });
        });
    });
    
    
    $(document).ready(function () {
    
        $(document).on("change", "#order_id", function () {
            let table = $("#example1").DataTable(); // الحصول على كائن DataTable
    
            let orderId = $(this).val();
    
            if (!orderId) {
                console.warn("لم يتم تحديد Order ID، لن يتم تنفيذ الطلب.");
                return;
            }
    
            console.log("تم تغيير orderId إلى:", orderId);
    
            $.ajax({
                url: "{{ url('/dashboard/available_worker') }}/" + orderId,
                type: "GET",
                dataType: "json",
                success: function (response) {
                    console.log("Available workers:", response);
    
                    table.clear(); // تفريغ الجدول قبل إعادة تعبئته
    
                    if (response.length === 0) {
                        table.row.add([
                            "لا يوجد عمال متاحين", "", "", "", "", "", ""
                        ]).draw();
                        return;
                    }
    
                    $.each(response, function (index, worker) {
                        table.row.add([
                            `<input onclick="addChecked(this);" 
                                name="box[]" 
                                data-name="${worker.worker_name}" 
                                data-employeement="${worker.worker_status}" 
                                data-workerid="${worker.id}" 
                                data-residencestatus="${worker.residence_status.residence_status_name}" 
                                data-askingsallary="${worker.worker_detail.asking_sallary}" 
                                data-currentsalary="${worker.worker_detail.current_salary}" 
                                data-position="${worker.worker_detail.position.postion_name}" 
                                data-nationality="${worker.worker_detail.nationality.nationality_name}" 
                                type="checkbox" class="box" value="${worker.id}">`,
                            worker.worker_name,
                            worker.worker_detail.nationality.nationality_name,
                            worker.worker_detail.potition.postion_name, // ✅ تصحيح الاسم
                            worker.worker_detail.current_salary,
                            worker.worker_detail.asking_sallary,
                            worker.residence_status.residence_status_name
    
                        ]);
                    });
    
                    table.draw(); // تحديث الجدول بعد إدخال البيانات
                },
                error: function (xhr) {
                    console.error("Error fetching workers:", xhr.responseText);
                    table.clear().row.add(["حدث خطأ أثناء جلب البيانات", "", "", "", "", "", ""]).draw();
                }
            });
        });
    });
    
    
    </script>

<script>
    // $(document).ready(function() {
    //     $('.SlectBox').SumoSelect();
    // });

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
            '<input type="text" id"worker_id" class="form-control" name="worker_id[]" value="' + workerid + '" >' +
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

function removeOrder(t) {
    // الحصول على قيمة worker_id من الـ input المخفي
    var currentId = $(t).closest('.row').find('#worker_id').val(); 

    // إلغاء تحديد الـ checkbox الذي له نفس value الخاص بـ worker_id
    $(".box:checked").each(function() {
        if ($(this).val() == currentId) {
            $(this).prop("checked", false); // إلغاء التحديد
        }
    });

    // حذف الصف (div .row) الذي يحتوي على الـ worker_id
    var rowToDelete = $(t).closest('.row'); 
    rowToDelete.remove(); // حذف الصف من الـ DOM
}

            
            
            
            
  


</script>
@endsection
