chemical = {};

chemical.init_actions = function () {

// Click event for adding new chemical
	$('input[data-function=add-chemical]').on('click', function( e ) {
		e.preventDefault();

		if ( e.handled !== true ) {
			load_page('admin/chemical', {
				'task' : 'addedit'
			}, chemical.form_actions );
			e.handled = true;
		}
	});

// Click event for editing an existing chemical
	$( 'tr' ).on( 'click', function( e ) {
		e.preventDefault();

		if ( e.handled !== true ) {
			load_page('admin/chemical', {
				'task'        : 'addedit',
                'chemical_id' : $( this ).data('chemical_id')
			}, chemical.form_actions );
			e.handled = true;
		}
	});

}

chemical.form_actions = function () {

// Click event for back button
	$('input[data-function=back-chemical]').on('click', function( e ) {
		e.preventDefault();

		if ( e.handled !== true ) {
			e.handled = true;
			back_page();
		}
	});

// Click event for save button
    $('input[data-function=save]').on('click', function( e ) {
		e.preventDefault();

		if ( e.handled !== true ) {
            if ( typeof $('[name=chemical_id]').val() !=='undefined' ) {
				chemical.chemical_save( $( '[name=chemical_id]' ).val() );
			} else {
				chemical.chemical_save();
			}
			e.handled = true;
		} 
	});

}

chemical.chemical_save = function ( chemical_id ) {
/**
* Chemical Save
* Takes changes from the chemical form and submits them to the server
* to be saved.
*/
    var values = {
        'task' : 'save'
    };

    $.each( $('form[name=chemical_save]').serializeArray(), function ( i, field ) {
        values[ field.name ] = field.value;
    } );

    if ( typeof chemical_id !== 'undefined' ) {
        values.chemical_id = chemical_id;
    }

    $.post('/handlers/admin/chemical.php', values, function ( result ) {

        var result_json = $.parseJSON( result );

        if ( result_json.status == 'success' ) {
            load_page( 'admin/chemical', {}, chemical.init_actions );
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
                'function' : 'chemical_save',
                'error'    : result_json.errors,
                'data'     : result_json.data
            } );
        }
    });

}