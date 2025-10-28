@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{  trans('pages/workers/default.breadcrumb_home') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{  trans('pages/workers/default.breadcrumb_curent') }}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')


            <form action="{{ Route('import.workers') }}" method="post" enctype="multipart/form-data">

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
											<li> {{ $error }} </li>
										@endforeach
									</ul>
								</div>
							@endif
							{{-- end session messages --}}




                            <div class="row">
                   
                                <div class="col col-lg-12">
                                    <div class="form-group">
                                        <label for="examplesection1"> {{ trans('pages/workers/default.excel_file') }}										</label>
                                        <input type="file" class="form-control" id="accel_file" name="accel_file" value="{{ old('accel_file') }}">
                                    </div>
                                </div>
            
                            </div>

							</div>
                            <div class="modal-footer">
                                <button class="btn ripple btn-primary" type="submit">{{  trans('pages/workers/default.save') }}</button>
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
@endsection