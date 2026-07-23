$(document).ready(function(){
	
	// banner slider
	$('.banner-carousel').owlCarousel({
	    loop:true,
	    margin:0,
	    dots:false,
	    nav:true,
	    mouseDrag:true,
	    autoplay:true,
	    responsive:{
	        0:{
	            items:1
	        },
	        600:{
	            items:1
	        },
	        1000:{
	            items:1
	        }
	    }
	});

	$('.category-carousel').owlCarousel({
	    loop:false,
	    margin:40,
	    dots:false,
	    nav:true,
	    mouseDrag:true,
	    autoplay:true,
	    responsive:{
	        0:{
	            items:1
	        },
	        600:{
	            items:3
	        },
	        1000:{
	            items:5
	        }
	    }
	});



	

});