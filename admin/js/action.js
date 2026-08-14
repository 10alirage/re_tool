$(document).ready(function(){

//========================
//Script For Admin START
//========================

    $('#adminLogin').validate({
        rules:{
            username: 'required',
            password: 'required',
        },
        messages:{
            username: 'Please Enter Username',
            password: 'Please Enter Password',
        },
        submitHandler: function(form){
            var formdata = new FormData(form);
            $.ajax({
                url: './php_files/admin.php',
                type: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(response){
                    console.log(response);
                    $('.alert').hide();
                    if($.trim(response) == 'true'){
                        $('#adminLogin').append('<div id="response" class="alert alert-success">Logged In Successfully.</div>');
                        setTimeout(function() {
                            window.location.href= 'dashboard.php';
                        }, 1000);
                    }else{
                        $('#adminLogin').append('<div id="response" class="alert alert-danger">Enter Correct Details.</div>')
                        setTimeout(function() {
                            $('#response').fadeOut('fast');
                        }, 1000);
                    }

                }
            });
        }
    });

    $('.logout').click(function(){
        $.ajax({
                url: './php_files/admin.php',
                type: 'POST',
                data: {logout:'1'},
                success: function(response){
                    console.log(response);
                    window.location.href= 'index.php';
                }
            });
    });

//========================
//Script For Admin END
//========================
	

//========================
//Script For Custom Fields START
//========================

    // add options div according to field type
    $('select[name=field_type]').change(function(){
        var type = $(this).val();
        if(type == 'checkbox_multiple' || type == 'select' || type == 'radio') {
            var html = '<div class="form-group option-input col-md-6 col-md-offset-3">' +
                    '<label>Add Options</label>'+
                '<input type="text" class="form-control" name="type-options" />' +
                '<div class="tags"></div>'+
                '<input type="hidden" class="form-control" name="options" />' +
                '</div>';
            $(html).insertAfter('.field-type');
        }else{
            $('.option-input').remove();
        }
    });

    //show options just like tags after options input
    $(document).on('keypress','input[name=type-options]',function(e){
        if(e.which == 32){
            var txt= this.value.replace(/[^a-zA-Z0-9\+\-\.\#]/g,''); // allowed characters list
            if(txt != ''){
                $(this).siblings('.tags').append('<span class="tag">'+ txt +'<i class="fa fa-remove"></i></span>');
                $("input[name=options]").val($("input[name=options]").val() + txt + ',');
            }
            $(this).val('');
        }
    });

    //remove option
    $(document).on('click','.tags .tag i',function(){
        var val = $(this).parents('.tag').text()+',';
        var options = $(this).parents('.tag').parents('.tags').siblings('input[name=options]').val();
        var n_options = options.replace(val,'');
        $(this).parents('.tag').parents('.tags').siblings('input[name=options]').val(n_options);
        $(this).parent('.tag').remove();
    });


    $('#addCustom_field').validate({
        rules:{
            field_name: 'required',
            field_type: 'required'
        },
        messages:{
            field_name: 'Field Name is Required',
            field_type: 'Field Type is Required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/custom_field.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allcustomFields.php";
                    }else{
                       window.setTimeout(function(){$('.loader').hide()},1000);
                    $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })

    $('#updateCustom_field').validate({
        rules:{
            field_name: 'required',
            field_type: 'required'
        },
        messages:{
            field_name: 'Field Name is Required',
            field_type: 'Field Type is Required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/custom_field.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allcustomFields.php";
                    }else{
                       window.setTimeout(function(){$('.loader').hide()},1000);
                    $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })



    //Delete Custom Field
    $('.deleteCustomField').click(function(){
        if(confirm('Are you Sure Want to Delete This')){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var field = $(this).attr('data-id');
            $.ajax({
                url: 'php_files/custom_field.php',
                method: 'POST',
                data: {deleteCfield:field},
                success:function(data){
                    if($.trim(data) == 'true'){
                        window.setTimeout(function(){location.reload()},500);
                    }else{
                        alert($.trim(data));
                        $('.loader').hide();
                    }
                }
            });
        }
    });

//========================
//Script For Custom Fields END
//========================

    

    $('.changeStatus').click(function(){
        var id = $(this).attr('data-user');
        var status = $(this).attr('data-status');
        $('.panel.panel-default').append('<div class="loader"></div>');
        $.ajax({
            url: 'php_files/user.php',
            method: 'POST',
            data: {user:id,userSt:status},
            success:function(data){
                var data = $.trim(data);
                if(data == 'true'){
                    window.setTimeout(function(){location.reload()},1000);
                }
            }
        });
    });

    $(document).on('click', '.verifyStudent', function(){
        var id = $(this).attr('data-user');
        var status = $(this).attr('data-status');
        $('.panel.panel-default').append('<div class="loader"></div>');
        $.ajax({
            url: 'php_files/user.php',
            method: 'POST',
            data: {verifyStudent:1, user:id, status:status},
            success:function(data){
                var data = $.trim(data);
                if(data == 'true'){
                    window.setTimeout(function(){location.reload()},1000);
                } else {
                    alert('Error: ' + data);
                }
            }
        });
    });



//========================
//Script For Categories START
//========================
 
    //add  new category ajax script

    $('#add_category').validate({
        rules:{
            catname: 'required',
            fileimg: 'required'
        },
        messages:{
            catname: 'Category Name is Required',
            fileimg: 'Image is Required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/category.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allcat.php";
                    }else if(data == "exists"){
                       window.setTimeout(function(){$('.loader').hide()},1000);
                    $('.form-actions').append('<label class="error">Category Name is already exists.</label>');
                    }
                }
            })
        }
    })

    //update category ajax script
    $('#update_category').validate({
        rules:{
            catname: 'required'
        },
        messages:{
            catname: 'Category Name is Required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/category.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allcat.php";
                    }else if(data == "exists"){
                       window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })

    //Delete category ajax script
    $('.deleteCat').click(function(){
        var category = $(this).attr('data-id');
        if(confirm('Are you Sure Want to Delete this')){
            $('.panel.panel-default').append('<div class="loader"></div>');
            $.ajax({
                url: 'php_files/category.php',
                method: 'POST',
                data: {deleteCat:category},
                success:function(data){
                    var data = $.trim(data);
                   if(data == 'true'){
                        window.setTimeout(function(){location.reload()},500);
                   }else{
                    alert(data);
                    window.setTimeout(function(){location.reload()},500);
                   }
                }
            });
        }
    });

//========================
//Script For Sub-Categories START
//========================

    //add  new  Subcategory ajax script
    $('#add_subCategory').validate({
        rules:{
            subcat: 'required',
            cat: 'required'
        },
        messages:{
            subcat: 'Subcategory name is required',
            cat: 'Parent category is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/sub_category.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allsubcat.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })

    // update sub-category script
    $('#update_subCategory').validate({
        rules:{
            subcat: 'required',
            cat: 'required'
        },
        messages:{
            subcat: 'Subcategory name is required',
            cat: 'Parent category is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/sub_category.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allsubcat.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })

    

    //Delete Sub_category ajax script
    $('.deleteSubCat').click(function(){
        var cat = $(this).attr('data-id');
        if(confirm('Are you Sure Want to Delete this')){
            $('.panel.panel-default').append('<div class="loader"></div>');
            $.ajax({
                url: 'php_files/sub_category.php',
                method: 'POST',
                data: {deleteSubCat:cat},
                success:function(data){
                    var data = $.trim(data);
                    if(data == 'true'){
                        window.setTimeout(function(){location.reload()},500);
                    }
                }
            });
        }
        
    });
        // toggle script for sub category show in header
        $('.inheader').click(function(){
            if($(this).prop('checked') == true){
               status = '1';
            }else{
               status = '0';
           }
           var id = $(this).attr('data-id');
           $.ajax({
                url: 'php_files/sub_category.php',
                method: 'POST',
                data: {id:id,inHeader:status},
                success:function(data){
                    var data = $.trim(data);
                }
            });
        })

        // toggle script for sub category show in footer
        $('.infooter').click(function(){
            if($(this).prop('checked') == true){
               status = '1';
            }else{
               status = '0';
           }
           var id = $(this).attr('data-id');
           $.ajax({
                url: 'php_files/sub_category.php',
                method: 'POST',
                data: {id:id,inFooter:status},
                success:function(data){
                    var data = $.trim(data);
                }
            });
        })

//========================
//Script For Brand START
//========================



    //add  new  brand  ajax script
    $('#add_brand').validate({
        rules:{
            brand: 'required',
            cat: 'required'
        },
        messages:{
            brand: 'Brand name is required',
            cat: 'Parent category is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/brand.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allbrand.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })
    

    //update brand ajax script
    $('#update_brand').validate({
        rules:{
            brand: 'required',
            cat: 'required'
        },
        messages:{
            brand: 'Brand name is required',
            cat: 'Parent category is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/brand.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allbrand.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })
    


    //Delete Brand ajax script
    $('.deletebrand').click(function(){
        var brand = $(this).attr('data-id');
        if(confirm('Are you Sure Want to Delete This')){
            $('.panel.panel-default').append('<div class="loader"></div>');
            $.ajax({
                url: 'php_files/brand.php',
                method: 'POST',
                data: {deletebrand:brand},
                success:function(data){
                    var data = $.trim(data);
                    if(data == 'true'){
                        window.setTimeout(function(){location.reload()},500);
                    }
                }
            });
        }
        
    });

//========================
//Script For States START
//========================

    //add  new  State  ajax script
    $('#add_state').validate({
        rules:{
            state: 'required'
        },
        messages:{
            state: 'State name is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/state.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allstate.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })
    

    //update State ajax script
    $('#update_state').validate({
        rules:{
            state: 'required'
        },
        messages:{
            state: 'State name is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/state.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allstate.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })

    //Delete state ajax script
    $('.deletestate').click(function(){
        var state = $(this).attr('data-id');
        if(confirm('Are you Sure Want to Delete This')){
            $('.panel.panel-default').append('<div class="loader"></div>');
            $.ajax({
                url: 'php_files/state.php',
                method: 'POST',
                data: {deletestate:state},
                success:function(data){
                    var data = $.trim(data);
                    if(data == 'true'){
                        window.setTimeout(function(){location.reload()},1000);
                    }
                }
            });
        }
        
    });

//========================
//Script For City START
//========================

    //add  new City ajax script
    $('#add_city').validate({
        rules:{
            city: 'required',
            state: 'required'
        },
        messages:{
            city: 'City name is required',
            state: 'State Name is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/city.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allcity.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })
    

    //update City ajax script
    $('#update_city').validate({
        rules:{
            city: 'required',
            state: 'required'
        },
        messages:{
            city: 'City name is required',
            state: 'State Name is required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/city.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "allcity.php";
                    }else{
                        window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">'+data+'</label>');
                    }
                }
            })
        }
    })

    //Delete city ajax script
    $('.deletecity').click(function(){
        var city = $(this).attr('data-id');
        if(confirm('Are you Sure Want to Delete this')){
            $('.panel.panel-default').append('<div class="loader"></div>');
            $.ajax({
                url: 'php_files/city.php',
                method: 'POST',
                data: {deletecity:city},
                success:function(data){
                    var data = $.trim(data);
                    if(data == 'true'){
                        window.setTimeout(function(){location.reload()},500);
                    }
                }
            });
        }
        
    });


//========================
//Script For Packages START
//========================
 
    //add  new package ajax script

    $('#add_package').validate({
        rules:{
            packname: 'required',
            packprice: {
                required:true,
                digits:true
            },
            packduration: {
                required:true,
                digits:true
            },
            packstatus: 'required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/package.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                    console.log(data);
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "packages.php";
                    }else if(data == "exists"){
                       window.setTimeout(function(){$('.loader').hide()},1000);
                    $('.form-actions').append('<label class="error">Package Name is already exists.</label>');
                    }
                }
            })
        }
    })

    //update package ajax script
    $('#update_package').validate({
        rules:{
            packname: 'required',
            packprice: {
                required:true,
                digits:true
            },
            packduration: {
                required:true,
                digits:true
            },
            packstatus: 'required'
        },
        submitHandler:function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url:'php_files/package.php',
                method: 'POST',
                data: formdata ,
                contentType: false,
                processData: false,
                success: function (data){
                    console.log(data);
                var data = $.trim(data);
                    if(data == "true"){
                      window.location.href = "packages.php";
                    }else if(data == "exists"){
                       window.setTimeout(function(){$('.loader').hide()},1000);
                        $('.form-actions').append('<label class="error">Data already '+data+'</label>');
                    }
                }
            })
        }
    })

    //Delete package ajax script
    $('.deletePackage').click(function(){
        var package = $(this).attr('data-id');
        if(confirm('Are you Sure Want to Delete this')){
            $('.panel.panel-default').append('<div class="loader"></div>');
            $.ajax({
                url: 'php_files/package.php',
                method: 'POST',
                data: {deletePack:package},
                success:function(data){
                    var data = $.trim(data);
                   if(data == 'true'){
                        window.setTimeout(function(){location.reload()},500);
                   }else{
                    alert(data);
                    window.setTimeout(function(){location.reload()},500);
                   }
                }
            });
        }
    });

//========================
//Script For Update Site Settings
//========================

    // modify settings ajax script
    $('#modify_setting').validate({
        rules:{
            site_name: 'required',
            site_title: 'required',
            site_desc: 'required',
            cur_format: 'required',
            footer_text: 'required',
        },
        messages:{
            site_name: 'required',
            site_title: 'required',
            site_desc: 'required',
            cur_format: 'required',
            footer_text: 'required',
        },
        submitHandler: function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url: 'php_files/setting.php',
                method: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                success: function(data){
                   var data = $.trim(data);
                   if(data == 'true'){
                      window.setTimeout(function(){location.reload()},1000);
                   }
                }
            });
        }
    });

    // toggle script for admin approve posts or not for show in frontend
    $('.approve_ad').click(function(){
        var id = $(this).attr('data-id');
        $.ajax({
            url: 'php_files/setting.php',
            method: 'POST',
            data: {approve_id:id},
            success: function(data){
                console.log(data);
               var data = $.trim(data);
               if(data == 'true'){
                  window.setTimeout(function(){location.reload()},1000);
               }
            }
        });

    })

    // script for hide post toggle button in all post page
    $('.hide_ad').change(function(){
        var status = 0;
        var id = $(this).attr('data-id');
        if($(this).is(':checked')){
            status = 1;
        }
        $.ajax({
            url: 'php_files/setting.php',
            method: 'POST',
            data: {hide_id:id,status:status},
            success: function(data){
            
            }
        });
    })

    // show post images on click on show more button in all post page
    $('.post_images').click(function(){
        var id= $(this).attr('data-id');
        $.ajax({
            url: 'php_files/post.php',
            method: 'POST',
            data: {post_id:id},
            success: function(data){
                console.log(data);
                var data = $.trim(data);
                $('#gallery .modal-body').html(data);
                $('#gallery').modal('show');
            }
        });
    })

    // show user info on click on user name all posts table
    $('.user_info').click(function(){
        var id= $(this).attr('data-id');
        $.ajax({
            url: 'php_files/post.php',
            method: 'POST',
            data: {user_id:id},
            success: function(data){
                console.log(data);
                var data = $.trim(data);
                $('#userinfo .modal-body').html(data);
                $('#userinfo').modal('show');
            }
        });
    })

//========================
//Script For Banner Settings START
//========================


    $('.add-more-text').click(function(){
        var count = $('.banner-slides .col-md-12').length;
        var slide = `<div class="col-md-12 slide-content">
                      <h4>Banner Slide `+ (count+1) +`</h4>
                      <br>
                      <div class="form-group">
                        <label>Banner Image :</label>
                        <input type="file" name="images[]" onchange="readURL(this);" >
                        <img src="../images/banner-images/default.png" id="image" height="150px">
                      </div>
                        <input type="hidden" name="old-images[]" />
                        <input type="hidden" name="id[]" />
                       <div class="form-group">
                            <label>Banner Heading</label>
                            <input type="text" class="form-control" placeholder="Enter Heading" name="title[]">
                       </div>
                       <div class="form-group">
                            <label>Banner Description</label>
                            <input type="text" class="form-control" placeholder="Enter Description" name="desc[]">
                       </div>
                       <div class="form-group">
                            <label>Alignment</label>
                            <select name="align[]" class="form-control">
                              <option value="left" selected>Left</option>
                              <option value="right">Right</option>
                              <option value="center">Center</option>
                            </select>
                       </div>
                    </div>`;
        $('.banner-slides').append(slide);
    });

    $('.remove-slide').click(function(){
        var el = $(this);
        if(this.hasAttribute('data-id')){
            var id = el.attr('data-id');
            var image = el.attr('data-image');
            $.ajax({
                url: 'php_files/banner.php',
                method: 'POST',
                data: {removeId:id,removeImg:image},
                success: function(data){
                   var data = $.trim(data);
                   console.log(data);
                   if(data == 'true'){
                      el.parent().remove();
                   }
                }
            });
        }else{
           el.parent().remove();
        }
        
    })


    $('#modify_banner').validate({
        submitHandler: function(form){
            $('.panel.panel-default').append('<div class="loader"></div>');
            var formdata = new FormData(form);
            $.ajax({
                url: 'php_files/banner.php',
                method: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                success: function(data){
                    //console.log(data);
                      window.setTimeout(function(){location.reload()},1000);
                }
            });
        }
    });

});
