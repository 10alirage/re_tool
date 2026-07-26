<!-- footer section -->
<?php 
  $footer = 'Copyright '.date('Y'). '  by <a href="#" target="_blank">ReTool</a>';
 ?>
<footer class="bg-primary">
	<center><h5><?php echo $footer; ?></h5></center>
</footer>
<!-- /footer section -->
</div>
<!-- /wrapper -->
<script src="assets/js/jquery-1.11.1.min.js"></script>
<script src="assets/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/js/owl.carousel.js"></script>
<script src="assets/js/jquery.easy-autocomplete.min.js"></script>
<script src="assets/js/jquery-validation-v1.19.2.min.js" type="text/javascript"></script>
<script src="assets/js/dropzone.js" type="text/javascript"></script>
<script src="assets/js/action.js" type="text/javascript"></script>
<script src="assets/js/main.js" type="text/javascript"></script>

<script type="text/javascript">
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#showimg').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }



	$(document).ready( function() {
    $('#myCarousel').carousel({
    	interval:   4000
	});
	
	var clickEvent = false;
	$('#myCarousel').on('click', '.nav a', function() {
			clickEvent = true;
			$('.nav li').removeClass('active');
			$(this).parent().addClass('active');		
	}).on('slid.bs.carousel', function(e) {
		if(!clickEvent) {
			var count = $('.nav').children().length -1;
			var current = $('.nav li.active');
			current.removeClass('active').next().addClass('active');
			var id = parseInt(current.data('slide-to'));
			if(count == id) {
				$('.nav li').first().addClass('active');	
			}
		}
		clickEvent = false;
	});
});
</script>
<!-- swiper slider -->
  <!-- Swiper JS -->
  <script src="assets/js/swiper.min.js"></script>

  <!-- Initialize Swiper -->
  <script>
    var swiper = new Swiper('.swiper-container', {
      slidesPerView: 4,
      spaceBetween: 20,
      pagination: {
        el: '.swiper-pagination',
        clickable: true
      }
    });
  </script>

<!-- end swiper slider -->
