@extends('web.layouts.app')
@section('head')
<?PHP 
$cms_contact_section = $cms->where('subtype','contact_section')->first();
?>
    <title>{{$project->title}}</title>
    <meta property="og:type" content="website" />
    <meta property="og:image" content="" />
    <meta property="og:locale" content="en_us" />
    
    <link rel="canonical" href="{{Request::fullUrl()}}">
@endsection
@section('content')

<!-- Property Content Start -->
<section class="py-5 border-top bg-light">
	<div class="container">
		<div class="row">
			<div class="col-12 col-lg-8">
				<!-- Image Carousel -->
				<div id="custCarousel" class="carousel slide" data-ride="carousel" align="center">
					<!-- slides -->
					<div class="carousel-inner">
					@foreach($project->image as $key => $vs)
					  <div class="carousel-item @if($key==0){{'active'}}@endif">
						<img src="{{asset('images/project/'.$vs->image)}}" alt="{{$project->title}}">
					  </div>
					@endforeach
					</div>
			
					<!-- Left right -->
					<a class="carousel-control-prev" href="#custCarousel" data-slide="prev">
					  <span class="carousel-control-prev-icon"></span>
					</a>
					<a class="carousel-control-next" href="#custCarousel" data-slide="next">
					  <span class="carousel-control-next-icon"></span>
					</a>
			
					<!-- Thumbnails -->
					<ol class="carousel-indicators list-inline">
					@foreach($project->image as $key => $vs)
					  <li class="list-inline-item @if($key==0){{'active'}}@endif">
						<a id="carousel-selector-0" class="selected" data-slide-to="0" data-target="#custCarousel">
						  <img src="{{asset('images/project/thumb/'.$vs->thumb)}}" class="img-fluid">
						</a>
					  </li>
					@endforeach
					 </ol>
				</div>

				<!-- Property Details Start -->
				<h2 class="heading-detail pt-5 mt-5">{{$project->title}}</h2>
				<p class="para theme-light-text-color"><i class="fa fa-map-marker" aria-hidden="true"></i> {{$project->location->name}}</p>

				<div class="property-deatails-wrap p-3 mb-4">
					<h4 class="sub-heading-detail">Property Details</h4>
					<p class="para theme-light-text-color">{!! nl2br($project->short_description) !!}</p>
					<div class="row px-3">
					@foreach($project->detail as $vs)
						<div class="col-md-6 border">
							<p class="para theme-light-text-color m-2"><span class="colored-text">{{$vs->name}}:</span> {{$vs->value}}</p>
						</div>
					@endforeach
					</div>
				</div>
				<!-- Property Details End -->

				<!-- Top Amenities Start -->
				<div class="property-deatails-wrap p-3 mb-4">
					<h4 class="sub-heading-detail mb-3">Top Amenities</h4>
					<div class="row px-3">
					@foreach($project->amenitie as $vs)
						<div class="col-md-4 border">
							<p class="para theme-light-text-color m-2"><img src="{{asset('images/project/icon/'.$vs->icon)}}" width="25px" alt="{{$vs->value}}"> {{$vs->value}}</p>
						</div>
					@endforeach
					</div>
				</div>
				<!-- Top Amenities End -->

				<!-- Location Advantages of Property Name Start -->
				<div class="property-deatails-wrap p-3 mb-4">
					<h4 class="sub-heading-detail mb-3">Location Advantages of Property Name</h4>
					<div>
					@foreach($project->advantage as $vs)
						<p class="para theme-light-text-color m-2 d-flex"><span class="detail-icon-arrow d-flex mr-3"><i class="fa fa-arrow-right m-auto text-white" aria-hidden="true"></i></span> <span class="my-auto">{{$vs->value}}</span></p>
					@endforeach
					</div>
					<div class="position-relative map-img mt-4">
						<img src="{{asset('images/project/'.$project->location_image)}}" width="100%" alt="Location">
						<a href="{{$project->location_url}}" target="_blank">Get Direction <i class="fa fa-arrow-right ml-1" aria-hidden="true"></i></a>
					</div>
				</div>
				<!-- Location Advantages of Property Name End -->
				
				<!-- Key Features Start -->
				<div class="property-deatails-wrap p-3 mb-4">
					<h4 class="sub-heading-detail mb-3">Key Features</h4>
					<div>
					@foreach($project->advantage as $vs)
						<p class="para theme-light-text-color m-2 d-flex"><span class="detail-icon-arrow d-flex mr-3"><i class="fa fa-arrow-right m-auto text-white" aria-hidden="true"></i></span> <span class="my-auto">{{$vs->value}}</span></p>
					@endforeach
					</div>
				</div>
				<!-- Key Features End -->

				<!-- Property Details Start -->
				<div class="property-deatails-wrap p-3 mb-4">
					<h4 class="sub-heading-detail">Property Details</h4>
					<p class="para theme-light-text-color">{!! $project->description !!}</p>
				</div>
				<!-- Property Details End -->
			</div>
			<div class="col-12 col-lg-4">
				<div class="px-1 pb-1 pt-0">
					<div class="filter-wrap mb-4">
						<h5 class="filter-heading">Schedule a Visit</h5>
						@if(Session::get('success_message'))
						<div class="alert alert-success">
							<strong>Success!</strong> {{Session::get('success_message')}}
						</div>
						@endif
						@if(Session::get('error_message'))
						<div class="alert alert-danger">
							<strong>Error!</strong> {{Session::get('error_message')}}
						</div>
						@endif
						<form action="{{URL::to('submitForm/'.$project->id)}}" method="POST" class="px-3 pb-3">
						@csrf
							<div class="form-group">
								<label for="youare" class="form-label-custom">You Are</label>
								<select class="form-control custom-text-box-form" name="identity" id="youare" required>
								  <option value="Individual">Individual</option>
								  <option value="Dealer">Dealer</option>
								</select>
							</div>
							<div class="form-group">
								<label for="reason" class="form-label-custom">Reason to Buy </label>
								<select class="form-control custom-text-box-form" id="reason" name="subject" required>
								  <option value="Investment">Investment</option>
								  <option value="Self Use">Self Use</option>
								</select>
							</div>
							<div class="form-group">
								<label for="visit_date" class="form-label-custom">Visit Date</label>
								<input type="date" id="visit_date" name="visit_date" placeholder="dd-mm-yyyy" class="form-control custom-text-box-form" onfocus="(this.type='date')" required>
							</div>
							<div class="form-group">
								<label for="name" class="form-label-custom">Your Name</label>
								<input type="text" name="name" id="name" class="form-control custom-text-box-form" placeholder="Name" required>
							</div>
							<div class="form-group">
								<label for="mobile" class="form-label-custom">Your Mobile Number</label>
								<input type="tel" name="phone" id="mobile" class="form-control custom-text-box-form" placeholder="Mobile Number" required>
							</div>
							<div class="form-group">
								<label for="email" class="form-label-custom">Your Email Address</label>
								<input type="email" name="email" id="email" class="form-control custom-text-box-form" placeholder="Email Address" required>
							</div>
							<div class="form-group">
								<label for="message" class="form-label-custom">Your Message</label>
								<textarea name="message" id="message" cols="30" rows="" class="form-control custom-text-box-form" placeholder="Message"></textarea>
							</div>
							<div class="custom-control custom-radio mb-3">
								<input type="radio" name="agree_status" id="agree" value="1" class="custom-control-input" required>
								<label class="custom-control-label form-terms" for="agree">I agree to be contacted by Realone Assets and others for similar properties or related services via WhatsApp, phone, sms, e-mail etc.</label>
							</div>
							<div class="custom-control custom-radio">
								<input type="radio" name="loan_status" value="1" id="homeloan" class="custom-control-input" required>
								<label class="custom-control-label form-terms mb-0 pt-1" for="homeloan">Interested in Home Loan (Optional)</label>
							</div>
							<button class="button mt-4">Submit Now</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Property Content End -->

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

<!-- FAQs Start -->
<section class="py-5">
	<div class="container">
		<h2 class="heading text-center">FAQs</h2>
		<div class="row">
			<div class="col-12 col-lg-2 d-none d-lg-block"></div>
			<div class="col-12 col-lg-8">
			  <div class="faq-main">
			  @forelse($faq as $vs)
				<div class="faq-item">
				  <div class="faq-label">{{$vs->name}}<i></i></div>
				  <div class="faq-cont">
					<p class="para">{!! $vs->description !!}</p>
				  </div>
				</div>
				@empty
				No Data Found!
				@endforelse
			  </div>
			</div>
			<div class="col-12 col-lg-2 d-none d-lg-block"></div>
		</div>
	</div>
</section>
<!-- FAQs Emd -->

<!-- Related Property Start -->
<section class="py-5 bg-light">
	<div class="container">
		<h2 class="heading text-center">Related Property</h2>
		<div class="row">
			<div class="col-md-3"></div>
			<div class="col-md-6"><p class="para text-center theme-light-text-color">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto, voluptates. Iusto magni quo quos voluptates dicta necessitatibus, tempore odio nobis vel saepe eum.</p></div>
			<div class="col-md-3"></div>
		</div>
		<div class="owl-carousel owl-theme mt-4" id="relp">
			@forelse($related as $vs)
			<div class="item p-3">
				<div class="property-list-box position-relative">
					<h5 class="price">${{$vs->price}}</h5>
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
			No Data Found!
			@endforelse

		</div>
	</div>
</section>
<!-- Related Property End -->

@endsection