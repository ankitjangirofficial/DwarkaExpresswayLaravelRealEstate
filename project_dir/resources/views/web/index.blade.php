@extends('web.layouts.app')
@section('head')
<?PHP 
    $admin_info = Helper::get_admin_info();
    $home_meta = $cms->whereNull('subtype')->first();
    $cms_promo_section = $cms->where('subtype','promo_section')->first();
    $cms_upcoming_project_section = $cms->where('subtype','upcoming_project_section')->first();
    $cms_upcoming_commercial_project = $cms->where('subtype','upcoming_commercial_project')->first();
    $cms_investment_project = $cms->where('subtype','investment_project')->first();
    $cms_contact_section = $cms->where('subtype','contact_section')->first();
    $cms_explore_section = $cms->where('subtype','explore_section')->first();
    $cms_partner_section = $cms->where('subtype','partner_section')->first();
    $cms_testimonial_section = $cms->where('subtype','testimonial_section')->first();
?>
    <title>{{$home_meta->title}}</title>
    <meta name="description" content="{{$home_meta->description}}">
    <meta name="keywords" content="{{$home_meta->keyword}}">
    <meta property="og:title" content="{{$home_meta->title}}">
    <meta property="og:url" content="{{Request::fullUrl()}}" />
    <meta property="og:site_name" content="{{$admin_info->site_name}}" />
    <meta property="og:description" content="{{$home_meta->description}}" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="" />
    <meta property="og:locale" content="en_us" />
    
    <link rel="canonical" href="{{Request::fullUrl()}}">
@endsection
@section('content')
<!-- Hero Section Start -->
<section class="hero-section d-flex" style="background-image: url('{{asset('images/cms/'.$cms_promo_section->image)}}');">
	<div class="container my-auto">
		<h1 class="hero-heading mb-4">{{$cms_promo_section->title}}</h1>
		<p class="para text-white text-center">{{$cms_promo_section->subtitle}}</p>
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-8">
				<form action="{{URL::to('search')}}" method="GET" class="search-form mb-2">
					<div class="form-group mb-0 position-relative">
						<input type="text" class="form-control search-text-box" name="q" id="searchtext" placeholder="Type your property name...">
						<button type="submit" class="search-button"><i class="fa fa-search" aria-hidden="true"></i></button>
					</div>
				</form>
			</div>
			<div class="col-md-2"></div>
		</div>
	</div>
</section>
<!-- Hero Section End -->

<!-- Upcoming Residential Projects Start -->
<section class="py-5">
	<div class="container">
		<h2 class="heading text-center">{{$cms_upcoming_project_section->title}}</h2>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6"><p class="para text-center theme-light-text-color">{{$cms_upcoming_project_section->subtitle}}</p></div>
			<div class="col-md-3"></div>
		</div>
		<div class="owl-carousel owl-theme mt-4" id="urp">
			@forelse($project->where('cat_id',4) as $vs)
			<div class="item p-3">
				<div class="property-list-box position-relative">
					<h5 class="price">{{$vs->price}}</h5>
					<img src="{{asset('images/project/thumb/'.$vs->first_image->thumb)}}" class="w-100" alt="{{$vs->title}}">
					<div class="p-3 border-bottom">
						<a href="{{URL::to('project/'.$vs->slug)}}"><h4 class="property-list-heading">{{$vs->title}}</h4></a>
						<div class="row mt-3">
							<div class="col-4">
								<i class="fa fa-bed small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->bed}} Bed</span>
							</div>
							<div class="col-4">
								<i class="fa fa-bath small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->bath}} Bath</span>
							</div>
							<div class="col-4">
								<i class="fa fa-arrows small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->area}} sqft</span>
							</div>
						</div>
					</div>
					<div class="py-2 px-3">
						<div class="row">
							<div class="col-8 d-flex">
								<div class="my-auto"><i class="fa fa-map-marker" aria-hidden="true"></i><span class="ml-2 theme-light-text-color location-name"> {{$vs->location->name}}</span></div>
							</div>
							<div class="col-4 d-flex justify-content-end">
								<a href="{{URL::to('project/'.$vs->slug)}}" class="d-flex arrow-button"><i class="fa fa-arrow-right m-auto" aria-hidden="true"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			@empty
			@endforelse

		</div>
	</div>
</section>
<!-- Upcoming Residential Projects End -->

<!-- Upcoming Comercial Projets Start -->
<section class="py-5 bg-light">
	<div class="container">
		<h2 class="heading text-center">{{$cms_upcoming_commercial_project->title}}</h2>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6"><p class="para text-center theme-light-text-color">{{$cms_upcoming_commercial_project->subtitle}}</p></div>
			<div class="col-md-3"></div>
		</div>
		<div class="owl-carousel owl-theme mt-4" id="ucp">
			@forelse($project->where('cat_id',5) as $vs)
			<div class="item p-3">
				<div class="property-list-box position-relative">
					<h5 class="price">{{$vs->price}}</h5>
					<img src="{{asset('images/project/thumb/'.$vs->first_image->thumb)}}" class="w-100" alt="{{$vs->title}}">
					<div class="p-3 border-bottom">
						<a href="{{URL::to('project/'.$vs->slug)}}"><h4 class="property-list-heading">{{$vs->title}}</h4></a>
						<div class="row mt-3">
							<div class="col-4">
								<i class="fa fa-bed small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->bed}} Bed</span>
							</div>
							<div class="col-4">
								<i class="fa fa-bath small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->bath}} Bath</span>
							</div>
							<div class="col-4">
								<i class="fa fa-arrows small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->area}} sqft</span>
							</div>
						</div>
					</div>
					<div class="py-2 px-3">
						<div class="row">
							<div class="col-8 d-flex">
								<div class="my-auto"><i class="fa fa-map-marker" aria-hidden="true"></i><span class="ml-2 theme-light-text-color location-name"> {{$vs->location->name}}</span></div>
							</div>
							<div class="col-4 d-flex justify-content-end">
								<a href="{{URL::to('project/'.$vs->slug)}}" class="d-flex arrow-button"><i class="fa fa-arrow-right m-auto" aria-hidden="true"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			@empty
			@endforelse

		</div>
	</div>
</section>
<!-- Upcoming Comercial Projets End -->

<!-- Investment Projets Start -->
<section class="py-5">
	<div class="container">
		<h2 class="heading text-center">{{$cms_investment_project->title}}</h2>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6"><p class="para text-center theme-light-text-color">{{$cms_investment_project->subtitle}}</p></div>
			<div class="col-md-3"></div>
		</div>
		<div class="owl-carousel owl-theme mt-4" id="ip">
			@forelse($project->where('cat_id',6) as $vs)
			<div class="item p-3">
				<div class="property-list-box position-relative">
					<h5 class="price">{{$vs->price}}</h5>
					<img src="{{asset('images/project/thumb/'.$vs->first_image->thumb)}}" class="w-100" alt="{{$vs->title}}">
					<div class="p-3 border-bottom">
						<a href="{{URL::to('project/'.$vs->slug)}}"><h4 class="property-list-heading">{{$vs->title}}</h4></a>
						<div class="row mt-3">
							<div class="col-4">
								<i class="fa fa-bed small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->bed}} Bed</span>
							</div>
							<div class="col-4">
								<i class="fa fa-bath small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->bath}} Bath</span>
							</div>
							<div class="col-4">
								<i class="fa fa-arrows small" aria-hidden="true"></i><span class="small ml-2 theme-light-text-color"> {{$vs->area}} sqft</span>
							</div>
						</div>
					</div>
					<div class="py-2 px-3">
						<div class="row">
							<div class="col-8 d-flex">
								<div class="my-auto"><i class="fa fa-map-marker" aria-hidden="true"></i><span class="ml-2 theme-light-text-color location-name"> {{$vs->location->name}}</span></div>
							</div>
							<div class="col-4 d-flex justify-content-end">
								<a href="{{URL::to('project/'.$vs->slug)}}" class="d-flex arrow-button"><i class="fa fa-arrow-right m-auto" aria-hidden="true"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			@empty
			@endforelse

		</div>
	</div>
</section>
<!-- Investment Projets End -->

<!-- CTA Start -->
<section class="cta-bg" style="background-image: linear-gradient(45deg,rgba(0,0,0, 0),rgba(0,0,0, 0)), url('{{asset('images/cms/'.$cms_contact_section->image)}}');">
	<div class="container">
	  <div class="row">
		<div class="col-md-2"></div>
		<div class="col-md-8">
			<h2 class="cta-heading text-center">{{$cms_contact_section->title}}</h2>
			<div class="text-center mt-5">
				<a class="button mt-2">Contact Us Now</a>
			</div>
		</div>
		<div class="col-md-2"></div>
	  </div>
	</div>
</section>
<!-- CTA End -->

<!-- Explore More Start -->
<section class="py-5 bg-light">
	<div class="container">
		<h2 class="heading text-center">{{$cms_explore_section->title}}</h2>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6"><p class="para text-center theme-light-text-color">{{$cms_explore_section->subtitle}}</p></div>
			<div class="col-md-3"></div>
		</div>
		<div class="row">
			@forelse($location as $vs)
			<div class="col-12 col-lg-3 col-md-4 mb-4">
				<div class="explore-more-box position-relative">
					<a href="{{URL::to('project-list?location='.$vs->slug)}}">
						<img src="{{asset('images/location/'.$vs->icon)}}" class="w-100" alt="">
						<div class="explore-more-inner-content-box p-3">
							<div class="row">
								<div class="col-8 d-flex">
									<h5 class="property-list-heading my-auto text-white mb-0">{{$vs->name}}</h5>
								</div>
								<div class="col-4 d-flex">
									<span class="ml-auto my-auto explore-more-arrow-button d-flex"><i class="fa fa-arrow-right m-auto" aria-hidden="true"></i></span>
								</div>
							</div>
						</div>
					</a>
				</div>
			</div>
			@empty
			@endforelse
		</div>
		<div class="text-center mt-4">
			<a href="{{URL::to('project-list')}}" class="buttonalt mt-2">Load More</a>
		</div>
	</div>
</section>
<!-- Explore More End -->

<!-- Our Truest Partners Start -->
<section class="py-5">
	<div class="container">
		<h2 class="heading text-center">{{$cms_partner_section->title}}</h2>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6"><p class="para text-center theme-light-text-color">{{$cms_partner_section->subtitle}}</p></div>
			<div class="col-md-3"></div>
		</div>
		<div class="owl-carousel owl-theme mt-4" id="tp">
			@forelse($partner as $vs)
			<div class="item p-3">
				<img src="{{asset('partner_image/'.$vs->image)}}" class="partner" alt="{{$vs->title}}">
			</div>
			@empty
			@endforelse
		</div>
	</div>
</section>
<!-- Our Truest Partners End -->

<!-- Testimonials Start -->
<section class="bg-light">
	<div class="container py-5">
		<div class="text-center">
			<h2 class="heading">{{$cms_testimonial_section->title}}</h2>
		</div>
		<!-- Carousel Start -->
		<div class="owl-carousel owl-theme" id="testimonial">
			@forelse($testimonial as $vs)
			<div class="item">
				<div class="card featured-category-item m-3 testimonial">
					<div>
					<p class="text-para mb-0 p-2 p-lg-5 p-md-3">{{$vs->discription}}</p>
						<div class="button-course border-top px-2 px-lg-5 px-md-3 py-2">
							<div class="d-flex flex-row">
								<div class="mr-3">
								<img src="{{asset('images/testimonial/'.$vs->image)}}" class="testimonial-img" alt="{{$vs->name}}'s Logo">
								</div>
								<div class="d-flex flex-column">
									<div class="my-auto">
										<h3 class="sub-heading mb-0">{{$vs->name}}</h3>
										<p class="testimonial-designation mb-0">{{$vs->designation}}</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			@empty
			@endforelse
		</div>
		<!-- Carousel End -->
	</div>
</section>
<!-- Testimonials End -->
@endsection