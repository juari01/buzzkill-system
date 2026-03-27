services = {};

services.init_actions = function () {

	$('input[data-function=add-service]').on('click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			load_page( 'admin/service', {
				'task' : 'addedit'
			}, services.form_actions );
			e.handled = true;
		}
	});

	$('tr').on('click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			load_page( 'admin/service', {
				'task'         : 'addedit',
				'service_id' : $( this ).data( 'service_id' )
			}, services.form_actions );
			e.handled = true;
		}
	} );
}

services.form_actions = function () {

	$('.float_only').keypress(function(event) {
		if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
		  event.preventDefault();
		}
	  });
	  
// Click event for back button
	$('input[data-function=back-service]').on('click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;
			back_page();
		}
	});

	$( 'input[data-function=save]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			if ( typeof $( '[name=service_id]' ).val() !== 'undefined' ) {
				services.services_save( $( '[name=service_id]' ).val() );
			} else {
				services.services_save();
			}
			e.handled = true;
		}
	} );

	$(".add_chemical_service").off().on('click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

		var service_id = $('[name=service_id]').val();

		create_popup('add_chemical', {
			'close'  : true,
			'height' : '300px',
			'title'  : 'Add Chemical',
			'url'    : '/ajax/service.php?task=add_edit_chemical&service_id='+ service_id,
			'width'  : '480px'
		});
	});

	$(".edit-chemical-by-id").off().on( 'click', function( e ) {
		e.preventDefault();
		e.stopPropagation();

		var service_id 		 = $('[name=service_id]').val();
		var edit_chemical_id = $('[name=edit_chemical_id]').val();
		var chemical_id 	 = $(this).attr('data-id');

		create_popup( 'add_chemical', {
			'close'  : true,
			'height' : '300px',
			'title'  : 'Edit chemical',
			'url'    : '/ajax/service.php?task=add_edit_chemical&chemical_id='+ chemical_id + '&service_id='+ service_id + '&edit_chemical_id='+ edit_chemical_id,
			'width'  : '480px'
		});

	});

}

services.services_save = function ( service_id ) {
/**
* services Save
* Takes changes from the services form and submits them to the server
* to be saved.
*/
	var values = {
		'task' : 'save'
	};


	$.each( $( 'form[name=service_save]' ).serializeArray(), function ( i, field ) {
		values[ field.name ] = field.value;
	} );

	if ( typeof service_id !== 'undefined' ) {
		values.service_id = service_id;
	}

	$.post( '/handlers/admin/service.php', values, function ( result ) {

		var result_json = $.parseJSON( result );

		if ( result_json.status == 'success' ) {
			load_page( 'admin/service', {}, services.init_actions );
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
				'function' : 'services_save',
				'error'    : result_json.errors,
				'data'     : result_json.data
			} );
		}

	} );
}
