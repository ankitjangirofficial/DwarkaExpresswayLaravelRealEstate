<!-- Font Awesome -->   
<script src="https://kit.fontawesome.com/b1239e8eb1.js" crossorigin="anonymous"></script>

<!-- Owl -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="{{asset('front/js/owl/owl.carousel.min.js')}}"></script>

<!-- Custom CSS -->
<script>
	// Mobile Nav
  function openNav() {
		document.getElementById("mySidenav").style.width = "100%";
	}
	function closeNav() {
		document.getElementById("mySidenav").style.width = "0";
	}

	// Upcoming Residential Project
	$('#urp').owlCarousel({
		loop:true,
		margin:30,
		autoplay:true,
		nav:false,
		dots:true,
		responsive:{
			0:{
				items:1
			},
			600:{
				items:2
			},
			1000:{
				items:3
			}
		}
	});

	// Upcoming Comercial Project
	$('#ucp').owlCarousel({
		loop:true,
		margin:30,
		autoplay:true,
		nav:false,
		dots:true,
		responsive:{
			0:{
				items:1
			},
			600:{
				items:2
			},
			1000:{
				items:3
			}
		}
	});

	// Investment Project
	$('#ip').owlCarousel({
		loop:true,
		margin:30,
		autoplay:true,
		nav:false,
		dots:true,
		responsive:{
			0:{
				items:1
			},
			600:{
				items:2
			},
			1000:{
				items:3
			}
		}
	});

	// Trusted Partner
	$('#tp').owlCarousel({
		loop:true,
		margin:30,
		autoplay:true,
		nav:false,
		dots:true,
		responsive:{
			0:{
				items:1
			},
			600:{
				items:2
			},
			1000:{
				items:4
			}
		}
	});

	// Testimonials
	$('#testimonial').owlCarousel({
		loop:true,
		margin:10,
		nav:false,
		dots:true,
		autoplay:true,
		responsive:{
			0:{
				items:1
			},
			600:{
				items:1
			},
			1000:{
				items:2
			}
		}
	});
	
	  // Mobile Nav
      function openNav() {
            document.getElementById("mySidenav").style.width = "100%";
        }
        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
        }

        // FAQ
        let items = document.querySelectorAll(".faq-main .faq-item");
        items.forEach(function (t) {
            t.addEventListener("click", function (e) {
            items.forEach(function (e) {
                e !== t || e.classList.contains("faq-item-show")
                ? e.classList.remove("faq-item-show")
                : e.classList.add("faq-item-show");
            });
            });
        });

        // Related Property
        $('#relp').owlCarousel({
            loop:true,
            margin:30,
            autoplay:true,
            nav:false,
            dots:true,
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:2
                },
                1000:{
                    items:3
                }
            }
        });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>