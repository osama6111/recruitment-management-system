





                            <div class="table-responsive">
									<table id="example1" class="table key-buttons text-md-nowrap">
										<thead>
											<tr>
											
												<th class="wd-lg-25p"> {{  trans('pages/ordershare/labels.order_num') }}  </th>
												<th class="wd-lg-25p tx-right">  {{  trans('pages/orders/labels.order_date') }}  </t>
												<th class="wd-lg-25p tx-right"> {{  trans('pages/orders/labels.interview_counter') }} </th>
												<th class="wd-lg-25p tx-right"> {{  trans('pages/orders/labels.worker_counter') }} </th>
												<th class="wd-lg-25p tx-right"> {{  trans('pages/orders/labels.order_status_id') }} </th>

												<th class="wd-lg-25p tx-right"> {{  trans('pages/orders/default.processes') }}  </th>

											</tr>
										</thead>
										<tbody>
											@foreach ($orders as $order)
											<tr>
				
												<td class="tx-right tx-medium tx-inverse">{{ $order ->id }}</td>
												<td class="tx-right tx-medium tx-inverse">{{ $order ->order_date }}</td>
												<td class="tx-right tx-medium tx-inverse">{{ $order ->interview_counter }}</td>
												<td class="tx-right tx-medium tx-inverse">{{ $order ->worker_counter }}</td>
												<td class="tx-right tx-medium tx-inverse">{{ $order ->sataus->status_name }}</td>


												<td class="tx-right tx-medium tx-inverse">

													<div class="dropdown">
														<button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
														data-toggle="dropdown" type="button">  اخـتـر </button>
														<div class="dropdown-menu tx-13">
															<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/ordershare/default.show') }}</a>
															<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/ordershare/default.add_interview') }}</a>
															<a class="dropdown-item" href="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/ordershare/default.add_orders_status') }}</a>

														</div>
													</div>
													

													{{-- <select readonly class="form-control" data-select2-id="1" tabindex="-1">
														<option value="{{ URL::Route('orders.show', $order ->id) }}"> <i class="las la-eye"></i> {{  trans(key: 'pages/orders/default.show') }}</option>
														<option value="{{ URL::Route('orders.show', $order ->id) }}"> <i class='las la-eye'></i> <a class="btn btn-sm btn-info" id="btn_show"> {{  trans('pages/orders/default.show') }}  </a>	 </option>
														<option value="https://www.facebook.com">Facebook</option>
													</select>
													 --}}
													{{-- <a href="{{ Route('orders.show', $order ->id) }}" class="btn btn-sm btn-info" id="btn_show"><i class="las la-eye"></i> {{  trans('pages/orders/default.show') }}  </a>				 --}}
													{{-- <a href="{{ Route('orders.edit', $order ->id) }}" class="btn btn-sm btn-info" id="btn_edit"><i class="las la-pen"></i> {{  trans('pages/orders/default.edit') }}  </a>				 --}}
													{{-- <a class="modal-effect btn btn-sm btn-danger" id="btn_delete" data-target="#delete{{$order->id}}" data-effect="effect-scale" data-toggle="modal" href="#modaldemo8delete"><i class="las la-trash"></i> {{  trans('pages/orders/default.delete') }}  </a> --}}
												</td>
											</tr>


				
		
				
														
										@endforeach
				
				
				
				
								
										</tbody>
									</table>
								</div>