$(document).ready(function(){
    //preloader
    var loader = '<div class="loader-container"><div class="loader">'+
        '<span></span>'+
            '<span></span>'+
            '<span></span>'+
            '<span></span>'+
            '<span></span>'+
        '</div></div>';

// ============================
//check user login ajax script
// ============================

    $('.form-signin').submit(function(e){
        e.preventDefault();
        $('.logreg-forms').append(loader);
        var name = $('#inputEmail').val();
        var pass = $('#inputPassword').val();
        if(name == ''){
            $('.loader-container').hide();
            $(".login-error").text('User Email is Empty.');
            $(".login-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".login-error").slideUp(500);
            });
        }else if(pass == ''){
            $('.loader-container').hide();
            $(".login-error").text('Password is Empty.');
            $(".login-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".login-error").slideUp(500);
            });
        }else{
            $.ajax({
                url: 'php_files/user.php',
                method: 'POST',
                data: {Uname:name,Upass:pass,Ulogin:'login'},
                success: function(data){
                    console.log(data);
                    var response = JSON.parse(data);
                    window.setTimeout(function(){
                        $('.loader-container').hide();
                        if(response.error){
                            $(".login-error").text(response.error);
                            $(".login-error").fadeTo(2000, 200).slideUp(200, function() {
                                $(".login-error").slideUp(200);
                            });
                        }
                        if(response.success){
                            $(".login-success").text(response.success);
                            $(".login-success").fadeTo(2000, 200).slideUp(200, function() {
                                $(".login-success").slideUp(200);
                            });
                            window.setTimeout(function(){$('#myModal').modal('hide')},500);
                            window.setTimeout(function(){location.reload()},500);
                        }
                    },500);
                }
            })
        }
    });

// ============================
// show register modal on button click
// ============================

    $('#btn-signup').click(function(){
       $('#myModal').modal('hide');
    });

// ============================
//  user register ajax script
// ============================

    // show cities ajax script
    $('.user-state').on('change',function(){
        var id= $(this).val();
        if(id != ''){
            // alert(id);
            $.ajax({
                url: 'php_files/user.php',
                type: 'POST',
                data: {getCity:id},
                success: function(response){
                    // alert(response);
                    $('.user-city').html(response);
                }
            })
        }
    });
    


    $('.form-signup').on('submit',function(e){
        e.preventDefault();
        $('.logreg-forms').append(loader);
        var name = $('.user-name').val();
        var student_id = $('.student-id').val();
        var pass = $('.user-pass').val();
        var phone = $('.user-phone').val();
        var email = $('.user-email').val();
        var state = $('.user-state option:selected').val();
        var city = $('.user-city option:selected').val();

        if(name == ''){
            $('.loader-container').hide();
            $(".signup-error").text('Full Name is Empty.');
            $(".signup-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".signup-error").slideUp(500);
            });
        }else if(student_id == '' || student_id == undefined){
            $('.loader-container').hide();
            $(".signup-error").text('Student ID is Empty.');
            $(".signup-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".signup-error").slideUp(500);
            });
        }else if(pass == ''){
            $('.loader-container').hide();
            $(".signup-error").text('Password is Empty.');
            $(".signup-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".signup-error").slideUp(500);
            });
        }else if(phone == ''){
            $('.loader-container').hide();
            $(".signup-error").text('Phone Number is Empty.');
            $(".signup-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".signup-error").slideUp(500);
            });
        }else if(email == ''){
            $('.loader-container').hide();
            $(".signup-error").text('Email Address is Empty.');
            $(".signup-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".signup-error").slideUp(500);
            });
        }else if(state == ''){
            $('.loader-container').hide();
            $(".signup-error").text('Select State.');
            $(".signup-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".signup-error").slideUp(500);
            });
        }else if(city == ''){
            $('.loader-container').hide();
            $(".signup-error").text('Select City.');
            $(".signup-error").fadeTo(2000, 500).slideUp(500, function() {
                $(".signup-error").slideUp(500);
            });
        }else{
            var formdata = new FormData(this);
            formdata.append('register','register');
            $.ajax({
                url: 'php_files/user.php',
                method: 'POST',
                data: formdata,
                processData: false,
                contentType: false,
                success: function(data){
                    var response = JSON.parse(data);
                    window.setTimeout(function(){
                        $('.loader-container').hide();
                        if(response.error){
                            $(".signup-error").text(response.error);
                            $(".signup-error").fadeTo(2000, 200).slideUp(200, function() {
                                $(".signup-error").slideUp(200);
                            });
                        }
                        if(response.success){
                            $(".signup-success").text(response.success);
                            $(".signup-success").fadeTo(2000, 200).slideUp(200, function() {
                                $(".signup-success").slideUp(200);
                            });
                            window.setTimeout(function(){$('#registerModal').modal('hide')},500);
                            window.setTimeout(function(){location.reload()},500);
                        }
                    },1000);
                }
            });
        }
    });

// ============================
// change user image
// ============================

    $('#file-1').change(function(){
        var old = $(this).parents().siblings('.old_image').val();
        var dataimg = new FormData();
        dataimg.append('userImg', $("#file-1")[0].files[0]);
        dataimg.append('old-image', old);
        $.ajax({
            url: 'php_files/user.php',
            type: 'post',
            data: dataimg,
            contentType : false,
            processData : false,
            success: function(data){
                data = $.trim(data);
                if(data == 'true'){
                    window.setTimeout(function(){
                            location.reload();
                        },500);
                }
            }
        });
    });

// ============================
// post new ad script START
// ============================

    $(document).on('submit','#postNewAd',function(e){
    // $('#postNewAd').submit(function(e){
        e.preventDefault();
        e.stopImmediatePropagation();
        if($('input[name=ad_images]').val() == ''){
            alert('Please Upload Images');
        }else{
            var other_info = '';
            $('.other-info input').each(function(){
                var n = $(this).attr('name');
                var v = $(this).val();
                if(this.hasAttribute('required') && v == ''){
                    $('.loader-container').hide();
                    $(this).css('border-color','red');
                }else{
                    var g = n+':'+v;
                    other_info += g+'|';
                }
            });
            $('.other-info select').each(function(){
                var n = $(this).attr('name');
                var v = $(this).val();
                if(this.hasAttribute('required') && v == ''){
                    $('.loader-container').hide();
                    $(this).css('border-color','red');
                }else{
                    var g = n+':'+v;
                    other_info += g+'|';
                }
            });
            var formdata = new FormData($('#postNewAd')[0]);
            formdata.append('postSubmit','submit');
            formdata.append('customInfo',other_info);
            $.ajax({
                url: 'php_files/post.php',
                type: 'post',
                data: formdata,
                contentType : false,
                processData : false,
                success: function(response){
                    var response = $.trim(response);
                    if(response == 'success'){
                        window.setTimeout(function(){
                            $('.loader-container').hide();
                            window.location.href="myads.php";
                        },700);
                    }else{
                        $('.loader-container').hide();
                    }
                }
            });
        }
        
    });

// ============================
// add favourites
// ============================

    $('.icon-fav').click(function(e){
        e.preventDefault();
        var fav;
        var id = $(this).attr('data-id');
        if($(this).hasClass('.active')){
            fav = '1';
        }else{
            $(this).addClass('active');
            fav = '0';
        }
        $.ajax({
            url: 'php_files/post.php',
            type: 'post',
            data: {Pid:id,Pfav:fav},
            success: function(response) {
                if(response == 'success'){
                    window.setTimeout(function(){location.reload()},500);
                }
            }
        });
    })

// ============================
// update post ajax script
// ============================

    $('#updatePostForm').submit(function(e){
        e.preventDefault();
        $('.topspace1').append(loader);
        var other_info = '';
        $('.other-info input').each(function(){

            var n = $(this).attr('name');
            var v = $(this).val();
            if(this.hasAttribute('required') && v == ''){
                $('.loader-container').hide();
                $(this).css('border-color','red');
            }else{
                var g = n+':'+v;
                other_info += g+'|';
            }
        });
        
        var formdata = new FormData(this);
        formdata.append('postUpdate','update');
        formdata.append('customInfo',other_info);
        $.ajax({
            url: 'php_files/post.php',
            type: 'post',
            data: formdata,
            contentType : false,
            processData : false,
            success: function(response){
                var response = $.trim(response);
                if(response == 'success'){
                    window.setTimeout(function(){
                        $('.loader-container').hide();
                        window.location.href="myads.php";
                    },700);
                }else{
                    console.log(response);
                }
            }
        });
        
    });

// ============================
// view post modal
// ============================

    $('.previewMyPost').click(function(e){
        e.preventDefault();
       var id = $(this).attr('data-id');
        $.ajax({
            url: 'php_files/post.php',
            type: 'post',
            data: {previewId:id},
            success: function (response) {
                console.log(response);

                $('#myPostModal .modal-body').html(response);
                $('#myPostModal').modal('show');
            }
        });
    });

// ============================
// deactivate post by user
// ============================

    $('.deactivateMyPost').click(function(){
        $(this).parents('.pills-box').append(loader);
        var id = $(this).attr('data-id');
        var status = $(this).attr('data-status');
        if(status == '0'){
            var status = '1';
        }else{
            status = '0';
        }
        $.ajax({
            url: 'php_files/post.php',
            type: 'post',
            data: {deactivateId:id,status:status},
            success: function (response) {
                window.setTimeout(function(){
                    location.reload();
                },100);
            }
        });
    });

// ============================
// show number ajax script
// ============================

    $('#showMyNo').click(function(){
        var status = '';
       if($(this).prop('checked') == true){
           status = '1';
       }else{
           status = '0';
       }
        $.ajax({
            url: 'php_files/user.php',
            type: 'post',
            data: {myNostatus:status},
            success: function (response) {
                response = $.trim(response);
                if(response == 'true'){
                    window.setTimeout(function(){
                        location.reload();
                    },100);
                }
            }
        });
    });

// ============================
// show sub categories
// ============================

     $("#post").on("change", function(){
         var sellcat = $(this).val();
         $.ajax({
             url: "php_files/post.php", 
             type: "POST",
             data: {postCat:sellcat},
             success:function(data){
                $("#cat").html(data);
             }
         });
     });


// ============================
// show custom fields
// ============================

     $(document).on("change",'#cat',function(e){
         e.stopImmediatePropagation();
         var fields = $('#cat option:selected').attr('data-fields');
         var id = $('#cat option:selected').val();
         $.ajax({
               url: "php_files/post.php",
               type: "POST",
               data: {getBrands:id},
               success:function(data1){
                   var response = $.trim(data1);
                   if(response != ''){
                    $('.post-brand').html(response);
                    $('.show-brands').css('display','block');
                   }else{
                     $('.show-brands').css('display','none');
                   }
               }
            });
         if(fields != ''){
            $.ajax({
               url: "php_files/post.php",
               type: "POST",
               data: {catField:fields},
               success:function(data){
                   var response = $.trim(data);
                   $('.other-info').html(response);
               }
            });
         }else{
            $('.other-info').empty();
         }
     });

// ============================
// update profile by user
// ============================

    $('#update-userProfile').validate({
        rules:{
            u_name: 'required',
            u_state: 'required',
            u_city: 'required',
        },
        messages:{
            u_name: 'Name is Required',
            u_state: 'Select State',
            u_city: 'Select City',
        },
        submitHandler: function(form){
            $(form).append(loader);
            var formdata = new FormData(form);
            $.ajax({
                url: 'php_files/user.php',
                type: 'post',
                data: formdata,
                contentType : false,
                processData : false,
                success: function (response) {
                    response = $.trim(response);
                    if(response == 'true'){
                        window.setTimeout(function(){
                            location.reload();
                        },500);
                    }   
                }
            });
        }
    })


    // deactivate account

    $('.deactivate-account').click(function(e){
        e.preventDefault();
        $.ajax({
            url: 'php_files/user.php',
            type: 'post',
            data: {deactivate:1},
            success: function (response) {
                response = $.trim(response);
                if(response == 'true'){
                    $('#deactivate .modal-body').append('<div class="alert alert-warning">Your Account Deactivated.</div>')
                    window.setTimeout(function(){
                        window.location.href= 'logout.php';
                    },1000);
                }   
            }
        });
    })
    
// ============================
// change password
// ============================

    $('#changePassword').submit(function(e){
        e.preventDefault();
        $('.text-danger').remove();
        $(this).append('<div class="alert alert-danger">New Password and ConfirmPassword is Not Matched.</div>');
        var cur = $('input[name=currpass]').val();
        var newpass = $('input[name=newpass]').val();
        var con = $('input[name=conpass]').val();

        if(cur == ''){
            $('input[name=currpass]').parents('.form-group').append('<span class="text-danger">Current Password is Required.</span>');
        }else if(newpass == ''){
            $('input[name=newpass]').parents('.form-group').append('<span class="text-danger">New Password is Required.</span>');
        }else if(con == ''){
            $('input[name=conpass]').parents('.form-group').append('<span class="text-danger">Confirm Password is Required.</span>');
        }else if(newpass !== con){
            $('input[name=conpass]').parents('.form-group').append('<span class="text-danger">New Password and Confirm Password is Not Matched.</span>');
        }else{
            var formdata = new FormData(this);
            $.ajax({
                url: 'php_files/user.php',
                type: 'post',
                data: formdata,
                contentType : false,
                processData : false,
                success: function (response) {
                    console.log(response);
                    response = $.trim(response);
                    if(response == 'true'){
                        $('.single-box').append(' Your Password is Changed.!!!!!');
                        window.setTimeout(function(){
                            window.location.href="user_profile.php";
                        },3000);
                    }else if(response == 'false'){
                        $('input[name=currpass]').parents('.form-group').append('<span class="text-danger">Please Enter Correct Current Password.</span>');
                    }else if(response == 'not_matched'){
                        $('input[name=conpass]').parents('.form-group').append('<span class="text-danger">New Password and Confirm Password is Not Matched.</span>');
                    }else if(response == 'curr_empty'){
                        $('input[name=currpass]').parents('.form-group').append('<span class="text-danger">Current Password is Required.</span>');
                    }else if(response == 'new_empty'){
                        $('input[name=newpass]').parents('.form-group').append('<span class="text-danger">New Password is Required.</span>');
                    }else if(response == 'con_empty'){
                        $('input[name=conpass]').parents('.form-group').append('<span class="text-danger">Confirm Password is Required.</span>');
                    }
                }
            });
        }
    });

// ============================
// follow ajax script
// ============================

    $('.follow').click(function(e){
        e.preventDefault();
        var user = $(this).attr('data-id');
        $.ajax({
            url: 'php_files/user.php',
            type: 'post',
            data: {followUser:user},
            success: function (response) {
                if(response == '1'){
                    window.setTimeout(function(){
                        location.reload();
                    },100);
                }   
            }
        });
    })

// ============================
// unfollow ajax script
// ============================

    $('.unfollow').click(function(e){
        e.preventDefault();
        var user = $(this).attr('data-id');
        $.ajax({
            url: 'php_files/user.php',
            type: 'post',
            data: {unfollowUser:user},
            success: function (response) {
                if(response == '1'){
                    window.setTimeout(function(){
                        location.reload();
                    },100);
                }   
            }
        });
    })

// ============================
// leave message on button click ajax script
// ============================

    $('#leaveMessage').click(function(e){
        e.preventDefault();
        var post = $(this).attr('data-post');
        var id = $(this).attr('data-id');
        if(this.hasAttribute('data-post')){
            // create or get conversation for this post and redirect to messages page
            $.ajax({
                url: 'admin/php_files/chat.php?action=create_with_post',
                method: 'POST',
                data: { aid: post },
                success: function(resp){
                    try{ var data = JSON.parse(resp); }catch(e){ var data = resp; }
                    if(data.status && data.status == 'ok'){
                        window.location.href = 'messages.php?conv=' + data.conversation_id;
                    }else{
                        // fallback to existing message form
                        $("#leaveMessage").siblings('#messageToUser').remove();
                        $("#leaveMessage").parents('.seller-description').append(`
                            <form id="messageToUser">
                                <div class="form-group">
                                    <textarea class="form-control message" id="" cols="30" rows="3"></textarea>
                                    <input type="hidden" class="post_aid" value="`+post+`" />
                                    <input type="hidden" class="user_id" value="`+id+`" />
                                </div>
                                <input type="submit" class="btn btn-primary" value="SUBMIT" />
                            </form>`).fadeIn(999);
                    }
                }
            });
        }else{
            $('#myModal').modal('show');
        }
    });

// ===================
// submit message 
// ======================

    $(document).on('submit','#messageToUser',function(e){
        $('.text-danger').remove();
        e.preventDefault();
        var message = $('.message').val();
        var post_id = $('.post_aid').val();
        var user_id = $('.user_id').val();

        if(message == ''){
            $('.message').parents('.form-group').prepend('<span class="text-danger">Please Write Message</span>');
            return;
        }

        // Send via new chat API so messages appear in the conversation view
        $.ajax({
            url: 'admin/php_files/chat.php?action=send',
            type: 'post',
            dataType: 'json',
            data: { recipient_id: user_id, message: message, post_id: post_id },
            success: function (response) {
                if(response && response.status === 'ok'){
                    $('.seller-description').append('<div class="alert bg-success">Message Sent</div>');
                    var conv = response.conversation_id || 0;
                    if(conv){
                        // redirect to conversation view
                        window.setTimeout(function(){ window.location.href = 'messages.php?conv='+conv; }, 700);
                    }else{
                        // fallback: reload
                        window.setTimeout(function(){ location.reload(); }, 700);
                    }
                }else{
                    $('.seller-description').append('<div class="alert bg-danger">Could not send message</div>');
                }
            },
            error: function(){ $('.seller-description').append('<div class="alert bg-danger">Could not send message</div>'); }
        });
    });

    

    $(document).on('click', '.browse', function(){
      var file = $(this).siblings('.file-img');
      file.trigger('click');
    });

    
    // clear images from upload box in add post page
    $('.clear-upload').click(function(){
        $('#multi-upload').val('');
        $('.upload-content').empty();
    });

    $(document).on('click','.del-image',function(){
        $(this).parent().remove();
    });
    



    // search script START


        
        $('#titleSearch').keyup(function(){
            var val = $(this).val();
            if(val.length < 2){
                $('.search-response').empty();
                $('.search-response').hide();
            }else{
                $.ajax({
                    url: 'php_files/search.php',
                    type: 'post',
                    data: {valSearch:val},
                    success: function (response) {
                        console.log(response);
                        if(response != ''){
                            $('.search-response').show();
                            $('.search-response').html(response);
                        }
                        
                    }
                });
            }
        });

        // $("#titleSearch").focusout(function(){
        //     setTimeout(function(){
        //         var hasFocus = $('.search-response li').is(':focus');
        //          if(!hasFocus){
        //             $('.search-response').hide();
        //         }
        //     }, 200);
        //   });

        $(document).on('click','.search-response li',function(){
            var li = $(this).children('span').text();
            $('#titleSearch').val(li);
            localStorage.setItem("search", li);

            if (this.hasAttribute("data-cat")) {
                var cat_id = $(this).attr('data-cat');
                localStorage.setItem("search_cat", cat_id);
            }
            if (this.hasAttribute("data-subcat")) {
                var subcat_id = $(this).attr('data-subcat');
                localStorage.setItem("search_subcat", subcat_id);
            }

            $('.search-response').hide();
            
        });

        if (localStorage.getItem("search_city") === null) {
            var city = '';
        }else{
            var city = localStorage.getItem("search_loc");
            $('#searchLocation').val(city);
        }



        $('#searchLocation').keyup(function(){
            var val = $(this).val();
            if(val == ''){
                $('.location-list').empty();
            }else{
                $.ajax({
                    url: 'php_files/search.php',
                    type: 'post',
                    data: {valLocation:val},
                    success: function (response) {
                        if(response != ''){
                            $('.location-list').show();
                            $('.location-list').html(response);
                        }
                        
                    }
                });
            }
        });

        // $("#searchLocation").blur(function(){
        //     setTimeout(function(){
        //         var hasFocus = $('.location-list li').is(':focus');
        //          if(!hasFocus){
        //             $('.location-list').hide();
        //         }
        //     }, 100);
        // });

        $(document).on('click','.location-list li',function(){
            var li = $(this).children('span').text();
            $('#searchLocation').val(li);
            localStorage.setItem("search_loc", li);

            var state_id = $(this).attr('data-state');
            localStorage.setItem("search_state", state_id);
            
            if (this.hasAttribute("data-city")) {
                var city_id = $(this).attr('data-city');
                localStorage.setItem("search_city", city_id);
            }

            $('.location-list').hide();
            
        });

        $('#submitSearch').click(function(e){
            var title = $('#titleSearch').val();
            if(title  != ''){
                if (localStorage.getItem("search_city") === null) {
                    var city = '';
                }else{
                    var city = localStorage.getItem("search_city");
                }
                if (localStorage.getItem("search_state") === null) {
                    var state = '';
                }else{
                    var state = localStorage.getItem("search_state");
                }
                if (localStorage.getItem("search_cat") === null) {
                    var cat = '';
                }else{
                    var cat = localStorage.getItem("search_cat");
                }
                if (localStorage.getItem("search_subcat") === null) {
                    var subcat = '';
                }else{
                    var subcat = localStorage.getItem("search_subcat");
                }

                var origin = window.location.origin;
                var path = window.location.pathname.split('/');
                
                var loc = 'search.php?';
                if(city != ''){
                    loc += 'c='+city; 
                }
                if(state != ''){
                    loc += '&s='+state;   
                }
                if(cat != ''){
                    loc += '&ca='+cat;   
                }
                if(subcat != ''){
                    loc += '&sca='+subcat;   
                }
                if(cat == '' && subcat == ''){
                    loc += '&t='+title;
                }
                // alert(origin+'/'+path[1]+loc);
                localStorage.clear();
                window.location.href = loc;
                // window.location.replace(origin+'/'+path[1]+loc);
            }
         });

    // search script END


    function filter_records(){
        var state = $('.state:checked').val();
        if(!state){
            var state = '';
        }
        var cat = $('.cat').val();
        var subcat = $('.subcat').val();
        var sort = $('.sort-by option:selected').val();
        var min = $('.min-budget').val();
        if(min == ''){min = '0';}
        var max = $('.max-budget').val();
        $.ajax({
            url: 'php_files/filter.php',
            type: 'post',
            data: {filter:1,f_sort:sort,f_cat:cat,f_subcat:subcat,f_state:state,f_minPrice:min,f_maxPrice:max},
            success: function (response) {
                setTimeout(function(){
                    $('.products-list').html(response);
                    $('.count').html($('.product-grid').length);
                }, 1000);
                //
            }
        });
    }

    $('.sort-by').change(function(){
        filter_records();
    });


    $('.apply-budget').click(function(){
        filter_records();
    });


    $('.state').click(function(){
        filter_records();
    });



    $('.load-latest').click(function(){
        var limit = $(this).attr('data-limit');
        var offset = $(this).attr('data-offset');
        $.ajax({
            url: 'php_files/filter.php',
            type: 'post',
            data: {loadLatest:1,offset:offset},
            success: function (response) {
                response = $.trim(response);
                if(response != ''){
                    $(response).insertBefore('.load-button');
                    var o = parseInt($('.load-latest').attr('data-offset'));
                    var t = (o + parseInt(limit));
                    $('.load-latest').attr('data-offset',t);
                }else{
                    $('.load-button').hide(); 
                }
                
                
            }
        });
    })
    
    $('input[name=package]').change(function(){
        var id = $(this).val();
        var price = $(this).attr('data-price');

        $('input[name=package_id]').val(id);
        $('input[name=price]').val(price);
    })

});