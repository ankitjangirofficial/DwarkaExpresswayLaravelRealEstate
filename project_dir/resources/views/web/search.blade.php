@extends('web.layouts.app')
@section('head')
<?PHP 
?>
    <title>Search For {{Request::get('q')}}</title>
    <meta property="og:type" content="website" />
    <meta property="og:image" content="" />
    <meta property="og:locale" content="en_us" />
    
    <link rel="canonical" href="{{Request::fullUrl()}}">
@endsection
@section('content')
<!-- Page Title Start -->
<section class="py-5 bg-black">
	<div class="container">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-8">
				<form action="{{URL::to('search')}}" method="GET" class="search-form mb-2">
					<div class="form-group mb-0 position-relative">
						<input type="text" class="form-control search-text-box" name="q" value="{{Request::get('q')}}" id="searchtext" placeholder="Type your property name...">
						<button type="submit" class="search-button"><i class="fa fa-search" aria-hidden="true"></i></button>
					</div>
				</form>
				<p class="para text-white mb-0 text-center">Search for: <b>{{Request::get('q')}}</b></p>
			</div>
			<div class="col-md-2"></div>
		</div>
	</div>
</section>
<!-- Page Title End -->

<!-- List Start -->
<section class="py-5 bg-light">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="row">
					@forelse($project as $vs)
					<div class="col-12 col-lg-4 col-md-6 mb-4">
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
				{{$project->withQueryString()->links('pagination::bootstrap-4')}}
			</div>
		</div>
	</div>
</section>
<!-- List End -->
@endsection