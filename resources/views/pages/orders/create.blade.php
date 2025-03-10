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


            <form action="{{ Route('orders.store') }}" method="post" enctype="multipart/form-data">

                @method('post')
                @csrf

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


                            {{-- <div class="row">
                                <div id="hiddenDiv" class="hidden-div">
                                    <input type="text" id="name" placeholder="أدخل الاسم" />
                                    <input type="text" id="phone" placeholder="أدخل الرقم" />
                                    <button onclick="deleteDiv(this)">حذف</button>
                                  </div>
                                
                                  <button onclick="addDiv()">Add</button>
                                
                                  <div id="container"></div>
                            </div> --}}



                            <div class="row">
                                <div class="col col-lg-6">
                                    <div class="mb-4">
                                        <p class="mg-b-10"> {{  trans('pages/orders/labels.client_id') }}</p>
                                        <select name="client_id" class="form-control SlectBox" onclick="console.log($(this).val())" onchange="console.log('change is firing')">
                                        <option value="" selected disabled>-- حدد الـنـوع --</option>
                                            @foreach ($clients as $client)
                                                <option value="{{ $client ->id }}">{{ $client ->client_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col col-lg-6">
                                    <p class="mg-b-10"> {{  trans('pages/orders/labels.order_transfer_file') }}</p>
                                    <div class="custom-file">
                                        <input class="custom-file-input" id="customFile" type="file" name="order_transfer_file"> <label class="custom-file-label" for="customFile">  {{  trans('pages/orders/labels.order_transfer_file') }} </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group">
                                    <button style="height: 35px;" class="btn btn-primary btn-block biw" id="add-order-form-btn"><i class="fa fa-plus"></i>  أضــف  </button>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col col-lg-2">
                                    <div class="form-group">
                                        <label for="examplesection1">{{  trans('pages/orders/labels.order_qty') }} </label>
                                    </div>
                                </div>
                                <div class="col col-lg-2">
                                    <p class="mg-b-10"> {{  trans('pages/orders/labels.nationality') }}</p>
                                </div>
                                <div class="col col-lg-2">
                                    <p class="mg-b-10"> {{  trans('pages/orders/labels.postion') }}</p>
                                </div>

                                <div class="col col-lg-2">
                                    <div class="form-group">
                                        <label for="examplesection1">  الراتـب للواحد </label>
                                    </div>
                                </div>

                                
                                <div class="col col-lg-2">
                                  <div class="form-group">
                                      <label for="examplesection1">  مـبـلـغ الـطـلـب  </label>
                                  </div>
                              </div>
                                
                                <div class="col col-lg-2">
                                    <label for="examplesection1"> حـذف </label>
                                </div>

                            </div>





                            <div class="showResults" id="showResults"></div>


                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">حفظ</button>
                                <button class="btn ripple btn-secondary" data-dismiss="modal" type="button">الغاء</button>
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

$('button.biw').click(function(evt)
{
    evt.preventDefault();
    console.log('u')

    //   const hiddenDiv = document.getElementById('root');
    //   const newDiv = hiddenDiv.cloneNode(true);
    //   newDiv.style.display = 'block';
    $('#showResults').append(
  '<div class="row root"  data-repeater-item>' +
      '<div class="col col-lg-2">' +
        '<div class="form-group">' +
          '<input type="text" class="form-control" id="order_qty" name="order_qty[]" value="">' +
        '</div>' +
      '</div>' +
      '<div class="col col-lg-2">' +
        '<div class="form-group">' +
          '<input type="text" class="form-control" id="nationalities" name="nationalities[]" value="">' +
        '</div>' +
      '</div>' +
      '<div class="col col-lg-2">' +
        '<div class="form-group">' +
          '<input type="text" class="form-control" id="postions" name="postions[]" value="">' +
        '</div>' +
      '</div>' +
      '<div class="col col-lg-2">' +
        '<div class="form-group">' +
          '<input type="text" class="form-control" id="salary" name="salary[]" value="" onclick="console.log($(this).val())" onchange="console.log(\'change is firing\')">' +
        '</div>' +
      '</div>' +
      '<div class="col col-lg-2">' +
        '<div class="form-group">' +
          '<input type="text" class="form-control" id="order_price_total" name="order_price_total[]" value="" onclick="console.log($(this).val())" onchange="console.log(\'change is firing\')">' +
        '</div>' +
      '</div>' +
      '<div class="col col-lg-2" id="dele_btn" style="font-size:25px">' +
        '<input required name="dele" id="dele" type="hidden" value="0">' +
        '<a onclick="removeOrder(this);" href="javascript:void(0);">' +
          '<i class="fa fa-sharp fa-solid fa-x btn btn-danger btn-sm">X</i>' +
        '</a>' +
      '</div>' +
  '</div>'
);



});

function removeOrder(t)
{

    const divToDelete = $(t).parent().parent();
    divToDelete.remove();
}



</script>
@endsection