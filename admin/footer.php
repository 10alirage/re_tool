<script src="js/jquery_v1.11.1.js"></script>
<script src="js/bootstrap.min.js" type="text/javascript"></script>
<script src="js/jquery-validation-v1.19.2.min.js"></script>
<script src="js/select2.min.js"></script>
<script src="js/action.js"></script>
<script type="text/javascript">
    $('.select2').select2();
	$(document).on("click",".sidebar-toggle",function(){
    $(".wrapper").toggleClass("toggled");
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $(input).next('#image').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

</script>
</body>
</html>