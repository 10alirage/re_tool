<?php
    if (! session_id()) {session_start();} //check session start
    if (! file_exists('admin/php_files/config.php')) {
    header('Location: install/');
    die();
    }
    include 'admin/php_files/config.php';

    if (! isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    header('Location: ' . siteUrl);
    exit;
    }

    if (! isset($_GET['id']) || $_GET['id'] == '' || ! is_numeric($_GET['id'])) {
    header('Location: ' . siteUrl);
    exit;
    }

    $pid    = intval($_GET['id']);
    $result = $DB->query('SELECT * FROM ads WHERE aid=:id', ['id' => $pid]);
    if (empty($result)) {
    header('Location: ' . siteUrl);
    exit;
    }
    $title = isset($result[0]['ads_title']) ? $result[0]['ads_title'] : 'Edit Post';
?>
 <?php include 'header.php'; ?>
<link rel="stylesheet" href="assets/css/multi-form.css">
<article id="main-content" class="container-fluid">
    <div class="row">
        <div class="col-md-offset-3 col-md-6">
            <?php if (isset($result) && ! empty($result)) {
                foreach ($result as $res) {?>
                    <form class="form-horizontal single-box multiStep" id="updatePostForm">
                        <div class="tab">
                            <h3>Modify Ad Details</h3>
                            <div class="form-group">
                            <label for="">Category</label>
                            <input type="hidden" name="id" value="<?php echo $res['aid']; ?>">
                            <?php
                                $sql    = "SELECT * FROM tbl_category";
                                    $result = $DB->query($sql); ?>
                                <select class="form-control post-cat" id="post" name="cat">
                                <option value="">Select...</option>
                                <?php
                                    foreach ($result as $row) {
                                                if ($res['cat_id'] == $row['cid']) {
                                                    $selected = 'selected';
                                                } else {
                                                    $selected = '';
                                                }
                                            ?>
                                <option data-fields="<?php echo $row['cat_fields']; ?>" value="<?php echo $row['cid']; ?>" <?php echo $selected; ?>><?php echo $row['cat_name']; ?></option>

                                <?php }?>
                                </select>
                            </div>
                            <div class="form-group">
                                <p><label>Subcategory</label></p>
                                <?php
                                $subcat = $DB->query("SELECT * FROM tbl_subcategory WHERE cat_id=:id", ['id' => $res['cat_id']]); ?>
                                 <select class="form-control post-subcat" id="cat" name="subcat">
                                    <?php foreach ($subcat as $scat) {
                                                    if ($res['subcat_id'] == $scat['sid']) {
                                                        $selected = 'selected';
                                                    } else {
                                                        $selected = '';
                                                }?>
                                    <option value="<?php echo $scat['sid']; ?>" <?php echo $selected; ?>><?php echo $scat['subcat_name']; ?></option>
                                <?php }?>
                                 </select>
                            </div>
                            <div class="form-group show-brands">
                                <?php
                                if ($res['brand_id'] != '') {?>
                                    <label>Brand</label>
                                    <?php
                                    $brands = $DB->query("SELECT * FROM tbl_brand WHERE bcat=:id", ['id' => $res['subcat_id']]); ?>
                                 <select class="form-control post-brand" name="brand">
                                    <?php foreach ($brands as $b) {
                                                    if ($res['brand_id'] == $b['bid']) {
                                                        $selected = 'selected';
                                                    } else {
                                                        $selected = '';
                                                }?>
                                    <option value="<?php echo $b['bid']; ?>" <?php echo $selected; ?>><?php echo $b['bname']; ?></option>
                                <?php }?>
                                </select>
                            <?php }
                                    ?>
                            </div>

                            <div class="other-info">

                                <?php
                                    if ($res['custom_info'] != '') {
                                                $custom = array_filter(explode('|', $res['custom_info']));
                                                $keys   = [];
                                                $values = [];
                                                for ($i = 0; $i < count($custom); $i++) {
                                                    $custom1 = array_filter(explode(':', $custom[$i]));
                                                    array_push($keys, $custom1['0']);
                                                    array_push($values, $custom1['1']);
                                                }
                                                $k      = implode(',', $keys);
                                                $fields = $DB->query('SELECT * FROM tbl_custom_fields WHERE cfid IN(' . $k . ')');
                                                // echo '<pre>';
                                                // print_r($fields);

                                            foreach ($fields as $row) {?>
                                        <div class="form-group">
                                            <label for=""><?php echo $row['cf_name'] ?></label>

                                            <?php if ($row['cf_type'] == 'select') {
                                                                $k = array_search($row['cfid'], $keys);
                                                            ?>
                                                <select name="<?php echo $row['cfid']; ?>" class="form-control" <?php echo $row['cf_required'] == '1' ? 'required' : ''; ?> >

                                                <?php $options = array_filter(explode(',', $row['cf_options']));

                                                                    for ($i = 0; $i < count($options); $i++) {
                                                                        if ($options[$i] == $values[$k]) {
                                                                            $selected = 'selected';
                                                                        } else {
                                                                            $selected = '';
                                                                    }?>
                                                    <option value="<?php echo $options[$i]; ?>" <?php echo $selected; ?>><?php echo $options[$i]; ?></option>
                                                <?php }?>
                                                </select>
                                            <?php } elseif ($row['cf_type'] == 'text') {
                                                                $k = array_search($row['cfid'], $keys);
                                                                if ($k !== false) {
                                                                    $value = 'value="' . $values[$k] . '"';
                                                                } else {
                                                                    $value = '';
                                                            }?>
                                                <input type="text" class="form-control" name="<?php echo $row['cfid']; ?>" <?php echo $row['cf_required'] == '1' ? 'required' : ''; ?> <?php echo $value; ?> />
                                            <?php }
                                                            ?>
                                        </div>
                                    <?php }
                                                }}
                                        ?>
                            </div>

                        </div>
                        <div class="tab">
                            <h3>Include Some Details</h3>
                            <div class="form-group">
                                <label>Title *</label>
                                <input type="text" class="form-control post-title" id="title" name="title" value="<?php echo $res['ads_title']; ?>" required />
                            </div>
                            <div class="form-group">
                                <label>Description *</label>
                                <textarea rows="3" class="form-control post-desc" id="des" name="desc" required ><?php echo $res['description']; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="pwd">Price *</label>
                                <div class="input-group">
                                    <span class="input-group-addon iconmap" id="basic-addon1"><?php echo $cur_format; ?></span>
                                    <input type="text" class="form-control post-price" name="price" value="<?php echo $res['price']; ?>" required />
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
                                                if ($res['ad_state'] == $row1['state_id']) {
                                                    $selected = 'selected';
                                                } else {
                                                    $selected = '';
                                                }
                                            ?>
                                    <option value="<?php echo $row1['state_id']; ?>" <?php echo $selected; ?>><?php echo $row1['state_name']; ?></option>
                                    <?php }?>
                                    </select>
                            </div>
                            <div class="form-group">
                                <label for="">Select City</label>
                                <?php
                                    $sql1    = "SELECT * FROM tbl_city WHERE state_id=" . $res['ad_state'];
                                    $result1 = $DB->query($sql1); ?>
                                    <select class="form-control post-city" name="city">
                                    <option value="">Select...</option>
                                    <?php
                                        foreach ($result1 as $row1) {
                                                $selected = '';
                                                if ($row1['city_id'] == $res['ad_city']) {
                                                    $selected = 'selected';
                                                }
                                            ?>
                                    <option value="<?php echo $row1['city_id']; ?>" <?php echo $selected; ?>><?php echo $row1['city_name']; ?></option>
                                    <?php }?>
                                    </select>
                            </div>
                        </div>
                        <div class="tab">
                            <h3>Upload Images</h3>
                            <div class="dropzone upload-content" id="image-modify"></div>
                            <input type="hidden" name="ad_images" value="<?php echo $res['ads_img']; ?>" />
                        </div>
                        <div style="overflow:auto;">
                            <div style="float:right; margin-top: 5px;">
                                <button type="button" class="previous">Previous</button>
                                <button type="button" class="next">Next</button>
                                <button type="button" id="postUpdate" class="submit">Modify</button>
                            </div>
                          </div>
                    </form>
            <?php }
            ?>
        </div>
    </div>
</article>

<?php include 'footer.php'; ?>
<script type="text/javascript" src="assets/js/multi-form.js"></script>
<script type="text/javascript" src="assets/js/jquery-validation-v1.19.2.min.js"></script>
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
            price: "Price is required",
            city: "City is required",
            ad_images:  {
                required: "Images is required"

            }
        }
    }
    $("#updatePostForm").multiStepForm({ validations:val }).navigateTo(0);



    Dropzone.autoDiscover = false;
    var myDropzone = new Dropzone('div#image-modify', {
        url: 'php_files/upload_image.php',
       maxFilesize: 1,
       paramName: "upload_file",
       parallelUploads: "5",
       acceptedFiles: ".jpeg,.jpg,.png",
       addRemoveLinks: true,
       // autoProcessQueue: false,
       renameFile: function (file) {
            let newName = new Date().getTime() + '_' + file.name;
            return newName;
        },
       init: function(){
           var old_images = $('input[name=ad_images]').val();
           if(old_images != ''){
            sDropzone = this;
                $.ajax({
                  url: 'php_files/upload_image.php',
                  type: 'post',
                  data: {request: 'show',images:old_images},
                  dataType: 'json',
                  success: function(response){
                    console.log(response);
                    $.each(response, function(key,value) {
                      var mockFile = { name: value.name, size: value.size };

                      sDropzone.emit("addedfile", mockFile);
                      sDropzone.emit("thumbnail", mockFile, value.path);
                      sDropzone.emit("complete", mockFile);

                    });

                  }
                });
           }
        },
        success: function (file,response) {
            console.log(file.upload.filename);
            console.log(response);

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

    // Dropzone.autoDiscover = false;
    // // var addDropzone = $("div#image-upload");
    // // addDropzone.dropzone({
    // var myDropzone = new Dropzone('div#image-modify', {
    //     url: 'php_files/upload_image.php',
    //    maxFilesize: 1,
    //    paramName: "upload_file",
    //    parallelUploads: "5",
    //    acceptedFiles: ".jpeg,.jpg,.png",
    //    addRemoveLinks: true,
    //    autoProcessQueue: false,
    //    renameFile: function (file) {
    //             let newName = new Date().getTime() + '_' + file.name;
    //             $('input[name=ad_images]').val($('input[name=ad_images]').val() + newName+',');
    //             return newName;
    //         },

    //      init: function(){
    //        var old_images = $('input[name=old_images]').val();
    //        if(old_images != ''){
    //         sDropzone = this;
    //             $.ajax({
    //               url: 'php_files/upload_image.php',
    //               type: 'post',
    //               data: {request: 'show',images:old_images},
    //               dataType: 'json',
    //               success: function(response){
    //                 console.log(response);
    //                 $.each(response, function(key,value) {
    //                   var mockFile = { name: value.name, size: value.size };

    //                   sDropzone.emit("addedfile", mockFile);
    //                   sDropzone.emit("thumbnail", mockFile, value.path);
    //                   sDropzone.emit("complete", mockFile);

    //                 });

    //               }
    //             });
    //        }
    //        this.on("addedfile", function(file) {
    //         // alert($('input[name=ad_images]').val());
    //             // $('input[name=ad_images]').val($('input[name=ad_images]').val() + file.name+',');

    //        });
    //        this.on('sending', function(file){

    //             $('input[name=ad_images]').val($('input[name=ad_images]').val() + file.name+',');
    //         });
    //        // this.on("maxfilesexceeded", function(file) { alert("File limit 1"); });
    //        // this.on("complete", function(file) {alert(serverReponse);});
    //        },
    //    // success: function(file, response){
    //    //   $('input[name=ad_images]').val($('input[name=ad_images]').val() + response);
    //    //  },
    //    removedfile: function(file) {
    //      var fileName = file.name;
    //      alert(1);
    //      $.ajax({
    //        type: 'POST',
    //        url: 'php_files/upload_image.php',
    //        data: {name: fileName,request: 'delete'},
    //        success: function(data){
    //         alert(data);
    //         //if(data == 'true'){
    //             var old = $('input[name=ad_images]').val();
    //             alert(old);
    //             old = old.replace(fileName+',','');
    //             $('input[name=ad_images]').val(old);
    //         //}
    //        }
    //      });
    //      var _ref;
    //       return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
    //    }
    // });

    //  $('#postUpdate').click(function(e){
    //     e.preventDefault();
    //     myDropzone.processQueue();
    // });
</script>
</body>
</html>
