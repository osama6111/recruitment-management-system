@extends('layouts.master')
@section('css')

@endsection


@section('page-header')
<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto">{{  trans('pages/roles/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/roles/default.breadcrumb_curent') }}</span>
			</div>
		</div>
	</div>
<!-- breadcrumb -->
@endsection

@section('content')

@if($errors->any())

<div class="alert alert-danger alert-dismissible fade show" role="alert">
	<ul>
		@foreach ($errors->all() as $error)
			<li> {{$error}} </li>
		@endforeach
	</ul>
</div>

@endif


@if (session()->has('success'))
	<div class="col-xl-12">
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="close">
				<span aria-hidden="true">&times;</span>
			</button>
			<strong>{{ session()->get('success') }}</strong>
		</div>
	</div>	
@endif

@if (session()->has('error'))
	<div class="col-xl-12">
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="close">
				<span aria-hidden="true">&times;</span>
			</button>
			<strong>{{ session()->get('error') }}</strong>
		</div>
	</div>	
@endif



<div class="row">
	<div class="col-xl-12">
		<div class="card mg-b-20">

        <form action="{{ route('roles.update', $role->id) }}" method="POST">

		@method('put')
		@csrf

			<div class="card-body">
		
            <div class="main-navbar-backdrop"></div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
					        <label for="examplesection1"> {{  trans('pages/roles/labels.name') }}   </label>
					        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $role) }}">
			            </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <p class="mg-b-10">{{  trans('pages/roles/labels.permission') }}<span class="tx-danger">*</span></p>
                            <br />
                            @foreach ($permission as $value)
    
                                <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">

                                    <div class="parsley-checkbox wd-250 mg-b-0">
										<label class="ckbox mg-b-5"><input type="checkbox" @if (in_array($value->id, $rolePermissions)) checked @endif name="permission[]"  value="{{ $value->name }}" data-parsley-multiple="browser"><span>{{ $value->name }}</span></label>
									</div>



                                </div>

                            @endforeach
                        </div>
                    </div>
                </div>











    
			</div>

			<div class="card-footer">
				<button class="btn ripple btn-primary" name="submit" type="submit">{{  trans('pages/roles/default.save') }}</button>
			</div>



			</form>

			</div>
		</div>
</div>

</div>
			<!-- row closed -->
</div>			<!-- Container closed -->
</div>
		<!-- main-content closed -->
@endsection

@section('js')
    <!-- Internal Select2 js-->
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <!--Internal Fileuploads js-->
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>
    <!--Internal Fancy uploader js-->
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.ui.widget.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.iframe-transport.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/fancy-uploader.js') }}"></script>
    <!--Internal  Form-elements js-->
    <script src="{{ URL::asset('assets/js/advanced-form-elements.js') }}"></script>
    <script src="{{ URL::asset('assets/js/select2.js') }}"></script>
    <!--Internal Sumoselect js-->
    <script src="{{ URL::asset('assets/plugins/sumoselect/jquery.sumoselect.js') }}"></script>
    <!--Internal  Datepicker js -->
    <script src="{{ URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="{{ URL::asset('assets/plugins/jquery.maskedinput/jquery.maskedinput.js') }}"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="{{ URL::asset('assets/plugins/spectrum-colorpicker/spectrum.js') }}"></script>
    <!-- Internal form-elements js -->
    <script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>

<!--Internal  Notify js -->
<!-- <script src="{{URL::asset('assets/plugins/notify/js/notifIt.js')}}"></script> -->
<!-- <script src="{{URL::asset('assets/plugins/notify/js/notifit-custom.js')}}"></script> -->






@endsection







