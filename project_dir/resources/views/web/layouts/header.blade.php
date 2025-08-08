<?PHP $admin_info = Helper::get_admin_info(); ?>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
  @if(Session::has('success_message'))
  	swal("Success!", "{{ session('success_message') }}", "success");
  @endif

  @if(Session::has('error_message'))
  	swal("Error!", "{{ session('error_message') }}", "error");
  @endif

  @if(Session::has('info_message'))
  	swal("Info!", "{{ session('info_message') }}", "info");
  @endif

  @if(Session::has('warning_message'))
  	swal("Warning!", "{{ session('warning_message') }}", "warning");
  @endif
</script>


<!-- Header Start -->
<header>
	<!-- Main Header Start -->
	<div class="desktop-header" id="header">
		<div class="container">
			<nav class="navbar navbar-expand-lg navbar-light">
				<a class="navbar-brand  animate__animated animate__fadeIn animate__delay-2s" href="{{URL::to('/')}}"><img src="{{asset('admin_image/image/'.$admin_info->site_logo)}}" alt="LOGO"></a>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				  <span class="navbar-toggler-icon"></span>
				</button>
			  
				<div class="collapse navbar-collapse" id="navbarSupportedContent">
				  <ul class="navbar-nav ml-auto  animate__animated animate__fadeIn animate__delay-2s">
					<li class="nav-item">
					  <a class="nav-link" href="{{URL::to('/')}}">Home</a>
					</li>
					<li class="nav-item">
					  <a class="nav-link" href="{{URL::to('project-list?cat=residential')}}">Residential</a>
					</li>
					<li class="nav-item">
					  <a class="nav-link" href="{{URL::to('project-list?cat=commercial')}}">Commercial</a>
					</li>
					<li class="nav-item">
					  <a class="nav-link" href="{{URL::to('project-list?cat=investment')}}">Investment</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="{{URL::to('project-list')}}">All Projects</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#">Contact Us</a>
					</li>
				  </ul>
				</div>
			</nav>
		</div>
	</div>
	<!-- Main Header End -->

	<!-- Mobile Header Start -->
	<header id="mobileheader" class="animate__animated animate__fadeIn animate__delay-2s">
		<div class="container py-2">
			<div class="row">
				<div class="col-6 position-relative"><a href="{{URL::to('/')}}"><img src="{{asset('admin_image/image/'.$admin_info->site_logo)}}" class="logo" alt=""></a></div>
				<div class="col-6 text-right mobile-navbar d-flex">
					<span onclick="openNav()" class="mobile-navbar-icon my-auto ml-auto"><i class="fa fa-bars" aria-hidden="true"></i></span>
					<div id="mySidenav" class="sidenav">
						<a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
						<ul class="navbar-nav mr-auto p-3">
							<img src="image/LogoPNG.png" class="mobile-logo-navbar mb-3" alt="">
							<li class="nav-item text-left">
								<a class="nav-link" href="{{URL::to('/')}}">Home</a>
							</li>
							<li class="nav-item text-left">
								<a class="nav-link" href="{{URL::to('project-list?cat=residential')}}">Residential</a>
							</li>
							<li class="nav-item text-left">
								<a class="nav-link" href="{{URL::to('project-list?cat=commercial')}}">Commercial</a>
							</li>
							<li class="nav-item text-left">
								<a class="nav-link" href="{{URL::to('project-list?cat=investment')}}">Investment</a>
							</li>
							<li class="nav-item text-left">
								<a class="nav-link" href="{{URL::to('project-list')}}">All Projects</a>
							</li>
							<li class="nav-item text-left">
								<a class="nav-link" href="#">Contact Us</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- Mobile Header End -->  
</header>
<!-- Header End -->