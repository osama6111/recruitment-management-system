@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/employmentcontracts/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/orderpayment/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')



            <form action="{{ Route('employmentcontracts.update', $acceptances ->id) }}" method="post">

                @method('put')
                @csrf
                
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card mg-b-20">
                                @if ($workers->count() > 0)
                                    <div class="card-body">
                                        @if($errors->any())
                                            <div class="alert alert-danger">
                                                <ul>
                                                    @foreach($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                
                                        <div class="accordion accordion-dark" id="accordion2" role="tablist">
                                            @foreach ($workers as $worker)
                                                <div class="card mb-0">
                                                    <div class="card-header" id="headingOne2{{ $worker->id }}" role="tab">
                                                        <a style="float: right" data-toggle="collapse" href="#collapseOne2{{ $worker->id }}" class="collapsed">
                                                            {{ $worker->worker->worker_name }}
                                                        </a>
                                                        <a style="float: left" data-toggle="collapse" href="#collapseOne2{{ $worker->id }}" class="collapsed">
                                                            {{ $worker->worker->worker_status == 3 ? 'تـم الـتـعـاقد' : 'فـي انـتـظـار الـتـعـاقـد' }}
                                                        </a>
                                                    </div>
                
                                                    <div class="collapse show" id="collapseOne2{{ $worker->id }}" role="tabpanel">
                                                        <div class="card-body">
                                                            <div class="form-group">
                                                                <label>الـعـمـيـل</label>
                                                                <input type="text" class="form-control" value="{{ $worker->order->client->client_name }}" readonly>
                                                            </div>
                
                                                            <div class="form-group">
                                                                <label>تاريخ انشاء العقد</label>
                                                                <input type="date" name="contracts[{{ $worker->id }}][contract_date]" class="form-control">
                                                            </div>
                
                                                            <div class="form-group">
                                                                <label>مدة العقد بالسنين</label>
                                                                <input type="number" name="contracts[{{ $worker->id }}][c_year]" class="form-control" placeholder="مدة العقد بالسنين">
                                                            </div>
                
                                                            <div class="form-group">
                                                                <label>مدة العقد بالشهور</label>
                                                                <input type="number" name="contracts[{{ $worker->id }}][c_month]" class="form-control" placeholder="مدة العقد بالشهور">
                                                            </div>
                
                                                            <div class="form-group">
                                                                <label>مدة العقد بالأيام</label>
                                                                <input type="number" name="contracts[{{ $worker->id }}][c_day]" class="form-control" placeholder="مدة العقد بالأيام">
                                                            </div>
                
                                                            <div class="form-group">
                                                                <label>الراتب في العقد</label>
                                                                <input type="number" name="contracts[{{ $worker->id }}][contract_salary]" class="form-control" placeholder="الراتب في العقد">
                                                            </div>
                
                                                            <input type="hidden" name="contracts[{{ $worker->id }}][worker_id]" value="{{ $worker->worker->id }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                
                                    <div class="modal-footer">
                                        <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                    </div>
                                @else
                                    <div class="card-body">
                                        <div class="alert alert-danger">
                                            <ul>
                                                <li>لا يوجد عمال لعرضهم</li>
                                            </ul>
                                        </div>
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
