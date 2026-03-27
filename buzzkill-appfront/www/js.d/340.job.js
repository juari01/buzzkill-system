job = {};

job.init_actions  = function () { 

    $(".open_job_by_id").off().on('click', function( e ) {
		e.preventDefault();
        e.stopPropagation();
     
        load_page( 'job', {
            'task'     : 'job_open',
            'job_idtr' : $( this ).data('id')
        }, job.form_actions );
        e.handled = true;
	});

    $(".edit_job_by_id").off().on('click', function( e ) {
		e.preventDefault();
		e.stopPropagation();
     
        load_page( 'job', {
            'task'     : 'addedit',
            'job_idtr' : $( this ).data('id')
        }, job.form_actions );
        e.handled = true;     
	});

    $(".delete-job-by-id").off().on('click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

		var job_id = $( this ).data('id');
		var remove ="Remove Job?";
		
		if ( confirm( remove ) == true ) {

			load_page('job', {
				'delete_job'    : true,
				'job_id'        : job_id
			}, 
            job.init_actions );
		}
	});

    $('input[data-function=add-job]').on('click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			load_page( 'job', {
				'task' : 'addedit'
			}, job.form_actions );

			e.handled = true;
		}
	} );



    $('input[data-function=job_map]').on('click', function( e ) {
		e.preventDefault();

         var user_id = $( this ).data('id');

		if ( e.handled !== true ) {
			load_page( 'job', {
				'task' : 'job_map',
                'user_id' : user_id
			}, job.form_actions );

			e.handled = true;
		}
	} );

    
    if( typeof window.job === 'undefined' ) {
		window.job = {};
	}

}

job.form_actions = function () {	

    jQuery('#startjob').datetimepicker({
        onShow:function( ct ){
            this.setOptions({
            //    maxDate:jQuery('#endjob').val()?jQuery('#endjob').val():false
            })
        },
    });
    
    jQuery('#endjob').datetimepicker({
        onShow:function( ct ){
            this.setOptions({
                // minDate:jQuery('#startjob').val()?jQuery('#startjob').val():false
            })
        },
    });



    $(".complete_job").off().on('click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

        var job_id = $('[name=job_id]').val();

        if ( confirm("Are you sure?") == true ) {
            load_page('job', {
				'task'        : 'job_open',
				'job_idtr'    : job_id,
                'complete_job': true
			}, 
             job.form_actions );
		}

    });

    $(".add_chemical_job").off().on('click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

		var job_id = $('[name=job_id]').val();

		create_popup('add_chemical', {
			'close'  : true,
			'height' : '300px',
			'title'  : 'Add Chemical',
			'url'    : '/ajax/job.php?task=add_edit_job_chemical&job_id='+ job_id,
			'width'  : '480px'
		});
	});

    $(".edit_chemical_job").off().on('click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

		var job_id           = $('[name=job_id]').val();
        var edit_chemical_id = $('[name=edit_chemical_id]').val();
		var chemical_id 	 = $(this).attr('data-id');

		create_popup('add_chemical', {
			'close'  : true,
			'height' : '300px',
			'title'  : 'Add Chemical',
			'url'    : '/ajax/job.php?task=add_edit_job_chemical&job_id='+ job_id +'&chemical_id='+ chemical_id + '&edit_chemical_id='+ edit_chemical_id,
			'width'  : '480px'
		});
	});

    $(".remove_job_chemical_by_id").off().on('click', function( e ) {
        e.preventDefault();
		e.stopPropagation();

        var job_id      = $('[name=job_id]').val();
        var chemical_id = $(this).attr('data-id');
        var remove      = "Are you sure?";

        if ( confirm( remove ) == true ) {
            load_page( 'job', {
                'task'           : 'job_open',
                'job_idtr'       : job_id,
                'chemical_id'    : chemical_id,
                'remove_chemical': true
            }, job.form_actions );
        }
    });
    
    $(".select-job-user-by-id").off().on('click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

        if ( $("input[name=complete]").is(':checked') ) {
            var complete = 1;
        }	else {
            var complete = 0;
        }

        var job_id 		        = $( '[name=job_id]' ).val();
        var user_id 		    = $( '[name=user_id]' ).val();
        var job_customer_id     = $( '[name=customer_id]' ).val();
        var job_property_id     = $( '[name=property_id]' ).val();
        var job_customer_name   = $( '[name=job_customer_name]' ).val();
        var job_profile_id      = $( '[name=payment_profile_id]' ).val();
        var job_adn_profile  = $( '[name=job_adn_profile]' ).val();
        var job_payment_profile = $( '[name=job_payment_profile]' ).val();
        var job_property_name   = $( '[name=job_property_name]' ).val();
        var job_service_id      = $( '[name=service_id]' ).val();
        var job_service_name    = $( '[name=job_service]' ).val();
        var job_price           = $( '[name=job_price]' ).val();
        var job_start           = $( '[name=start]' ).val();
        var job_end             = $( '[name=end]' ).val();

		load_page('job', {

            'task' 			   : 'job_select_user',
            'job_id'		   : job_id,
            'user_id'		   : user_id,
            'job_customer_id'  : job_customer_id,
            'job_property_id'  : job_property_id,
            'job_customer_name': job_customer_name,
            'job_profile_id'   : job_profile_id,
            'job_adn_profile'  : job_adn_profile,
            'job_payment_profile' : job_payment_profile,
            'job_property_name': job_property_name,
            'job_service_id'   : job_service_id,
            'job_service_name' : job_service_name,
            'job_price'        : job_price,
            'job_start'        : job_start,
            'job_end'          : job_end,
            'job_complete'     : complete

		}, job.form_actions );

	});

    $(".select-job-customer-by-id").off().on( 'click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

        if ( $("input[name=complete]").is(':checked') ) {
            var complete = 1;
        }	else {
            var complete = 0;
        }

        var job_id 		      = $( '[name=job_id]' ).val();
        var job_user_id 	  = $( '[name=user_id]' ).val();
        var job_service_id    = $( '[name=service_id]' ).val();
        var job_profile_id    = $( '[name=payment_profile_id]' ).val();
        var job_adn_profile   = $( '[name=job_payment_profile]' ).val();
        var job_user_name     = $( '[name=job_user_name]' ).val();
        var job_service_name  = $( '[name=job_service]' ).val();
        var job_price         = $( '[name=job_price]' ).val();
        var job_start         = $( '[name=start]' ).val();
        var job_end           = $( '[name=end]' ).val();

		load_page('job', {

            'task' 				: 'job_select_customer',
            'job_id'		    : job_id,
            'job_user_id'		: job_user_id,
            'job_service_id'    : job_service_id,
            'job_profile_id'    : job_profile_id,
            'job_adn_profile'   : job_adn_profile,
            'job_user_name'     : job_user_name,
            'job_service_name'  : job_service_name,
            'job_price'         : job_price,
            'job_start'         : job_start,
            'job_end'           : job_end,
            'job_complete'      : complete

		}, job.form_actions );

	});

    $(".select-job-payment-profile").off().on( 'click', function( e ) {
        e.preventDefault();
		e.stopPropagation();

        if ( $("input[name=complete]").is(':checked') ) {
            var complete = 1;
        }	else {
            var complete = 0;
        }

        var job_id 		      = $( '[name=job_id]' ).val();
        var job_user_id 	  = $( '[name=user_id]' ).val();
        var job_customer_id   = $( '[name=customer_id]' ).val();
        var job_property_id   = $( '[name=property_id]' ).val();
        var job_profile_id    = $( '[name=payment_profile_id]' ).val();
        var job_adn_profile   = $( '[name=job_payment_profile]' ).val();
        var job_user_name     = $( '[name=job_user_name]' ).val();
        var job_customer_name = $( '[name=job_customer_name]' ).val();
        var job_property_name = $( '[name=job_property_name]' ).val();
        var job_service_id    = $( '[name=service_id]' ).val();
        var job_service_name  = $( '[name=job_service]' ).val();
        var job_price         = $( '[name=job_price]' ).val();
        var job_start         = $( '[name=start]' ).val();
        var job_end           = $( '[name=end]' ).val();

		load_page('job', {

            'task' 			   : 'job_select_payment_profile',
            'job_id'		   : job_id,
            'job_user_id'	   : job_user_id,
            'job_customer_id'  : job_customer_id,
            'job_property_id'  : job_property_id,
            'job_profile_id'   : job_profile_id,
            'job_user_name'    : job_user_name,
            'job_customer_name': job_customer_name,
            'job_adn_profile'  : job_adn_profile,
            'job_property_name': job_property_name,
            'job_service_id'   : job_service_id,
            'job_service_name' : job_service_name,
            'job_price'        : job_price,
            'job_start'        : job_start,
            'job_end'          : job_end,
            'job_complete'     : complete

		}, job.form_actions );  
    });

    $(".select-job-property-by-id").off().on('click', function( e ) {
        e.preventDefault();
        e.stopPropagation();

        if ( $("input[name=complete]").is(':checked') ) {
            var complete = 1;
        }	else {
            var complete = 0;
        }

        var job_id 		        = $( '[name=job_id]' ).val();
        var job_user_id 	    = $( '[name=user_id]' ).val();
        var job_customer_id     = $( '[name=customer_id]' ).val();
        var job_profile_id      = $( '[name=payment_profile_id]' ).val();
        var job_service_id      = $( '[name=service_id]' ).val();
        var job_profile_id      = $( '[name=payment_profile_id]' ).val();
        var job_adn_profile     = $( '[name=job_adn_profile]' ).val();
        var job_payment_profile = $( '[name=job_payment_profile]' ).val();
        var job_user_name       = $( '[name=job_user_name]' ).val();
        var job_customer_name   = $( '[name=job_customer_name]' ).val();
        var job_service_name    = $( '[name=job_service]' ).val();
        var job_price           = $( '[name=job_price]' ).val();
        var job_start           = $( '[name=start]' ).val();
        var job_end             = $( '[name=end]' ).val();

        load_page('job', {
            
            'task' 				 : 'job_select_property',
            'job_id'		     : job_id,
            'job_user_id'		 : job_user_id,
            'job_customer_id'    : job_customer_id,
            'job_profile_id'     : job_profile_id,
            'job_service_id'     : job_service_id,
            'job_profile_id'     : job_profile_id,
            'job_adn_profile'    : job_adn_profile,
            'job_user_name'      : job_user_name,
            'job_adn_profile'    : job_adn_profile,
            'job_payment_profile': job_payment_profile,
            'job_customer_name'  : job_customer_name,
            'job_service_name'   : job_service_name,
            'job_price'          : job_price,
            'job_start'          : job_start,
            'job_end'            : job_end,
            'job_complete'       : complete

        }, job.form_actions );

    });

    $(".select-job-service-by-id").off().on( 'click', function( e ) {
        e.preventDefault();
        e.stopPropagation();

        if ($("input[name=complete]").is(':checked')) {
            var complete = 1;
        }	else {
            var complete = 0;
        }

        var job_id 		         = $( '[name=job_id]' ).val();
        var job_user_id 	     = $( '[name=user_id]' ).val();
        var job_customer_id      = $( '[name=customer_id]' ).val();
        var job_property_id      = $( '[name=property_id]' ).val();
        var job_profile_id       = $( '[name=payment_profile_id]' ).val();
        var job_adn_profile      = $( '[name=job_adn_profile]' ).val();
        var job_payment_profile  = $( '[name=job_payment_profile]' ).val();
        var job_user_name        = $( '[name=job_user_name]' ).val();
        var job_customer_name    = $( '[name=job_customer_name]' ).val();
        var job_payment          = $( '[name=job_payment_profile]' ).val();
        var job_property_name    = $( '[name=job_property_name]' ).val();

        var job_start    = $( '[name=start]' ).val();
        var job_end      = $( '[name=end]' ).val();

        load_page('job', {
            
            'task' 				 : 'job_select_services',
            'job_id'		     : job_id,
            'job_user_id' 		 : job_user_id,
            'job_customer_id'    : job_customer_id,
            'job_property_id'    : job_property_id,
            'job_profile_id'     : job_profile_id,
            'job_adn_profile'    : job_adn_profile,
            'job_payment_profile': job_payment_profile,
            'job_user_name' 	 : job_user_name,
            'job_customer_name'  : job_customer_name,
            'job_payment'        : job_payment,
            'job_property_name'  : job_property_name,
            'job_start'          : job_start,
            'job_end'            : job_end,
            'job_complete'       : complete

        }, job.form_actions );
    }); 

    $( ".back_add_edit" ).off().on( 'click', function( e ) {

		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;

             load_page( "job", {}, job.init_actions );
             
		}
	} );


    $( 'input[data-function=save]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {

			if ( typeof $( '[name=job_id]' ).val() !== 'undefined' ) {

				job.job_save( $( '[name=job_id]' ).val() );
			} else {

				job.job_save();
			}

			e.handled = true;
		}
	} );
}

    job.job_save = function ( job_id ) {
    /**
    * job Save
    * Takes changes from the job form and submits them to the server
    * to be saved.
    */


    if ($("input[name=complete]").is(':checked')) {
		var complete = 1;
	}	else {
		var complete = 0;
	}

    var job_id      = $( '[name=job_id]' ).val();
    var user_id     = $( '[name=user_id]' ).val();
    var customer_id = $( '[name=customer_id]' ).val();
    var payment_id  = $( '[name=payment_profile_id]' ).val();
    var property_id = $( '[name=property_id]' ).val();
    var service_id  = $( '[name=service_id]' ).val();
    var price       = $( '[name=job_price]' ).val();
    var start       = $( '[name=start]' ).val();
    var end         = $( '[name=end]' ).val();

    if ( customer_id == "" ) {
        alert("Missing customer");
        return false;
    }
    if ( property_id == "" ) {
        alert("Missing property");
        return false;
    }
    if ( service_id == "" ) {
        alert("Missing service");
        return false;
    } 
    if ( start == "" ) {
        alert("Missing start");
        return false;
    } 
   
    // if ( start > end ) {
    //     alert("Start date must be less than to End date");
    //     return false;
    // } 
 
        var values = {
            'task'        : 'save',
            'job_id'      : job_id,
            'user_id'     : user_id,
            'customer_id' : customer_id,
            'payment_id'  : payment_id,
            'property_id' : property_id,
            'service_id'  : service_id,      
            'price'       : price,
            'start'       : start,
            'end'         : end,
            'complete'    : complete
        };
    
        $.post( '/handlers/job.php', values, function ( result ) {
    
            var result_json = $.parseJSON( result );
    
            if ( result_json.status == 'success' ) {
                load_page( 'job', {}, job.init_actions );
            } else if ( result_json.status == 'error' ) {
                let error_msg = '';
    
                if ( result_json.errors instanceof Array ) {
                    for ( let i = 0; i < result_json.errors.length; i++ ) {
                        error_msg += result_json.errors[ i ] + "\n";
                    }
                } else {
                    error_msg = result_json.errors
                }
    
                alert( error_msg );
            } else {
                error_handler( {
                    'function' : 'job_save',
                    'error'    : result_json.errors,
                    'data'     : result_json.data
                } );
            }
    
        } );
    }