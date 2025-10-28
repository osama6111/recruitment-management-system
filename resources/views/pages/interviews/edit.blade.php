@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/interviews/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/interviews/default.breadcrumb_curent') }}</span>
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
                                        <a aria-controls="collapseOne2" aria-expanded="true" data-toggle="collapse" href="#collapseOne2" class="">{{ trans('pages/interviews/default.create_details') }}</a>
                                    </div>
                                    <div aria-labelledby="headingOne2" class="collapse show" data-parent="#accordion2" id="collapseOne2" role="tabpanel" style="">
                                        <div class="card-body">

                                            <div class="row">

                                                <div class="col col-lg-4">
                                                    <div class="mb-4">
                                                        <p class="mg-b-10"> {{  trans('pages/interviews/labels.order_id') }}</p>
                                                        <select name="order_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                                            <option value="" selected disabled>-- {{ trans('pages/interviews/default.choice') }}  --</option>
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
                                                            <option value="" selected disabled>-- {{ trans('pages/interviews/default.choice') }}  --</option>
                                                            <option value="1" @selected($interviews ->interview_type = 1)>{{  trans('pages/interviews/labels.interview_type_1') }}</option>
                                                            <option value="2" @selected($interviews ->interview_type = 2)>{{  trans('pages/interviews/labels.interview_type_2') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                
                                                <div class="col col-lg-4">
                                                    <div class="form-group">
                                                        <label for="examplesection1">{{  trans('pages/interviews/labels.location_id') }} </label>
                                                        <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $interviews ->location) }}">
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
                                        <a aria-controls="collapseThree2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree2"> {{ trans('pages/interviews/default.choice_worker') }}</a>
                                    </div>
                                    <div aria-labelledby="headingThree2" class="collapse" data-parent="#accordion2" id="collapseThree2" role="tabpanel" style="">
                                        <div class="card-body">

                                            <div class="row">
                                                <div class="form-group">
                                                    <button style="height: 35px;" type="submit" class="btn btn-primary btn-block biw btn_add" id="add-order-form-btn btn_add"><i class="fa fa-plus"></i>  {{ trans('pages/interviews/default.add_select') }}    </button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="table-responsive">
                                                    <table class="table text-md-nowrap" id="interviewDateTables">
                                                        <thead>
                                                            <tr>
                                                                <th class="wd-10p border-bottom-0"> {{ trans('pages/interviews/default.choice') }}  </th>
                                                                <th class="wd-16p border-bottom-0">  {{ trans('pages/workers/labels.worker_name') }} </th>
                                                                <th class="wd-16p border-bottom-0"> {{ trans('pages/workers/labels.nationality') }}</th>
                                                                <th class="wd-14p border-bottom-0">{{ trans('pages/workers/labels.postion') }}</th>
                                                                <th class="wd-14p border-bottom-0"> {{ trans('pages/workers/labels.current_salary') }} </th>
                                                                <th class="wd-14p border-bottom-0">  {{ trans('pages/workers/labels.asking_sallary') }} </th>
                                                                <th class="wd-14p border-bottom-0">  {{ trans('pages/workers/labels.residence_num') }} </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="os_id">
                                                            @foreach ($workers as $worker)
                                                            <tr>
                                                                <td><input onclick="addChecked(this);" name="box[]" id="box" data-name="{{ $worker ->worker_name }}" data-employeement="{{ $worker ->worker_status }}" data-workerid="{{ $worker ->id }}" data-residencestatus="{{ $worker ->residence_status ->residence_status_name }}" data-askingsallary="{{ $worker ->worker_detail ->asking_sallary }}" data-currentsalary="{{ $worker ->worker_detail ->current_salary }}" data-potition="{{ $worker ->worker_detail ->potition }}" data-nationality="{{ $worker ->worker_detail ->nationality }}" {{ in_array($worker ->id, $list_ids) ? 'checked' : '' }} type="checkbox" class="box"  value="{{$worker ->id}}"></td>
                                                                <td>{{ $worker ->worker_name }}</td>
                                                                <td>{{ $worker ->worker_detail ->nationality }}</td>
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
                                        <a aria-controls="collapsefour2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapsefour2">{{ trans('pages/interviews/default.submit') }}</a>
                                    </div>
                                    <div aria-labelledby="headingfour2" class="collapse" data-parent="#accordion2" id="collapsefour2" role="tabpanel" style="">
                                        <div class="card-body">
                                            <div class="row" style="margin-bottom: 10px">
                                                <div class="col col-lg-3">
                                                    <div class="form-group">
                                                        <label for="examplesection1"> {{ trans('pages/workers/labels.worker_name') }} </label>
                                                    </div>
                                                </div>
                                                <div class="col col-lg-2">
                                                    <p class="mg-b-10"> {{ trans('pages/workers/labels.nationality') }} </p>
                                                </div>
                                                <div class="col col-lg-2">
                                                    <p class="mg-b-10"> {{ trans('pages/workers/labels.postion') }} </p>
                                                </div>
                                                <div class="col col-lg-2">
                                                    <div class="form-group">
                                                        <label for="examplesection1">   {{ trans('pages/workers/labels.current_salary') }}</label>
                                                    </div>
                                                </div>
                                                <div class="col col-lg-2">
                                                  <div class="form-group">
                                                      <label for="examplesection1">  {{ trans('pages/workers/labels.asking_sallary') }} </label>
                                                  </div>
                                                </div>
                                                <div class="col col-lg-1">
                                                    <label for="examplesection1"> {{ trans('pages/workers/default.delete') }} </label>
                                                </div>
                                            </div>
                                            <div class="pends" id="pends">
                                                @php
                                                    $workers = old('worker_id') ? collect(old('worker_id')) : ($interviews->worker_lists ?? []);
                                                @endphp
                                            
                                                @foreach ($workers as $index => $worker)
                                                    <div class="row">
                                                        <input type="hidden" name="worker_id[]" value="{{ old('worker_id')[$index] ?? $worker->worker_id }}">
                                                        <input type="hidden" name="interview_id[]" value="{{ old('interview_id')[$index] ?? $worker->interview_id }}">
                                            
                                                        <div class="col col-lg-3">
                                                            <input type="text" class="form-control" name="worker_name[]" 
                                                                value="{{ old('worker_name')[$index] ?? $worker->worker->worker_name }}">
                                                        </div>
                                            
                                                        <div class="col col-lg-2">
                                                            <input type="text" class="form-control" name="nationality[]" 
                                                                value="{{ old('nationality')[$index] ?? $worker->worker->worker_detail->nationality ?? '-' }}">
                                                        </div>
                                            
                                                        <div class="col col-lg-2">
                                                            <input type="text" class="form-control" name="potition[]" 
                                                                value="{{ old('potition')[$index] ?? $worker->worker->worker_detail->potition->postion_name ?? '-' }}">
                                                        </div>
                                            
                                                        <div class="col col-lg-2">
                                                            <input type="text" class="form-control" name="current_salary[]" 
                                                                value="{{ old('current_salary')[$index] ?? $worker->worker->worker_detail->current_salary ?? '-' }}">
                                                        </div>
                                            
                                                        <div class="col col-lg-2">
                                                            <input type="text" class="form-control" name="asking_sallary[]" 
                                                                value="{{ old('asking_sallary')[$index] ?? $worker->worker->worker_detail->asking_sallary ?? '-' }}">
                                                        </div>
                                            
                                                        <div class="col col-lg-1">
                                                            <a onclick="removeWorker(this, '{{ old('worker_id.' . $index, $worker->worker_id) }}');" 
                                                               href="javascript:void(0);" class="btn btn-danger btn-sm">
                                                                <i class="fa fa-times"></i>
                                                            </a>
                                                        </div>
                                                        
                                                        
                                                    </div>
                                                @endforeach
                                            </div>                                  
                                        </div>
                                    </div>
                                </div>
                            </div>

							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">{{ trans('pages/workers/default.submit') }}</button>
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

// عند تغيير الطلب، يتم جلب العمال المتاحين وتحديث الجدول
$(document).on("change", "#order_id", function () {
    let table = $("#interviewDateTables").DataTable();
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

            table.clear();

            if (response.length === 0) {
                table.row.add(["لا يوجد عمال متاحين", "", "", "", "", "", ""]).draw();
                return;
            }

            $.each(response, function (index, worker) {
                table.row.add([
                    `<input onclick="toggleChecked(this);" 
                        name="box[]" 
                        data-name="${worker.worker_name}" 
                        data-employeement="${worker.worker_status}" 
                        data-workerid="${worker.id}" 
                        data-residencestatus="${worker.residence_status.residence_status_name}" 
                        data-askingsalary="${worker.worker_detail.askingsallary}" 
                        data-currentsalary="${worker.worker_detail.current_salary}" 
                        data-potition="${worker.worker_detail.potition.postion_name}" 
                        data-nationality="${worker.worker_detail.nationality}" 
                        type="checkbox" class="box" value="${worker.id}">`,
                    worker.worker_name,
                    worker.worker_detail.nationality,
                    worker.worker_detail.potition.postion_name,
                    worker.worker_detail.current_salary,
                    worker.worker_detail.askingsallary,
                    worker.residence_status.residence_status_name
                ]);
            });

            table.draw();
        },
        error: function (xhr) {
            console.error("Error fetching workers:", xhr.responseText);
            table.clear().row.add(["حدث خطأ أثناء جلب البيانات", "", "", "", "", "", ""]).draw();
        }
    });
});

// عند الضغط على زر إضافة العمال المختارين
$('button.biw').click(function (evt) {
    evt.preventDefault();

    $(".box:checked").each(function () {
        var $this = $(this);
        var workerid = $this.data('workerid');

        // التحقق مما إذا كان العامل مضافًا مسبقًا
        if ($("#pends input[name='worker_id[]'][value='" + workerid + "']").length > 0) {
            console.warn("العامل موجود بالفعل، لن يتم إضافته.");
            return;
        }

        // جلب بيانات العامل من العناصر المخفية
        var name = $this.data('name'),
            interviewid = $this.data('interviewid'),
            askingsalary = $this.data('askingsalary'),
            currentsalary = $this.data('currentsalary'),
            potition = $this.data('potition'),
            nationality = $this.data('nationality'),
            employeement = $this.data('employeement');

        let workerRow = `
            <div class="row worker-row">
                <!-- حقول مخفية -->
                <input type="hidden" name="worker_id[]" value="${workerid}">
                <input type="hidden" name="interview_id[]" value="${interviewid}">

                <!-- بيانات العامل -->
                <div class="col col-lg-3">
                    <input type="text" name="worker_name[]" class="form-control" value="${name}" readonly>
                </div>
                <div class="col col-lg-2">
                    <input type="text" name="nationality[]" class="form-control" value="${nationality}" readonly>
                </div>
                <div class="col col-lg-2">
                    <input type="text" name="potition[]" class="form-control" value="${potition}" readonly>
                </div>
                <div class="col col-lg-2">
                    <input type="text" name="current_salary[]" class="form-control" value="${currentsalary}" readonly>
                </div>
                <div class="col col-lg-2">
                    <input type="text" name="askingsallary[]" class="form-control" value="${askingsalary}" readonly>
                </div>

                <!-- زر الحذف -->
                <div class="col col-lg-1">
                    <a onclick="removeWorker(this, ${workerid});" href="javascript:void(0);" class="btn btn-danger btn-sm">
                        <i class="fa fa-times"></i>
                    </a>
                </div>
            </div>
        `;

        // إضافة العامل إلى القائمة
        $('#pends').append(workerRow);
    });
});

});

// دالة لتحديد الاختيار وإزالته
function toggleChecked(t) {
$(t).prop('checked', $(t).is(':checked'));
}

// دالة لحذف العامل من القائمة
function removeWorker(btn, workerId) {
$(btn).closest('.worker-row').remove();

// إزالة تحديد العامل من القائمة الأصلية
$(".box[value='" + workerId + "']").prop("checked", false);
}

function removeWorker(btn) {
    let workerId = $(btn).closest('.row').find('input[name="worker_id[]"]').val();
    
    $(".box:checked").each(function () {
        if ($(this).val() == workerId) {
            $(this).prop("checked", false);
        }
    });

    $(btn).closest('.row').remove();
}
            
            
            
  


</script>
@endsection
