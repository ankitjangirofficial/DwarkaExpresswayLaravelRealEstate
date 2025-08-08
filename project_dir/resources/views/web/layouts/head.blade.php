<meta name="csrf-token" content="{{ csrf_token() }}" />
<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<!-- Owl -->
<link rel="stylesheet" href="{{asset('front/css/owl/owl.carousel.min.css')}}">
<link rel="stylesheet" href="{{asset('front/css/owl/owl.theme.default.min.css')}}">

<!-- Custom CSS -->
<link rel="stylesheet" href="{{asset('front/css/style.css')}}">
<link rel="stylesheet" href="{{asset('front/css/media.css')}}">

<!--FAV Icon-->
<link rel="shortcut icon" type="image/x-icon" href="{{asset('admin_image/image')}}/{{Helper::get_admin_info()->fav_icon}}">