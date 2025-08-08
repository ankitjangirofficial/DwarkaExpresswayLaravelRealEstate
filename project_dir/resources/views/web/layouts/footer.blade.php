<?PHP $admin_info = Helper::get_admin_info(); ?>
<!-- Footer Start -->
<section class="pt-5 bg-black">
	<div class="container border-bottom border-dark">
		<div class="row">
			<div class="col-12 col-lg-5 pb-4 pb-lg-0">
				<h3 class="footer-heading">About Us</h3>
				<p class="para theme-light-text-color">{!! $admin_info->about !!}</p>
			</div>
			<div class="col-12 col-lg-3 pb-4 pb-lg-0">
				<h3 class="footer-heading">Our Projects</h3>
				<p class="para theme-light-text-color">
					<a href="{{URL::to('project-list')}}">All Projects</a><br>
					<a href="{{URL::to('project-list?cat=residential')}}">Residential Projects</a><br>
					<a href="{{URL::to('project-list?cat=commercial')}}">Commercial Projets</a><br>
					<a href="{{URL::to('project-list?cat=investment')}}">Investment Projets</a><br>
				</p>
			</div>
			<div class="col-12 col-lg-4 pb-4 pb-lg-0">
				<h3 class="footer-heading">Contact Info</h3>
				<ul class="list-unstyled footer-contact-list">
					<li class="mb-3"><i class="fa fa-map-marker mr-2" aria-hidden="true"></i> {!! nl2br($admin_info->company_address) !!}</li>
					<li class="mb-3"><i class="fa fa-phone mr-2" aria-hidden="true"></i> <a href="tel:+91-{{$admin_info->mobile}}">+91-{{$admin_info->mobile}}</a></li>
					<li><i class="fa fa-envelope-o mr-2" aria-hidden="true"></i> <a href="mailto:{{$admin_info->email}}">{{$admin_info->email}}</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="container py-2 para theme-light-text-color text-center">Copyright &copy; 2023, <b>Dwarka Expressway</b>. All Rights Reserved.</div>
</section>
<!-- Footer End -->