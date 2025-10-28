@extends('layouts.master')
@section('css')

@endsection


@section('page-header')
<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto">{{  trans('pages/users/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/users/default.breadcrumb_curent') }}</span>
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

		<form action="{{ Route('users.store') }}" method="post" enctype="multipart/form-data">

		@method('post')
		@csrf

			<div class="card-body">
		
            <div class="main-navbar-backdrop"></div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
					        <label for="examplesection1"> {{  trans('pages/users/labels.name') }}  </label>
					        <input type="text" class="form-control" id="name" name="name" >
			            </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
					        <label for="examplesection1">  {{  trans('pages/users/labels.email') }}    </label>
					        <input type="email" class="form-control" id="email" name="email" >
			            </div>
                    </div>
                </div>

                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
					        <label for="examplesection1">{{  trans('pages/users/labels.password') }}</label>
					        <input type="password" class="form-control" name="password">
			            </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
					        <label for="examplesection1">{{  trans('pages/users/labels.confirm-password') }} </label>
					        <input type="password" class="form-control" name="confirm-password">
			            </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
						<p class="mg-b-10"> {{  trans('pages/users/labels.roles') }}</p>
						<select name="roles[]" id="section_id" class="form-control" multiple>
							@foreach ($roles as $role)
								<option value="{{ $role }}">{{ $role }}</option>
							@endforeach 
						</select> 
                    </div>
                </div>






    
			</div>

			<div class="card-footer">
				<button class="btn ripple btn-primary" name="submit" type="submit">{{  trans('pages/users/default.save') }}</button>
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




