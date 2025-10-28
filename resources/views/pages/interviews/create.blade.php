@extends('layouts.master')

@section('css')
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">{{ trans('pages/interviews/default.breadcrumb_home') }}</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pages/interviews/default.breadcrumb_curent') }}</span>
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
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        {{-- end session messages --}}

                        <div aria-multiselectable="true" class="accordion accordion-dark" id="accordion2" role="tablist">
                            
                            <!-- Interview Details Section -->
                            <div class="card mb-0">
                                <div class="card-header" id="headingOne2" role="tab">
                                    <a aria-controls="collapseOne2" aria-expanded="true" data-toggle="collapse" href="#collapseOne2" class="">
                                        {{ trans('pages/interviews/default.create_details') }}
                                    </a>
                                </div>
                                <div aria-labelledby="headingOne2" class="collapse show" data-parent="#accordion2" id="collapseOne2" role="tabpanel">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col col-lg-4">
                                                <div class="mb-4">
                                                    <p class="mg-b-10">{{ trans('pages/interviews/labels.order_id') }}</p>
                                                    <select id="order_id" name="order_id" class="form-control SlectBox">
                                                        <option value="" selected disabled>-- {{ trans('pages/interviews/default.choice') }} --</option>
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
                                                        <option value="" selected disabled>-- {{ trans('pages/interviews/default.choice') }} --</option>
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
                                                    <input type="text" class="form-control" id="location" name="location" value="{{ old('location', '') }}">
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="row">
                                            <div class="col col-lg-6">
                                                <div class="form-group">
                                                    <label for="examplesection1">{{ trans('pages/interviews/labels.date_day') }}</label>
                                                    <input type="date" class="form-control" id="date_day" name="date_day" value="{{ old('date_day', '') }}">
                                                </div>
                                            </div>
                                        
                                            <div class="col col-lg-6">
                                                <div class="form-group">
                                                    <label for="examplesection1">{{ trans('pages/interviews/labels.time_day') }}</label>
                                                    <input type="time" class="form-control" id="time_day" name="time_day" value="{{ old('time_day', '') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>

                            <!-- Worker Selection Section -->
                            <div class="card mb-0">
                                <div class="card-header" id="headingThree2" role="tab">
                                    <a aria-controls="collapseThree2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapseThree2">
                                        {{ trans('pages/interviews/default.choice_worker') }}
                                    </a>
                                </div>
                                <div aria-labelledby="headingThree2" class="collapse" data-parent="#accordion2" id="collapseThree2" role="tabpanel">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="form-group">
                                                <button style="height: 35px;" type="submit" class="btn btn-primary btn-block biw btn_add" id="add-order-form-btn btn_add">
                                                    <i class="fa fa-plus"></i> {{ trans('pages/interviews/default.add_select') }} 
                                                </button>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="table-responsive">
                                                <table class="table text-md-nowrap" id="interviewDateTables">
                                                    <thead>
                                                        <tr>
                                                            <th class="wd-10p border-bottom-0">{{ trans('pages/interviews/default.choice') }}</th>
                                                            <th class="wd-16p border-bottom-0">{{ trans('pages/workers/labels.worker_name') }}</th>
                                                            <th class="wd-16p border-bottom-0">{{ trans('pages/workers/labels.nationality') }}</th>
                                                            <th class="wd-14p border-bottom-0">{{ trans('pages/workers/labels.postion') }}</th>
                                                            <th class="wd-14p border-bottom-0">{{ trans('pages/workers/labels.current_salary') }}</th>
                                                            <th class="wd-14p border-bottom-0">{{ trans('pages/workers/labels.asking_sallary') }}</th>
                                                            <th class="wd-14p border-bottom-0">{{ trans('pages/workers/labels.residence_num') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="os_id"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Save Data Section -->
                            <div class="card mb-0">
                                <div class="card-header" id="headingfour2" role="tab">
                                    <a aria-controls="collapsefour2" aria-expanded="false" class="collapsed" data-toggle="collapse" href="#collapsefour2">
                                        {{ trans('pages/interviews/default.submit') }}
                                    </a>
                                </div>
                                <div aria-labelledby="headingfour2" class="collapse" data-parent="#accordion2" id="collapsefour2" role="tabpanel">
                                    <div class="card-body">
                                        <div class="row" style="margin-bottom: 10px">
                                            <div class="col col-lg-3">
                                                <div class="form-group">
                                                    <label for="examplesection1">{{ trans('pages/workers/labels.worker_name') }}</label>
                                                </div>
                                            </div>
                                            <div class="col col-lg-2">
                                                <p class="mg-b-10">{{ trans('pages/workers/labels.nationality') }}</p>
                                            </div>
                                            <div class="col col-lg-2">
                                                <p class="mg-b-10">{{ trans('pages/workers/labels.postion') }}</p>
                                            </div>
                                            <div class="col col-lg-2">
                                                <div class="form-group">
                                                    <label for="examplesection1"> {{ trans('pages/workers/labels.current_salary') }} </label>
                                                </div>
                                            </div>
                                            <div class="col col-lg-2">
                                                <div class="form-group">
                                                    <label for="examplesection1"> {{ trans('pages/workers/labels.asking_sallary') }} </label>
                                                </div>
                                            </div>
                                            <div class="col col-lg-1">
                                                <label for="examplesection1">{{ trans('pages/workers/default.delete') }}</label>
                                            </div>
                                        </div>
                                        <div class="pends" id="pends">

                                            @if(old('worker_id'))
                                            @foreach (old('worker_id') as $index => $value)
                                            <div class="row">
                                                <!-- معرف العامل (مخفي) -->
                                                <div class="col col-lg-3" style="display: none">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="worker_id[]" value="{{ old('worker_id')[$index] }}">
                                                    </div>
                                                </div>
                                    
                                                <!-- معرف المقابلة (مخفي) -->
                                                <div class="col col-lg-3" style="display: none">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="interview_id[]" value="{{ old('interview_id')[$index] }}">
                                                    </div>
                                                </div>
                                    
                                                <!-- اسم العامل -->
                                                <div class="col col-lg-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="worker_name[]" value="{{ old('worker_name')[$index] }}" readonly>
                                                    </div>
                                                </div>
                                    
                                                <!-- الجنسية -->
                                                <div class="col col-lg-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="nationality[]" value="{{ old('nationality')[$index] }}" readonly>
                                                    </div>
                                                </div>
                                    
                                                <!-- الوظيفة -->
                                                <div class="col col-lg-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="potition[]" value="{{ old('potition')[$index] }}" readonly>
                                                    </div>
                                                </div>
                                    
                                                <!-- الراتب الحالي -->
                                                <div class="col col-lg-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="currentsalary[]" value="{{ old('currentsalary')[$index] }}" readonly>
                                                    </div>
                                                </div>
                                    
                                                <!-- الراتب المطلوب -->
                                                <div class="col col-lg-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="askingsallary[]" value="{{ old('askingsallary')[$index] }}" readonly>
                                                    </div>
                                                </div>
                                    
                                                <!-- زر الحذف -->
                                                <div class="col col-lg-1">
                                                    <input required id="worker_id" name="dele[]" type="hidden" value="' + workerid + '">
                                                    <a onclick="removeWorker(this);" href="javascript:void(0);">
                                                    <i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>
                                                    </a>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                        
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
@endsection
@section('js')



<script>


$(document).ready(function () {
    var oldBoxes = @json(old('box', []));

    function fetchWorkers(orderId) {
        if (!orderId) {
            console.warn("لم يتم تحديد Order ID، لن يتم تنفيذ الطلب.");
            return;
        }

        console.log("جلب العمال للطلب:", orderId);

        $.ajax({
    url: "{{ url('/dashboard/available_worker') }}/" + orderId,
    type: 'GET',
    success: function (response) {
        console.log("العمال المتاحين:", response);

        // التحقق مما إذا كان هناك عمال متاحين
        if (response.length === 0) {
            $('#interviewDateTables tbody').html('<tr><td colspan="7">لا يوجد عمال متاحين</td></tr>');
            return;
        }

        // إذا كان DataTable موجودًا، قم بتحديث البيانات بدلاً من تهيئة الجدول مرة أخرى
        var table = $('#interviewDateTables').DataTable();
        table.clear();  // مسح البيانات السابقة

        // إضافة البيانات الجديدة
        $.each(response, function (index, worker) {

            var row = `
                        <tr>
                            <td>
                                <input onclick="addChecked(this);" 
                                name="box[]" data-name="${worker.worker_name}" 
                                data-workerid="${worker.id}" 
                                data-residencestatus="${worker.residence_num}" 
                                data-askingsallary="${worker.worker_detail.asking_sallary || 'غير متوفر'}" 
                                data-currentsalary="${worker.worker_detail.current_salary || 'غير متوفر'}" 
                                data-potition="${worker.worker_detail.potition.postion_name || 'غير متوفر'}" 
                                data-nationality="${worker.worker_detail.nationality || 'غير متوفر'}" 
                                type="checkbox" class="box" value="${worker.id}"
                                ${ oldBoxes.includes(worker.id.toString()) ? 'checked' : '' }>
                            </td>
                            <td>${worker.worker_name}</td>
                            <td>${worker.worker_detail.nationality || 'غير متوفر'}</td>
                            <td>${worker.worker_detail.potition.postion_name || 'غير متوفر'}</td>
                            <td>${worker.worker_detail.current_salary || 'غير متوفر'}</td>
                            <td>${worker.worker_detail.asking_sallary || 'غير متوفر'}</td>
                            <td>${worker.residence_num}</td>
                        </tr>
                    `;

            // var row = `
            //     <tr>
            //         <td>
            //             <input onclick="addChecked(this);" 
            //             name="box[]" data-name="${worker.worker_name}" 
            //             data-workerid="${worker.id}" 
            //             data-residencestatus="${worker.residence_num}" 
            //             data-askingsallary="${worker.worker_detail.asking_sallary}" 
            //             data-currentsalary="${worker.worker_detail.current_salary}" 
            //             data-potition="${worker.worker_detail.potition.postion_name}" 
            //             data-nationality="${worker.worker_detail.nationality}" 
            //             type="checkbox" class="box" value="${worker.id}"
            //             ${ oldBoxes.includes(worker.id.toString()) ? 'checked' : '' }>
            //         </td>
            //         <td>${worker.worker_name}</td>
            //         <td>${worker.worker_detail.nationality}</td>
            //         <td>${worker.worker_detail.potition.postion_name}</td>
            //         <td>${worker.worker_detail.current_salary}</td>
            //         <td>${worker.worker_detail.asking_sallary}</td>
            //         <td>${worker.residence_num}</td>
            //     </tr>
            // `;
           
           
            table.row.add($(row)).draw();  // إضافة الصف الجديد للـ DataTable
        });
    }
});

    
    }

    // التحقق مما إذا كان هناك قيمة لـ order_id عند تحميل الصفحة
    let initialOrderId = $("#order_id").val();
    if (initialOrderId) {
        fetchWorkers(initialOrderId);
    }

    // تنفيذ الكود عند تغيير order_id يدويًا
    $("#order_id").on("change", function () {
        fetchWorkers($(this).val());
    });
});

function addChecked(t) {
    $(t).prop("checked", $(t).is(':checked'));
}

$('button.biw').click(function(evt) {
    evt.preventDefault();

    $(".box:checked").each(function() {
        var workerid = $(this).data('workerid');

        // التحقق مما إذا كان العامل موجودًا بالفعل في القائمة
        if ($("#pends input[name='worker_id[]'][value='" + workerid + "']").length > 0) {
            return; // إذا كان موجودًا، لا تضفه مرة أخرى
        }

        var name = $(this).data('name'),
            interviewid = $(this).data('interviewid'),
            askingsallary = $(this).data('askingsallary'),
            currentsalary = $(this).data('currentsalary'),
            potition = $(this).data('potition'),
            nationality = $(this).data('nationality'),
            employeement = $(this).data('employeement');

        var workerRow = `
            <div class="row">
                <!-- معرف العامل (مخفي) -->
                <div class="col col-lg-3" style="display: none">
                    <div class="form-group">
                        <input type="text" id="worker_id" class="form-control" name="worker_id[]" value="${workerid}">
                    </div>
                </div>

                <!-- معرف المقابلة (مخفي) -->
                <div class="col col-lg-3" style="display: none">
                    <div class="form-group">
                        <input type="text" id="interview_id" class="form-control" name="interview_id[]" value="${interviewid}">
                    </div>
                </div>

                <!-- اسم العامل -->
                <div class="col col-lg-3">
                    <div class="form-group">
                        <input type="text" id="worker_name" name="worker_name[]" class="form-control" value="${name}" readonly>
                    </div>
                </div>

                <!-- الجنسية -->
                <div class="col col-lg-2">
                    <div class="form-group">
                        <input type="text" name="nationality[]" class="form-control" value="${nationality}" readonly>
                    </div>
                </div>

                <!-- الوظيفة -->
                <div class="col col-lg-2">
                    <div class="form-group">
                        <input type="text" id="potition" name="potition[]" class="form-control" value="${potition}" readonly>
                    </div>
                </div>

                <!-- الراتب الحالي -->
                <div class="col col-lg-2">
                    <div class="form-group">
                        <input type="text" id="currentsalary" name="currentsalary[]" class="form-control" value="${currentsalary}" readonly>
                    </div>
                </div>

                <!-- الراتب المطلوب -->
                <div class="col col-lg-2">
                    <div class="form-group">
                        <input type="text" id="askingsallary" name="askingsallary[]" class="form-control" value="${askingsallary}" readonly>
                    </div>
                </div>

                <!-- زر الحذف -->
                <div class="col col-lg-1">
                    <input required id="worker_id" name="dele[]" type="hidden" value="' + workerid + '">
                    <a onclick="removeWorker(this);" href="javascript:void(0);">
                    <i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>
                    </a>
                </div>
                
            </div>
        `;

        $('#pends').append(workerRow);
    });
});

function removeWorker(btn) {
    var row = $(btn).closest('.row');
    var workerId = row.find('#worker_id').val();
    $(".box[value='" + workerId + "']").prop("checked", false);
    row.remove();
}



</script>




@endsection
