<div class="dropdown dropright">
													<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
													data-toggle="dropdown" type="button">  اخـتـر </button>
													<div class="dropdown-menu" style="top: 10px !important;">
														<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/orders/default.show') }}</a>
														<form action=" {{ URL::Route('orders.destroy', $order ->id) }} " method="post">
															@method('delete')
															@csrf
			
															{{-- <button class="dropdown-item" type="submit"> <i class="las la-eye"></i> {{  trans(key: 'pages/orders/default.delete') }}</button> --}}

														</form>

														

														{{-- @if ( $order ->order_status_id == 6  )
																<a class="dropdown-item" href="{{ Route('interviews.create') }}"> <i class="las la-eye"></i> إنهـاء الـطـلب </a>
														@else
																<a class="dropdown-item" href="{{ Route('interviews.create') }}"> <i class="las la-eye"></i> اسـتـرداد الـطـلب </a>
														@endif --}}

														
														

														<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> تـغـيـيـر الـحـالـة </a>

														{{-- <a class="dropdown-item" href="{{ URL::Route('add_payment', $order ->id) }}"> <i class="las la-eye"></i> سـداد </a> --}}
														{{-- <a class="dropdown-item" href="{{ URL::Route('orders.edit', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/orders/default.edit') }}</a> --}}
														{{-- <a class="dropdown-item" href="{{ Route('contract', $order ->id) }}"> <i class="las la-eye"></i> تـعـاقد الـمـقـبـولـيـن </a> --}}

													</div>
												</div> 