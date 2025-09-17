function send_message(){
	var name=jQuery("#name").val();
	var email=jQuery("#email").val();
	var mobile=jQuery("#mobile").val();
	var message=jQuery("#message").val();
	var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	var nameRegex = /^[A-Za-z]+$/; 
	var mobileRegex = /^[0-9]+$/;
	
	if(name==""){
		alert('Please enter name');}
		else if (!nameRegex.test(name)) {
			alert('Name should contain only characters');
		}	
   if(email==""){
		alert('Please enter email');
	     }
	  else if(!emailRegex.test(email)){
		   alert('Please enter a valid email address');
	       }
	if(mobile==""){
		alert('Please enter mobile');
	}
	   else if (!mobileRegex.test(mobile)) {
        alert('Mobile should contain only numbers');
        }
	else if(message==""){
		alert('Please enter message');
	}else{
		jQuery.ajax({
			url:'send_message.php',
			type:'post',
			data:'name='+name+'&email='+email+'&mobile='+mobile+'&message='+message,
			success:function(result){
				alert(result);
				jQuery('#contact-form')[0].reset();
			}	
		});
	}
}

function send_subscribe(){
	var email=jQuery("#gmail").val();
	var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(email==""){
		alert('Please enter email');
	     }
	   else if(!emailRegex.test(email)){
		   alert('Please enter a valid email address');
	       }else{
		jQuery.ajax({
			url:'send_subscribe.php',
			type:'post',
			data:'&email='+email,
			success:function(result){
				alert(result);
				window.location.href="index.php";
			}
				
		});
	}
}

function user_register(){
	jQuery('.field_error').html('');
	var name=jQuery("#name").val();
	var email=jQuery("#email").val();
	var mobile=jQuery("#mobile").val();
	var password=jQuery("#password").val();
	var confirm_password=jQuery("#confirm_password").val();
	var is_error='';
	if(name==""){
		jQuery('#name_error').html('Please enter name');
		is_error='yes';
	}
	else if (!/^[a-zA-Z\s]+$/.test(name)) {
		jQuery('#name_error').html('Name should only contain letters');
		is_error = 'yes';}
	else if (name.length < 3 || name.length > 50) { // Set a minimum and maximum length
        jQuery('#name_error').html('Name must be between 3 and 50 characters long');
        is_error = 'yes';
    }	
	
	if(email==""){
		jQuery('#email_error').html('Please enter email');
		is_error='yes';
	}
	else {
        var email_pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Regular expression for email validation
        if (!email_pattern.test(email)) {
            jQuery('#email_error').html('Please enter a valid email address');
            is_error = 'yes';
        }
    }
	if(mobile==""){
		jQuery('#mobile_error').html('Please enter mobile');
		is_error='yes';
	}
	else{
	var mobileRegex = /^[0-9]{10}$/;// Invalid mobile number format
    if (!mobileRegex.test(mobile)) {
        jQuery('#mobile_error').html('Please enter a valid 10-digit mobile number');
    is_error = 'yes';
	}
}
	if(password==""){
		jQuery('#password_error').html('Please enter password');
		is_error='yes';
	}
	else if (password.length < 6 ) { // Set a minimum and maximum length
        jQuery('#password_error').html('Password must be between 6 long');
        is_error = 'yes';
    }
	if (confirm_password==""){
        jQuery('#confirm_password_error').html('Please confirm your password');
        is_error = 'yes';
    } else if (confirm_password !== password) {
        jQuery('#confirm_password_error').html('Passwords do not match');
        is_error = 'yes';
    }
	if(is_error==''){
		jQuery.ajax({
			url:'register_submit.php',
			type:'post',
			data:'name='+name+'&email='+email+'&mobile='+mobile+'&password='+password,
			success:function(result){
				if(result=='email_present'){
					jQuery('#email_error').html('Email id already present');
				}
				if(result=='insert'){
					alert('Thank you for registeration ...!!!');
					//window.location.href="login.php";
					jQuery('#register-form')[0].reset();
					//jQuery('.register_msg p').html('Thank you for registeration !!!...');
				}
				
			}	
		});
	}
}	



function user_login(){
	jQuery('.field_error').html('');
	var email=jQuery("#login_email").val();
	var password=jQuery("#login_password").val();
	var is_error='';
	if(email==""){
		jQuery('#login_email_error').html('Please enter email');
		is_error='yes';
	}
	else {
        var email_pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Regular expression for email validation
        if (!email_pattern.test(email)) {
            jQuery('#login_email_error').html('Please enter a valid email address');
            is_error = 'yes';
        }
    }
		
	if(password==""){
		jQuery('#login_password_error').html('Please enter password');
		is_error='yes';
	}
	else if (password.length < 6 ) { // Set a minimum and maximum length
        jQuery('#login_password_error').html('Password must be between 6 long');
        is_error = 'yes';
    }
	if(is_error==''){
		jQuery.ajax({
			url:'login_submit.php',
			type:'post',
			data:'email='+email+'&password='+password,
			success:function(result){
				if(result=='wrong'){
					jQuery('.login_msg p').html('Please enter valid login details');
				}
				if(result=='valid'){
					window.location.href=window.location.href;
				}
			}	
		});
	}	
}


function manage_cart(pid,type){
	if(type=='update'){
		var qty=jQuery("#"+pid+"qty").val();
	}else{
		var qty=jQuery("#qty").val();
	}
	jQuery.ajax({
		url:'manage_cart.php',
		type:'post',
		data:'pid='+pid+'&qty='+qty+'&type='+type,
		success:function(result){
			if(type=='update' || type=='remove'){
				window.location.href=window.location.href;
			}
			jQuery('.htc__qua').html(result);
		}	
	});	
}

function sort_product_drop(cat_id,site_path){
	var sort_product_id=jQuery('#sort_product_id').val();
	window.location.href=site_path+"categories.php?id="+cat_id+"&sort="+sort_product_id;
}
jQuery('.imagezoom').imgzoom();