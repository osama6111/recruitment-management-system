
<!-- main-sidebar -->
		<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
		<aside class="app-sidebar sidebar-scroll">
			<div class="main-sidebar-header active">
				{{-- <a class="desktop-logo logo-light active" href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/taayen.JFIF')}}" class="main-logo" alt="logo"></a> --}}
				{{-- <a class="desktop-logo logo-dark active" href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/taayen.JFIF')}}" class="main-logo dark-theme" alt="logo"></a> --}}
				{{-- <a class="logo-icon mobile-logo icon-light active" href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/taayen.JFIF')}}" class="logo-icon" alt="logo"></a> --}}

			</div>
			<div class="main-sidemenu">
				<div class="app-sidebar__user clearfix">
					<div class="dropdown user-pro-body">
						<div class="">
							<img alt="user-img" class="avatar avatar-xl brround" src="{{URL::asset('assets/img/faces/6.jpg')}}"><span class="avatar-status profile-status bg-green"></span>
						</div>
						<div class="user-info">
							<h4 class="font-weight-semibold mt-3 mb-0"> {{ Auth::user()->name }} </h4>
							<span class="mb-0 text-muted"> {{ Auth::user()->roles->pluck('name')->first() }}   </span>
						</div>
					</div>
				</div>
				<ul class="side-menu">
					@if(auth()->user()->can('Dashboard')) 
					<li class="side-item side-item-category">{{ trans('template/common.dashboard') }}</li>
					<li class="slide">
						<a class="side-menu__item" href="{{ route('dashboard') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M4 4h16v2H4V4zm-1 4h18l1 4H2l1-4zm2 6h14v6H5v-6z"/>
							</svg>
							<span class="side-menu__label">{{ trans('template/common.dashboard') }}</span>
						</a>
											</li>
					@endif


					@if(auth()->user()->can('Clients'))
					<li class="slide">
						<a class="side-menu__item" href="{{ route('clients.index') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M12 2C10.34 2 9 3.34 9 5s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3zm0 12c-3.31 0-6 2.69-6 6h12c0-3.31-2.69-6-6-6z"/>
							</svg>
							<span class="side-menu__label">{{ trans('template/common.clients') }}</span>
						</a>
											
					</li>
					@endif

					@if(auth()->user()->can('Workers'))
					<li class="slide">
						<a class="side-menu__item" href="{{ route('workers.index') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M12 2C10.34 2 9 3.34 9 5s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3zm0 12c-3.31 0-6 2.69-6 6h12c0-3.31-2.69-6-6-6zM4 16c0-4 3-7 8-7s8 3 8 7H4z"/>
							</svg>
							<span class="side-menu__label">{{ trans('template/common.workers') }}</span>
						</a>
											
					</li>
					@endif

					@if(auth()->user()->can('Orders'))
					<li class="slide">
						<a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/>
							</svg>
							<span class="side-menu__label">{{ trans('template/common.orders_list') }}</span>
							<i class="angle fe fe-chevron-down"></i>
						</a>
												
						<ul class="slide-menu">
							@if(auth()->user()->can('Update Order'))
							<li><a class="slide-item" href="{{ URL::route('orders.create') }}">{{ trans('template/common.add_orders') }}</a></li>							
							@endif
							@if(auth()->user()->can('Orders'))
								<li><a class="slide-item" href="{{ URL::route('orders.index') }}">{{ trans('template/common.orders') }}</a></li>							
							@endif
							@if(auth()->user()->can('Order Completions'))
								<li><a class="slide-item" href="{{ URL::route('ordercompletions.index') }}"> {{ trans('template/common.ordercompletions') }}</a></li>
							@endif
							@if(auth()->user()->can('Order Pendings'))
								<li><a class="slide-item" href="{{ URL::route('ordercomments.index') }}"> {{ trans('template/common.ordercomments') }}</a></li>
							@endif
							@if(auth()->user()->can('Order Refunds'))
								<li><a class="slide-item" href="{{ URL::route('orderrejections.index') }}"> {{ trans('template/common.orderrejections') }}</a></li>
							@endif
						</ul>
					</li>
					@endif

					@if(auth()->user()->can('Interviews'))

					<li class="slide">
						<a class="side-menu__item" href="{{ route('interviews.index') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M12 2C10.34 2 9 3.34 9 5s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3zm0 12c-3.31 0-6 2.69-6 6h12c0-3.31-2.69-6-6-6zM4 16c0-4 3-7 8-7s8 3 8 7H4z"/>
							</svg>
							<span class="side-menu__label">{{ trans('template/common.interviews') }}</span>
						</a>
											
					</li>
				
					@endif


					@if(auth()->user()->can('Ratings'))
					<li class="slide">
						<a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77l-6.18 3.23L7 14.14 2 9.27l6.91-1.01L12 2z"/>
							</svg>
							<span class="side-menu__label"> {{ trans('template/common.ratings_list') }} </span>
							<i class="angle fe fe-chevron-down"></i>
						</a>
												
						<ul class="slide-menu">

							@if(auth()->user()->can('Ratings'))
								<li><a class="slide-item" href="{{ Route('ratings.index') }}">  {{ trans('template/common.ratings') }}   </a></li>
							@endif
							@if(auth()->user()->can('Accepteds'))
								<li><a class="slide-item" href="{{ Route('acceptances.index') }}">  {{ trans('template/common.acceptances') }}   </a></li>
							@endif
							@if(auth()->user()->can('Rejecteds'))
								<li><a class="slide-item" href="{{ route('rejections.index') }}"> {{ trans('template/common.rejections') }}  </a></li>
							@endif
							@if(auth()->user()->can('Employment Contracts'))
								<li><a class="slide-item" href="{{ route('employmentcontracts.index') }}">  {{ trans('template/common.employmentcontracts') }}    </a></li>
							@endif
						</ul>
					</li>
					@endif

					@if(auth()->user()->can('Contracts'))
					<li class="slide">
						<a class="side-menu__item"  href="{{ route('contracts.index') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M16 1H4c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V7l-6-6zm2 18H6V3h9v5h5v11zM9 13h6v2H9zm0 4h6v2H9z"/>
							</svg>
							<span class="side-menu__label"> {{ trans('template/common.contracts') }} </span>
						</a>
											
					</li>
					@endif

					
					@if(auth()->user()->can('Reports'))

					<li class="slide">
						<a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
							<svg xmlns="http://www.w3.org/2000/svg"  class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M3 3v18h18V3H3zm16 16H5V5h14v14zM7 14h3v3H7v-3zm4-4h3v7h-3v-7zm4-3h3v10h-3V7z"/>
							</svg>
							<span class="side-menu__label"> {{ trans('template/common.report_list') }} </span>
							<i class="angle fe fe-chevron-down"></i>

						</a>
												
						<ul class="slide-menu">

							@if(auth()->user()->can('Reports Order'))  
							<li><a class="slide-item" href="{{ route('reports.order') }}">{{ trans('template/common.orderreport') }} </a></li>
							@endif
							@if(auth()->user()->can('Reports Order Details'))  
							<li><a class="slide-item" href="{{ route('reports.orderdetails') }}"> {{ trans(key: 'template/common.orderdetailsreport') }}    </a></li>
							@endif
							@if(auth()->user()->can('Reports Order Payments')) 
							<li><a class="slide-item" href="{{ route('reports.orderpayments') }}"> {{ trans('template/common.orderpaymentsreport') }}     </a></li>
							@endif
							@if(auth()->user()->can('Reports Interview'))  
							<li><a class="slide-item" href="{{ route('reports.interviewreport') }}"> {{ trans('template/common.interviewreport') }}  </a></li>
							@endif
							@if(auth()->user()->can('Reports Interviewre Details')) 
							<li><a class="slide-item" href="{{ route('reports.interviewredetailsport') }}"> {{ trans('template/common.interviewredetailsport') }}     </a></li>
							@endif
							@if(auth()->user()->can('Reports Worker')) 
							<li><a class="slide-item" href="{{ route('reports.workerrport') }}"> {{ trans('template/common.workerrport') }}  </a></li>
							@endif
							@if(auth()->user()->can('Reports Acceptance'))  
							<li><a class="slide-item" href="{{ route('reports.acceptancereport') }}"> {{ trans('template/common.acceptancereport') }}  </a></li>
							@endif
							@if(auth()->user()->can('Reports Rejection')) 
							<li><a class="slide-item" href="{{ route('reports.rejectionreport') }}"> {{ trans('template/common.rejectionreport') }}  </a></li>
							@endif
							@if(auth()->user()->can('Reports Contract'))  
							<li><a class="slide-item" href="{{ route('reports.contractreport') }}"> {{ trans('template/common.contractreport') }}  </a></li>
							@endif

						</ul>
					</li>
					
					@endif


					@if(auth()->user()->can('Users'))
					<li class="slide">
						<a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5s-3 1.34-3 3 1.34 3 3 3zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm8 0c-.33 0-.66.02-1 .05 2.33 1.02 4 2.58 4 3.95v2h4v-2c0-2.66-5.33-4-8-4z"/>
							</svg>
							<span class="side-menu__label"> {{ trans('template/common.users') }} </span>
							<i class="angle fe fe-chevron-down"></i>

						</a>
												
						<ul class="slide-menu">
							@if(auth()->user()->can('Users'))
								<li><a class="slide-item" href="{{ route('users.index') }}"> {{ trans('template/common.users_list') }} </a></li>
							@endif
							@if(auth()->user()->can('Roles'))
								<li><a class="slide-item" href="{{ route('roles.index') }}"> {{ trans('template/common.roles') }}  </a></li>
							@endif
						</ul>
					</li>
					@endif

					@if(auth()->user()->can('Internal Tables'))
					<li class="slide">
						<a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
							<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="currentColor">
								<path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5s-3 1.34-3 3 1.34 3 3 3zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm8 0c-.33 0-.66.02-1 .05 2.33 1.02 4 2.58 4 3.95v2h4v-2c0-2.66-5.33-4-8-4z"/>
							</svg>
							<span class="side-menu__label"> {{ trans('template/common.internal_tables') }} </span>
							<i class="angle fe fe-chevron-down"></i>

						</a>
												
						<ul class="slide-menu">
							@if(auth()->user()->can('Igama'))
							<li><a class="slide-item" href="{{ route('residences.index') }}"> {{ trans('template/common.residences') }} </a></li>
							@endif
							@if(auth()->user()->can('Postions'))
								<li><a class="slide-item" href="{{ route('postions.index') }}"> {{ trans('template/common.postions') }} </a></li>
							@endif
							@if(auth()->user()->can('How Know Us'))
								<li><a class="slide-item" href="{{ route('adsgates.index') }}"> {{ trans('template/common.adsgates') }}  </a></li>
							@endif
						</ul>
					</li>
					@endif


					


				</ul>
			</div>
		</aside>
<!-- main-sidebar -->
