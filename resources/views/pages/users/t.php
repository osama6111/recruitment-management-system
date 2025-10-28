



<div class="dropdown dropright">
													<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
													data-toggle="dropdown" type="button">  اخـتـر </button>
													<div class="dropdown-menu" style="top: 10px !important;">
														{{-- <a class="dropdown-item" href="{{ URL::Route('interviews.show', $interview ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.show') }}</a> --}}
														<form action=" {{ URL::Route('interviews.destroy', $interview ->id) }} " method="post">
															@method('delete')
															@csrf
			
															{{-- <button class="dropdown-item" type="submit"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.delete') }}</button> --}}
	
														</form>
	
	
														
															<a class="dropdown-item" href="{{ Route('interviews.edit', $interview ->id) }}" type="submit"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.edit') }}</a> 
	
	
														
	
														{{-- <a class="dropdown-item" href="{{ Route('sheare', $interview ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/interviews/default.sheare') }}</a> --}}
	
													</div>
												</div>