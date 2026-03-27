subscriptions = {};

subscriptions.init_actions = function () {

	$( 'input[data-function=add-subscription]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			load_page( 'admin/subscription', {
				'task' : 'addedit'
			}, subscriptions.form_actions );

			e.handled = true;
		}
	} );


	$( 'tr' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			load_page( 'admin/subscription', {
				'task'         : 'addedit',
				'subscription_id' : $( this ).data( 'subscription_id' )
			}, subscriptions.form_actions );

			e.handled = true;
		}
	} );
}

subscriptions.form_actions = function () {

	$('.float_only').keypress(function(event) {
		if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
		  event.preventDefault();
		}
	  });

// Click event for back button
	$( 'input[data-function=back-subscription]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;

			back_page();
		}
	} );

	$( 'input[data-function=save]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {

			if ( typeof $( '[name=subscription_id]' ).val() !== 'undefined' ) {

				subscriptions.subscriptions_save( $( '[name=subscription_id]' ).val() );
			} else {

				subscriptions.subscriptions_save();
			}

			e.handled = true;
		}
	} );
	
	$('.numbers_only').keypress(function (e) {
		if (String.fromCharCode(e.keyCode).match(/[^0-9]/g)) return false;
	 });
}

subscriptions.subscriptions_save = function ( subscription_id ) {
/**
* subscriptions Save
* Takes changes from the subscriptions form and submits them to the server
* to be saved.
*/
	var values = {
		'task' : 'save'
	};



	$.each( $( 'form[name=subscription_save]' ).serializeArray(), function ( i, field ) {
		values[ field.name ] = field.value;
	} );

	if ( typeof subscription_id !== 'undefined' ) {
		values.subscription_id = subscription_id;
	}

    var service = [];
    // Get the selected services
	$( 'input:checkbox[name=service]:checked' ).each( function () {
		service.push( $( this ).val() );
	} );

	values.service = service;

	$.post( '/handlers/admin/subscription.php', values, function ( result ) {

		var result_json = $.parseJSON( result );

		if ( result_json.status == 'success' ) {
			load_page( 'admin/subscription', {}, subscriptions.init_actions );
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
				'function' : 'subscriptions_save',
				'error'    : result_json.errors,
				'data'     : result_json.data
			} );
		}

	} );
}
