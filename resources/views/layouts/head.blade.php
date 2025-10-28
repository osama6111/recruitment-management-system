<!-- Title -->
<title>  - Recruitment Company </title>

<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
<!---Internal Owl Carousel css-->
<link href="{{URL::asset('assets/plugins/owl-carousel/owl.carousel.css')}}" rel="stylesheet">
<!--Internal   Notify -->
<link href="{{URL::asset('assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
<!---Internal  Multislider css-->
<link href="{{URL::asset('assets/plugins/multislider/multislider.css')}}" rel="stylesheet">


<!-- Favicon -->
<link rel="icon" href="{{URL::asset('assets/img/brand/taayen.JFIF')}}" type="image/x-icon"/>
<!-- Icons css -->
<link href="{{URL::asset('assets/css/icons.css')}}" rel="stylesheet">
<!--  Custom Scroll bar-->
<link href="{{URL::asset('assets/plugins/mscrollbar/jquery.mCustomScrollbar.css')}}" rel="stylesheet"/>
<!--  Sidebar css -->
<link href="{{URL::asset('assets/plugins/sidebar/sidebar.css')}}" rel="stylesheet">
<!-- Sidemenu css -->
@if(app()->getLocale() == 'ar')
<link rel="stylesheet" href="{{URL::asset('assets/css-rtl/sidemenu.css')}}">
@else
<link rel="stylesheet" href="{{URL::asset('assets/css/sidemenu.css')}}">
@endif
@yield('css')
<!--- Style css -->
@if(app()->getLocale() == 'ar')
<link href="{{URL::asset('assets/css-rtl/style.css')}}" rel="stylesheet">
@else
<link href="{{URL::asset('assets/css/style.css')}}" rel="stylesheet">
@endif

@if(app()->getLocale() == 'ar')
<link href="{{URL::asset('assets/css-rtl/style-dark.css')}}" rel="stylesheet">
@else
<link href="{{URL::asset('assets/css/style-dark.css')}}" rel="stylesheet">
@endif

@if(app()->getLocale() == 'ar')
<link href="{{URL::asset('assets/css-rtl/style-dark.css')}}" rel="stylesheet">
@else
<link href="{{URL::asset('assets/css/style-dark.css')}}" rel="stylesheet">
@endif

@if(app()->getLocale() == 'ar')
<link href="{{URL::asset('assets/css-rtl/skin-modes.css')}}" rel="stylesheet">
@else
<link href="{{URL::asset('assets/css/skin-modes.css')}}" rel="stylesheet">
@endif
<!--- Dark-mode css -->
<!---Skinmodes css-->


