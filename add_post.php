<?php
    if (! session_id()) { session_start(); }
    if (! isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
        header("Location: index.php");
        exit;
    }
    if (! file_exists('admin/php_files/config.php')) {
        header('Location: install/');
        die();
    }
    include 'admin/php_files/config.php';                        // db connection
    $title = $DB->single('SELECT site_title FROM tbl_settings'); // fetch title
    $uid = $_SESSION['uid'];

    // Check verification status
    $user_is_verified = $DB->single('SELECT is_verified FROM tbl_ui_login WHERE id=:uid', ['uid' => $uid]);
    if (intval($user_is_verified) != 1) {
        header("Location: subscribe.php");
        exit;
    }

    // STRICT SUBSCRIPTION CHECK: Must have active non-expired subscription (expiry_date >= NOW())
    $active_sub_count = $DB->single("SELECT COUNT(*) FROM tbl_subscriptions WHERE user_id = :uid AND status = 'active' AND expiry_date >= NOW()", ['uid' => $uid]);
    if (intval($active_sub_count) == 0) {
        $_SESSION['subscription_error'] = "Khidmadda Sanadlaha ah: Waxaad u baahan tahay in aad bixiso khidmadda sanadlaha ah ($2.00 / 1 Year) si aad u iibiso alaabtaada (Start Selling).";
        header("Location: subscribe.php");
        exit;
    }

include 'header.php';                                        // include header?>
<link rel="stylesheet" href="assets/css/multi-form.css">
<article id="main-content">
	<div class="container">
	<div class="row">
		<div class="col-md-offset-3 col-md-6">
			<?php if($user_is_verified != 1){ ?>
				<div class="alert alert-warning text-center single-box" style="margin-top: 20px; padding: 25px;">
					<i class="fa fa-exclamation-triangle fa-3x" style="color: #f39c12; margin-bottom: 10px;"></i>
					<h3 style="margin-top: 10px; color: #8a6d3b;"><strong>Verification Pending</strong></h3>
					<p style="font-size: 15px; margin-top: 10px;">
						Account-kaaga weli ma ansixin Admin-ka (Maamulaha). Ma dhajin kartid post cusub ilaa aqoonsigaaga ardaynimo (Student ID) la xaqiijiyo.
					</p>
					<a href="user_profile.php" class="btn btn-primary" style="margin-top: 15px;"><i class="fa fa-user"></i> View Profile Status</a>
				</div>
			<?php } else { ?>
			<form class="form-horizontal single-box" id="postNewAd" method="POST">
				<div class="tab">
					<h3>Post New Ad</h3>
					<div class="form-group">
	        		<label for="">Category</label>
					<?php
                        $sql    = "SELECT * FROM tbl_category";
                    $result = $DB->query($sql); ?>
						<select class="form-control post-cat" id="post" name="cat">
						<option value="">Select...</option>
						<?php
                            foreach ($result as $row) {
                            ?>
						<option value="<?php echo $row['cid']; ?>"><?php echo $row['cat_name']; ?></option>

						<?php }?>
						</select>
					</div>
					<div class="form-group">
						<p><label>Subcategory</label></p>
						 <select class="form-control post-subcat" id="cat" name="subcat">
						 	<option value="">Select Category First</option>
						 </select>
					</div>
					<div class="form-group show-brands" style="display:none;">
						<p><label>Brand</label></p>
						 <select class="form-control post-brand" name="brand">
						 	<option value="">Select Sub Category First</option>
						 </select>
					</div>
					<div class="other-info"></div>
				</div>
				<div class="tab">
					<h3>Include Some Details</h3>
					<div class="form-group">
						<label>Title *</label>
						<input type="text" class="form-control post-title" id="title" name="title" required />
					</div>
					<div class="form-group">
						<label>Description *</label>
						<textarea rows="3" class="form-control post-desc" id="des" name="desc" required ></textarea>
					</div>

					<div class="form-group">
						<label for="pwd">Price *</label>
						<div class="input-group">
							<span class="input-group-addon iconmap" id="basic-addon1"><?php echo $cur_format; ?></span>
							<input type="text" class="form-control post-price" name="price" required />
						</div>
					</div>
				</div>
				<div class="tab">
					<div class="form-group">
						<label for="">State</label>
						<?php
                            $sql1    = "SELECT * FROM tbl_state";
                        $result1 = $DB->query($sql1); ?>
							<select class="form-control user-state" name="state">
							<option value="">Select...</option>
							<?php
                                foreach ($result1 as $row1) {
                                ?>
							<option value="<?php echo $row1['state_id']; ?>"><?php echo $row1['state_name']; ?></option>
							<?php }?>
							</select>
					</div>
					<div class="form-group">
						<label for="">City</label>
						<select class="form-control user-city" name="city">
							<option value="">Select State First</option>
						</select>
					</div>
				</div>
				<div class="tab">
					<h3>Upload Images</h3>
					<div class="dropzone upload-content" id="image-upload"></div>
					<input type="text" name="ad_images" value="" style="display:none" />
				</div>
				<div style="overflow:auto;">
				    <div style="float:right; margin-top: 5px;">
				      	<button type="button" class="previous">Previous</button>
				      	<button type="button" class="next">Next</button>
						<button type="button"  class="submit">Submit</button>
						<!-- <input type="submit" class="submit" value="Submit"/> -->
				    </div>
				  </div>
			</form>
			<?php } ?>
		</div>
	</div>
	</div>

</article>
<?php include 'footer.php'; ?>
<script type="text/javascript" src="assets/js/multi-form.js"></script>
<script type="text/javascript" src="assets/js/action.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.17.0/dist/jquery.validate.min.js"></script>
<script type="text/javascript">
	var val ={
        rules: {
            cat: "required",
            subcat: "required",
            title: "required",
            desc: "required",
            price: {
                required:true,
                digits:true
            },
            state: "required",
            city: "required",
            ad_images: {
                required:true
            }
        },
        messages: {
            cat: "Category is required",
            subcat: "Sub category is required",
            title: "Title is required",
            desc: "Description is required",
            state: "State is required",
            city: "City is required",
            ad_images:  {
                required: "Images is required"

            }
        }
    }
	$("#postNewAd").multiStepForm({ validations:val }).navigateTo(0);
 	Dropzone.autoDiscover = false;
    var myDropzone = new Dropzone('div#image-upload', {
    	url: 'php_files/upload_image.php',
		maxFilesize: 1,
		paramName: "upload_file",
		parallelUploads: "5",
		acceptedFiles: ".jpeg,.jpg,.png",
		addRemoveLinks: true,
		renameFile: function (file) {
		    let newName = new Date().getTime() + '_' + file.name;
		    return newName;
		},
		success: function (file,response) {
			$('input[name=ad_images]').val($('input[name=ad_images]').val() + response+',');
		},
		removedfile: function(file) {
			var fileName = file.upload.filename;
		 	$.ajax({
		   		type: 'POST',
		   		url: 'php_files/upload_image.php',
		   		data: {name: fileName,request: 'delete'},
		   		success: function(data){
		    		if(data == 'true'){
		        		var old = $('input[name=ad_images]').val();
		        		old = old.replace(fileName+',','');
		        		$('input[name=ad_images]').val(old);
		    		}
		   		}
		 	});
		 	var _ref;
		  	return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
		}
    });
</script>

</body>
</html>