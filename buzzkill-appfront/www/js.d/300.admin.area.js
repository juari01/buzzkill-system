areas = {};

areas.init_actions = function () {

	$( 'input[data-function=add-area]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			load_page( 'admin/area', {
				'task' : 'addedit'
			}, areas.form_actions );

			e.handled = true;
		}
	} );


	$( 'tr' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			load_page( 'admin/area', {
				'task'         : 'addedit',
				'area_id' : $( this ).data( 'area_id' )
			}, areas.form_actions );

			e.handled = true;
		}
	} );
}

areas.form_actions = function () {
// Click event for back button
	$( 'input[data-function=back-area]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {
			e.handled = true;

			back_page();
		}
	} );

	$( 'input[data-function=save]' ).on( 'click', function( e ) {
		e.preventDefault();
		if ( e.handled !== true ) {

			if ( typeof $( '[name=area_id]' ).val() !== 'undefined' ) {

				areas.areas_save( $( '[name=area_id]' ).val() );
			} else {

				areas.areas_save();
			}

			e.handled = true;
		}
	} );
}

areas.areas_save = function ( area_id ) {
/**
* areas Save
* Takes changes from the areas form and submits them to the server
* to be saved.
*/
	var values = {
		'task' : 'save'
	};


	$.each( $( 'form[name=area_save]' ).serializeArray(), function ( i, field ) {
		values[ field.name ] = field.value;
	} );

	if ( typeof area_id !== 'undefined' ) {
		values.area_id = area_id;
	}

	$.post( '/handlers/admin/area.php', values, function ( result ) {

		var result_json = $.parseJSON( result );

		if ( result_json.status == 'success' ) {
			load_page( 'admin/area', {}, areas.init_actions );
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
				'function' : 'areas_save',
				'error'    : result_json.errors,
				'data'     : result_json.data
			} );
		}

	} );
}
