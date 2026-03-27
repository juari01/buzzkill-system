<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

// Close session writing
	session_write_close();

	// Common start
	include( "{$_SERVER['DOCUMENT_ROOT']}/../components/start.php" );

// Don't allow calling this handler directly
	if ( $_SERVER['REQUEST_METHOD'] != 'GET' ) {
		die( $_messages['no_direct_calls'] );
	}

// Setup the JSON-RPC client
	$jsonrpc_client = new jsonrpc\client();
	$jsonrpc_client->server( $config->get( 'jsonrpc\main\server' ));

	include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/customer/comcustomernote.php" );
	require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );

	if ( $_GET['task'] == 'add_note' ) {
		
		// Build the note form
		echo '<form name="add-note">';
		echo form_display([

			[
				'type'  => 'hidden',
				'name'  => 'customer_id',
				'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
			],
			[
				'type'  => 'textarea',
				'label' => 'Note',
				'class' => 'width-300px',
				'name'  => 'customer_note',
				'value' => ''
			],
			[
				'type'     => 'parent-container',
				'class'    => 'full-box',
				'children' => [
					[
						'type'  => 'button',
						'value' => 'Save',
						'class' => 'two-button-middle add-note-save',
						'data'  => [
							[
								'name'  => 'function',
								'value' => 'add-note-save'
							]
						]
					],
					[
						'type'  => 'button',
						'value' => 'Cancel',
						'class' => 'two-button-middle add-note-cancel',
						'data'  => [
							[
								'name'  => 'function',
								'value' => 'add-note-cancel'
							]
						]
					]
				]
			]
		], $form_templates['popup_form'])
		. js_bind_element(
			'input[data-function=add-note-save]',
			'customer_add_note_save()',
			'click'
		)
		. js_bind_element(
			'input[data-function=add-note-cancel]',
			'create_popup( "add-note" )',
			'click'
		) ;
		echo '</form>';

		echo <<<HTML
<script type="text/javascript">	

$( ".add-note-save" ).off().on( 'click', function( e ) {

	e.preventDefault();
	e.stopPropagation();

	var customer_id   = $( '[name=customer_id]' ).val();
	var customer_note = $( '[name=customer_note]' ).val();

	var values = {
		'task'        : 'save_customer_note',
		'customer_id' : customer_id,
		'note_id'     : 0,
		'note'        : customer_note
	};

	$.post( '/handlers/customer.php', values, function ( result ) {

		var result_json = $.parseJSON( result );

		if ( result_json.status == 'success' ) {

			var customer_id = $( '[name=customer_id]' ).val();
			
			create_popup( 'add-note' );

			load_page('customer', {
				'task' : 'addedit',
				'customer_id' : customer_id

			}, customer.form_actions );

		} else if ( result_json.status == 'error' ) {
			let error_msg = '';

			if ( result_json.errors instanceof Array ) {
				for ( let i = 0; i < result_json.errors.length; i++ ) {
					error_msg += result_json.errors[ i ];
				}
			} else {
				error_msg = result_json.errors
			}

			alert( error_msg );
		} else {
			error_handler({
				'function' : 'note_save',
				'error'    : result_json.errors,
				'data'     : result_json.data
			});
		}
	});	
});

$( ".add-note-cancel" ).off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	
	create_popup( 'add-note' );
});


</script>
HTML;

	} else if ( $_GET['task'] == 'add-edit-email' ) {

		if ( isset( $_GET['email_id'] )) {

			$get_email = new jsonrpc\method( 'customer.get_email' );
			$get_email->param( 'api_token',  $jsonrpc_api_token );
			$get_email->param( 'hash',       $_SESSION['user']['hash'] );
			$get_email->param( 'customer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
			$get_email->param( 'email_id', isset( $_GET['email_id'] ) ? $_GET['email_id'] : NULL );
			$get_email->id = $jsonrpc_client->generate_unique_id();
			$jsonrpc_client->method( $get_email );
		}

		$jsonrpc_client->send();
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

		$primary = 0;
		
		if ( isset( $_GET['email_id'] )) {

			if (  $result[ $get_email->id ]['status'] ) {
				$email = $result[ $get_email->id ]['data'][0];
			}

			$primary = ( int ) $email['primary'];
		}

			
		// Build the email form
		echo '<form name="add-edit-email">';
		echo form_display( array(

			array(
				'type'  => 'hidden',
				'name'  => 'email_id',
				'value' => ( isset( $_GET['email_id'] ) ? $_GET['email_id'] : 0 )
			),
			array(
				'type'  => 'hidden',
				'name'  => 'customer_id',
				'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
			),
			array(
				'type'  => 'text',
				'label' => 'Email',
				'class' => 'width-300px',
				'name'  => 'customer_email',
				'value' => ( isset( $email['email'] ) ? $email['email'] : '' )
			),
			array(
				'type'  => 'checkbox',
				'options' => [
							[
								'display' => 'Primary',
								'name'	=> 'primary',				
								'value'   =>  ( $primary ? 1 : 0 ),
								'checked' =>  ( $primary ? TRUE : FALSE )

							]
						]
					),
			array(
				'type'     => 'parent-container',
				'class'    => 'full-box',
				'children' => array(
					array(
						'type'  => 'button',
						'value' => 'Save',
						'class' => 'two-button-middle add-edit-email-save'
					),
					array(
						'type'  => 'button',
						'value' => 'Cancel',
						'class' => 'two-button-middle add-edit-email-cancel'
					)
				)
			)
		)
		, $form_templates['popup_form'] );
		echo '</form>';
		// 	}
		// }
		echo <<<HTML
<script type="text/javascript">	

$(".add-edit-email-save").off().on( 'click', function( e ) {

	// $("input[name=nameGoesHere]").val();

	if ($("input[name=primary]").is(':checked')) {
		var primary_isCheck = 1;
	}	else {
		var primary_isCheck = 0;
	}

	e.preventDefault();
	e.stopPropagation();

	var customer_id    = $( '[name=customer_id]' ).val();
	var email_id       = $( '[name=email_id]' ).val();
	var customer_email = $( '[name=customer_email]' ).val();
	var primary 	   = primary_isCheck

	var values = {
			'task'        : 'save_customer_email',
			'customer_id' : customer_id,
			'email_id'    : email_id,
			'email'       : customer_email,
			'primary'     : primary
		};

		$.post( '/handlers/customer.php', values, function ( result ) {

var result_json = $.parseJSON( result );

if ( result_json.status == 'success' ) {

	var customer_id = $( '[name=customer_id]' ).val();
	
	create_popup( 'add-edit-email' );

	load_page('customer', {
		'task' : 'addedit',
		'customer_id' : customer_id

	}, customer.form_actions );


} else if ( result_json.status == 'error' ) {
	let error_msg = '';

	if ( result_json.errors instanceof Array ) {
		for ( let i = 0; i < result_json.errors.length; i++ ) {
			error_msg += result_json.errors[ i ];
		}
	} else {
		error_msg = result_json.errors
	}

	alert( error_msg );
} else {
	error_handler( {
		'function' : 'email_save',
		'error'    : result_json.errors,
		'data'     : result_json.data
	} );
}

} );
	
});

$(".add-edit-email-cancel").off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	
	create_popup( 'add-edit-email' );

});

</script>
HTML;


	} else if ( $_GET['task'] == 'add_edit-phone' ) {

		if (isset( $_GET['phone_id'] )) {

			$get_phone = new jsonrpc\method( 'customer.get_phone_number' );
			$get_phone->param( 'api_token',  $jsonrpc_api_token );
			$get_phone->param( 'hash',       $_SESSION['user']['hash'] );
			$get_phone->param( 'customer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
			$get_phone->param( 'phone_id', isset( $_GET['phone_id'] ) ? $_GET['phone_id'] : NULL );
			$get_phone->id = $jsonrpc_client->generate_unique_id();
			$jsonrpc_client->method( $get_phone );

		}


		$get_phone_type = new jsonrpc\method( 'customer.get_phone_type' );
		$get_phone_type->param( 'api_token',  $jsonrpc_api_token );
		$get_phone_type->param( 'hash',       $_SESSION['user']['hash'] );
		$get_phone_type->param( 'type_id',  isset( $_GET['type_id'] ) ? $_GET['type_id'] : NULL );
		$get_phone_type->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_phone_type );

		$jsonrpc_client->send();
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );
		

		if ( $result[ $get_phone_type->id ]['status'] ) {
			$phone_type_rows = $result[ $get_phone_type->id ]['data'];
		}

		$sms_authorized = 0;

		if ( isset( $_GET['phone_id'] )) {

			if ( $result[ $get_phone->id ]['status'] ) {
				foreach ( $result[ $get_phone->id ]['data'] as $phone ) {
					
				}
			}

			$sms_authorized = (int)$phone['is_sms_authorized'];

		}
		
		$type_options = array( array(
            'value'   => '0',
            'display' => '[Select]'
        ) );

		if ( !empty( $phone_type_rows ) ) {
			foreach ( $phone_type_rows as $type ) {
				$type_options[] = [
					'display' => $type['name'],
					'name'    => 'type_id',
					'value'   => $type['type_id']
				];
			}
		}

		// Build the Add email form
		echo '<form name="add_edit-phone">';
		echo form_display( array(

			array(
				'type'  => 'hidden',
				'name'  => 'customer_id',
				'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
			),
			array(
				'type'  => 'hidden',
				'name'  => 'phone_id',
				'value' => ( isset( $_GET['phone_id'] ) ? $_GET['phone_id'] : 0 )
			),
			array(
				'type'  => 'number',
				'label' => 'Phone Number',
				'class' => 'width-300px',
				'name'  => 'phone_number',
				'value' => ( isset( $phone['phone_number'] ) ? $phone['phone_number'] : '' )
			),
			array(
				'type'  => 'select',
				'label' => 'Type',
				'name'  => 'type_id',
				'selected' => ( isset( $phone['type_id'] ) ? $phone['type_id']: '' ),
				'options'  =>$type_options,
				'class' => 'width-300px',
			),
			array(
				'type'  => 'checkbox',
				'options' => [
							[
								'display' => 'SMS Authorize',
								'name'	=> 'is_sms_authorized',
								'value'   => ( $sms_authorized )  ? 1 : 0 ,
								'checked' => ( $sms_authorized )  ? TRUE : FALSE 

							]
						]
				),
			array(
				'type'     => 'parent-container',
				'class'    => 'full-box',
				'children' => array(
					array(
						'type'  => 'button',
						'value' => 'Save',
						'class' => 'two-button-middle add_edit-phone-save'
					),
					array(
						'type'  => 'button',
						'value' => 'Cancel',
						'class' => 'two-button-middle add_edit-phone-cancel'
					)
				)
			)
		)
		, $form_templates['popup_form'] );
		echo '</form>';

		echo <<<HTML
<script type="text/javascript">	

$(".add_edit-phone-save").off().on( 'click', function( e ) {

	e.preventDefault();
	e.stopPropagation();

	if ($("input[name=is_sms_authorized]").is(':checked')) {
		var is_sms_isCheck = 1;
	}	else {
		var is_sms_isCheck = 0;
	}

	var customer_id    = $( '[name=customer_id]' ).val();
	var phone_id   	   = $( '[name=phone_id]' ).val();
	var customer_phone = $( '[name=phone_number]' ).val();
	var type_id        = $( '[name=type_id]' ).val();
	var sms_isCheck    = is_sms_isCheck;

	var values = {
			'task'           : 'save_customer_phone',
			'customer_id'    : customer_id,
			'phone_id'       : phone_id,
			'phone_number'   : customer_phone,
			'type_id'        : type_id,
			'is_sms_isCheck' : sms_isCheck
		};

		$.post( '/handlers/customer.php', values, function ( result ) {

var result_json = $.parseJSON( result );

if ( result_json.status == 'success' ) {

	var customer_id = $( '[name=customer_id]' ).val();
	
	create_popup( 'add_edit-phone' );

	load_page('customer', {
		'task' : 'addedit',
		'customer_id' : customer_id

	}, customer.form_actions );


} else if ( result_json.status == 'error' ) {
	let error_msg = '';

	if ( result_json.errors instanceof Array ) {
		for ( let i = 0; i < result_json.errors.length; i++ ) {
			error_msg += result_json.errors[ i ];
		}
	} else {
		error_msg = result_json.errors
	}

	alert( error_msg );
} else {
	error_handler( {
		'function' : 'phone_save',
		'error'    : result_json.errors,
		'data'     : result_json.data
	} );
}

} );
	
});

$(".add_edit-phone-cancel").off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	
	create_popup( 'add_edit-phone' );

});

</script>
HTML;
		
} else if ( $_GET['task'] == 'add_edit-address' ) {

	if ( isset( $_GET['address_id'] )) {

		$get_address = new jsonrpc\method( 'customer.get_customer_address' );
		$get_address->param( 'api_token',   $jsonrpc_api_token );
		$get_address->param( 'hash',        $_SESSION['user']['hash'] );
		$get_address->param( 'customer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
		$get_address->param( 'address_id',  isset( $_GET['address_id'] ) ? $_GET['address_id'] : NULL );
		$get_address->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_address );

	}

	
	if ( isset( $_GET['make_mailing_billing'] )) {

		$get_property = new jsonrpc\method( 'customer.get_linkproperty' );
		$get_property->param( 'api_token', $jsonrpc_api_token );
		$get_property->param( 'hash',      $_SESSION['user']['hash'] );
		$get_property->param( 'linkcustomer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
		$get_property->param( 'linkproperty_id', isset( $_GET['property_id'] ) ? $_GET['property_id'] : NULL );
		$get_property->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_property );
		
	}

	$get_state = new jsonrpc\method( 'property.get_state' );
	$get_state->param( 'api_token', $jsonrpc_api_token );
	$get_state->param( 'hash',      $_SESSION['user']['hash'] );
	$get_state->param( 'state_id',  isset( $_GET['state_id'] ) ? $_GET['state_id'] : NULL );
	$get_state->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_state );

	$get_address_type = new jsonrpc\method( 'customer.get_address_type' );
	$get_address_type->param( 'api_token',  $jsonrpc_api_token );
	$get_address_type->param( 'hash',       $_SESSION['user']['hash'] );
	$get_address_type->param( 'type_id',  isset( $_GET['type_id'] ) ? $_GET['type_id'] : NULL );
	$get_address_type->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_address_type );

	$jsonrpc_client->send();
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );
	

	if ( isset( $_GET['address_id'] )) {
	
		if ( $result[ $get_address->id ]['status'] ) {
			$addresses = $result[ $get_address->id ]['data'];
			foreach ($addresses as $address ) {
			}
		}
	}

	if ( isset( $_GET['make_mailing_billing'] )) {
		if ( $result[ $get_property->id ]['status'] ) {
			$property_rows = $result[ $get_property->id ]['data'];
			foreach ( $property_rows as $property ) {
			}
		}
	}

	
	if ( $result[ $get_state->id ]['status'] ) {
		$state_rows = $result[ $get_state->id ]['data'];
	}
	
	if ( $result[ $get_address_type->id ]['status'] ) {
		$address_type_rows = $result[ $get_address_type->id ]['data'];
	}	


	$state_options = array( array(
		'value'   => '0',
		'display' => '[Select]'
	) );

	if ( !empty( $state_rows ) ) {
	foreach ( $state_rows as $state ) {
		$state_options[] = [
			'display' => $state['state'],
			'name'    => 'state',
			'value'   => $state['state_id']
		];
	}
	}

	if ( !empty( $address_type_rows ) ) {
		foreach ( $address_type_rows as $type ) {
			$type_options[] = [
				'display' => $type['name'],
				'name'    => 'type_id',
				'value'   => $type['type_id']
			];
		}
	}

	// Build the Add email form
	echo '<form name="add_edit-phone">';
	echo form_display( array(

		array(
			'type'  => 'hidden',
			'name'  => 'customer_id',
			'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
		),
		array(
			'type'  => 'hidden',
			'name'  => 'address_id',
			'value' => ( isset( $_GET['address_id'] ) ? $_GET['address_id'] : 0 )
		),
		array(
			'type'  => 'text',
			'label' => 'Address 1',
			'class' => 'width-300px',
			'name'  => 'address1',
			'value' => ( isset( $address['address1'] ) ? $address['address1']: '' ) . ( isset( $property['address1'] ) ? $property['address1']: '' )
		),
		array(
			'type'  => 'text',
			'label' => 'Address 2',
			'class' => 'width-300px',
			'name'  => 'address2',
			'value' => ( isset( $address['address2'] ) ? $address['address2']: '' ) . ( isset( $property['address2'] ) ? $property['address2']: '' )
		),
		array(
			'type'  => 'text',
			'label' => 'City',
			'class' => 'width-300px',
			'name'  => 'city',
			'value' => ( isset( $address['city'] ) ? $address['city']: '' ) . ( isset( $property['city'] ) ? $property['city']: '' )
		),
		array(
			'type'  => 'select',
			'label' => 'State',
			'name'  => 'state_id',
			'selected' => ( isset( $address['state_id'] ) ? $address['state_id']: '' ) . ( isset( $property['state_id'] ) ? $property['state_id']: '' ),
			'options'  =>$state_options,
			'class' => 'width-300px',
		),
		array(
			'type'  => 'number',
			'label' => 'Zip',
			'class' => 'width-300px',
			'name'  => 'zip',
			'value' => ( isset( $address['zip'] ) ? $address['zip']: '' ) . ( isset( $property['zip'] ) ? $property['zip']: '' )
		),
		array(
			'type'  => 'select',
			'label' => 'Type',
			'name'  => 'type_id',
			'selected' => ( isset( $address['type_id'] ) ? $address['type_id']: '' ) . ( isset( $_GET['make_mailing_billing'] ) ? $_GET['make_mailing_billing']: '' ),
			'options'  =>$type_options,
			'class' => 'width-300px',
		),

		array(
			'type'     => 'parent-container',
			'class'    => 'full-box',
			'children' => array(
				array(
					'type'  => 'button',
					'value' => 'Save',
					'class' => 'two-button-middle add_edit-address-save'
				),
				array(
					'type'  => 'button',
					'value' => 'Cancel',
					'class' => 'two-button-middle add_edit-address-cancel'
				)
			)
		)
	)
	, $form_templates['popup_form'] );
	echo '</form>';

	echo <<<HTML
<script type="text/javascript">	

$(".add_edit-address-save").off().on( 'click', function( e ) {

e.preventDefault();
e.stopPropagation();

var customer_id = $( '[name=customer_id]' ).val();
var address_id  = $( '[name=address_id]' ).val();
var address1 	= $( '[name=address1]' ).val();
var address2 	= $( '[name=address2]' ).val();
var city 		= $( '[name=city]' ).val();
var state_id 	= $( '[name=state_id]' ).val();
var zip         = $( '[name=zip]' ).val();
var type_id     = $( '[name=type_id]' ).val();



if ( !address1 ) {
	alert("Missing Address 1!");
	return false;
} else if ( !city ) {
	alert("Missing City!");
	return false;
} else if ( state_id == 0 ) {
	alert("Missing State!");
	return false;
} else if ( !zip ) {
	alert("Missing Zip!");
	return false;
} 

var values = {
		'task'           : 'save_customer_address',
		'customer_id'    : customer_id,
		'address_id'     : address_id,
		'address1'       : address1,
		'address2'       : address2,
		'city'      	 : city,
		'state_id'       : state_id,
		'zip'      		 : zip,
		'type_id'        : type_id
	};

	$.post( '/handlers/customer.php', values, function ( result ) {

var result_json = $.parseJSON( result );

if ( result_json.status == 'success' ) {

var customer_id = $( '[name=customer_id]' ).val();

create_popup( 'add_edit-address' );

load_page('customer', {
	'task' : 'addedit',
	'customer_id' : customer_id

}, customer.form_actions );


} else if ( result_json.status == 'error' ) {
let error_msg = '';

if ( result_json.errors instanceof Array ) {
	for ( let i = 0; i < result_json.errors.length; i++ ) {
		error_msg += result_json.errors[ i ];
	}
} else {
	error_msg = result_json.errors
}

alert( error_msg );
} else {
error_handler( {
	'function' : 'address_save',
	'error'    : result_json.errors,
	'data'     : result_json.data
} );
}

} );

});

$(".add_edit-address-cancel").off().on( 'click', function( e ) {
e.preventDefault();
e.stopPropagation();

create_popup( 'add_edit-address' );

});

</script>
HTML;
	
} else if ( $_GET['task'] == 'edit_remarks' ) {

	if ( isset( $_GET['customer_id'] ) ) {

		$get_customer = new jsonrpc\method( 'customer.get' );
		$get_customer->param( 'api_token',  $jsonrpc_api_token );
		$get_customer->param( 'hash',       $_SESSION['user']['hash'] );
		$get_customer->param( 'customer_id',$_GET['customer_id'] );
		$get_customer->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_customer );
	
	}

	$jsonrpc_client->send();

	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( isset( $_GET['customer_id'] ) && $result[ $get_customer->id ]['status'] ) {

		$customers = $result[ $get_customer->id ]['data'];

		foreach ( $customers as $customer ) { 

			$customer_remarks= $customer['remarks'];

		}	

	}

	// Build the note form
	echo '<form name="edit-remarks">';
	echo form_display( array(

		array(
			'type'  => 'hidden',
			'name'  => 'customer_id',
			'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
		),
		array(
			'type'  => 'textarea',
			'label' => 'Remarks',
			'class' => 'width-300px',
			'name'  => 'remarks-edit',
			'value' =>  ( isset( $_GET['customer_id'] ) ? $customer_remarks : '' )
		),
		array(
			'type'     => 'parent-container',
			'class'    => 'full-box',
			'children' => array(
				array(
					'type'  => 'button',
					'value' => 'Save',
					'class' => 'two-button-middle remarks-save'
				),
				array(
					'type'  => 'button',
					'value' => 'Cancel',
					'class' => 'two-button-middle remarks-cancel'
					)
			)
		)
	)
	, $form_templates['popup_form'] );
	echo '</form>';

	echo <<<HTML
<script type="text/javascript">	

$(".remarks-save").off().on( 'click', function( e ) {

	e.preventDefault();
	e.stopPropagation();

	var customer_id   = $( '[name=customer_id]' ).val();
	var customer_remarks = $( '[name=remarks-edit]' ).val();

	var values = {
			'task'        : 'save_customer_remarks',
			'customer_id' : customer_id,
			'remarks'     : customer_remarks
		};

		$.post( '/handlers/customer.php', values, function ( result ) {

var result_json = $.parseJSON( result );

if ( result_json.status == 'success' ) {

	var customer_id = $( '[name=customer_id]' ).val();
	
	create_popup( 'edit_remarks' );

	load_page('customer', {
		'task' : 'addedit',
		'customer_id' : customer_id

	}, customer.form_actions );


} else if ( result_json.status == 'error' ) {
	let error_msg = '';

	if ( result_json.errors instanceof Array ) {
		for ( let i = 0; i < result_json.errors.length; i++ ) {
			error_msg += result_json.errors[ i ];
		}
	} else {
		error_msg = result_json.errors
	}

	alert( error_msg );
} else {
	error_handler( {
		'function' : 'remarks_save',
		'error'    : result_json.errors,
		'data'     : result_json.data
	} );
}

} );
	
});

$(".remarks-cancel").off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	
	create_popup( 'edit_remarks' );

});



</script>
HTML;


} else if ( $_GET['task'] == 'add_edit_zone' ) { 

	$get_zone = new jsonrpc\method( 'admin.zone.get' );
	$get_zone->param( 'api_token', $jsonrpc_api_token );
	$get_zone->param( 'hash',      $_SESSION['user']['hash'] );
	$get_zone->id = $jsonrpc_client->generate_unique_id();

	$jsonrpc_client->method( $get_zone );
	$jsonrpc_client->send(); 
		
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	if ( $result[ $get_zone->id ]['status'] ) {
		$get_zone_rows = $result[ $get_zone->id ]['data'];
	}

	$zone_options = [[
		'value'   => 0,
		'display' => '[Select]'
	]];

	if ( !empty( $get_zone_rows ) ) {
		foreach ( $get_zone_rows as $zone ) {
			$zone_options[] = [
				'display' => $zone['zone_name'],
				'name'    => 'zone_id',
				'value'   => $zone['zone_id']
			];
		}
	}

	// Build the add zone form
	echo '<form name="add_edit-zone">';
	echo form_display( [

		[
			'type'  => 'hidden',
			'name'  => 'customer_id',
			'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
		],
		[
			'type'  => 'select',
			'label' => '',
			'name'  => 'selected_zone',
			'selected' => ( isset( $_GET['zone_id'] ) ? $_GET['zone_id']: '' ),
			'options'  =>$zone_options,
			'class' => 'width-300px',
		],
		[
			'type'     => 'parent-container',
			'class'    => 'full-box',
			'children' => [
				[
					'type'  => 'button',
					'value' => 'Save',
					'class' => 'two-button-middle add_edit-zone-save'
				],
				[
					'type'  => 'button',
					'value' => 'Cancel',
					'class' => 'two-button-middle add_edit-zone-cancel'
				]
			]
		]
	]
	, $form_templates['popup_form'] );
	echo '</form>';
	
	echo <<<HTML
<script type="text/javascript">	

	$(".add_edit-zone-save").off().on( 'click', function( e ) {
		e.preventDefault();
		e.stopPropagation();
		
		var customer_id = $('[name=customer_id]').val();
		var zone_id   	= $('[name=selected_zone]').val();

		var values = {
			'task'           : 'save_customer_zone',
			'customer_id'    : customer_id,
			'zone_id'        : zone_id
		};

		$.post( '/handlers/customer.php', values, function ( result ) {

var result_json = $.parseJSON( result );

if ( result_json.status == 'success' ) {

	var customer_id = $( '[name=customer_id]' ).val();
	
	create_popup( 'edit_zone' );

	load_page('customer', {
		'task' 		  : 'addedit',
		'customer_id' : customer_id

	}, customer.form_actions );


} else if ( result_json.status == 'error' ) {
	let error_msg = '';

	if ( result_json.errors instanceof Array ) {
		for ( let i = 0; i < result_json.errors.length; i++ ) {
			error_msg += result_json.errors[ i ];
		}
	} else {
		error_msg = result_json.errors
	}

	alert( error_msg );
} else {
	error_handler( {
		'function' : 'zone_save',
		'error'    : result_json.errors,
		'data'     : result_json.data
	} );
}

} );

	});	

	$(".add_edit-zone-cancel").off().on( 'click', function( e ) {
		e.preventDefault();
		e.stopPropagation();
		
		create_popup( 'edit_zone' );
	});			

</script>
HTML;
} else if ( $_GET['task'] == 'edit-flagnotes' ) { 

	if ( isset( $_GET['customer_id'] )) {

		$get_customer = new jsonrpc\method( 'customer.get' );
		$get_customer->param( 'api_token',  $jsonrpc_api_token );
		$get_customer->param( 'hash',       $_SESSION['user']['hash'] );
		$get_customer->param( 'customer_id',$_GET['customer_id'] );
		$get_customer->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_customer );
	
	}

	$jsonrpc_client->send();

	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( isset( $_GET['customer_id'] ) && $result[ $get_customer->id ]['status'] ) {

		$customers = $result[ $get_customer->id ]['data'];

		foreach ( $customers as $customer ) { 

			$customer_flagnotes= $customer['flag_note'];

		}	

	}

	// Build flag notes form
	echo '<form name="edit-flagnotes">';
	echo form_display( [

		[
			'type'  => 'hidden',
			'name'  => 'customer_id',
			'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
		],
		[
			'type'  => 'textarea',
			'label' => 'Flag Notes',
			'class' => 'width-300px',
			'name'  => 'flagnotes-edit',
			'value' =>  ( isset( $_GET['customer_id'] ) ? $customer_flagnotes : '' )
		],
		[
			'type'     => 'parent-container',
			'class'    => 'full-box',
			'children' => [
				[
					'type'  => 'button',
					'value' => 'Save',
					'class' => 'two-button-middle flagnotes-save'
				],
				[
					'type'  => 'button',
					'value' => 'Cancel',
					'class' => 'two-button-middle flagnotes-cancel'
				]
			]
		]
	]
	, $form_templates['popup_form'] );
	echo '</form>';

	echo <<<HTML
<script type="text/javascript">	

$(".flagnotes-save").off().on( 'click', function( e ) {

	e.preventDefault();
	e.stopPropagation();

	var customer_id   	   = $( '[name=customer_id]' ).val();
	var customer_flagnotes = $( '[name=flagnotes-edit]' ).val();

	var values = {
			'task'        : 'save_customer_flagnotes',
			'customer_id' : customer_id,
			'flag_note'   : customer_flagnotes
		};

		$.post( '/handlers/customer.php', values, function ( result ) {

var result_json = $.parseJSON( result );

if ( result_json.status == 'success' ) {

	var customer_id = $( '[name=customer_id]' ).val();
	
	create_popup( 'edit_flag_note' );

	load_page('customer', {
		'task' : 'addedit',
		'customer_id' : customer_id

	}, customer.form_actions );


} else if ( result_json.status == 'error' ) {
	let error_msg = '';

	if ( result_json.errors instanceof Array ) {
		for ( let i = 0; i < result_json.errors.length; i++ ) {
			error_msg += result_json.errors[ i ];
		}
	} else {
		error_msg = result_json.errors
	}

	alert( error_msg );
} else {
	error_handler( {
		'function' : 'remarks_save',
		'error'    : result_json.errors,
		'data'     : result_json.data
	} );
}

} );
	
});

$(".flagnotes-cancel").off().on('click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	
	create_popup( 'edit_flag_note' );

});



</script>
HTML;

} else if ( $_GET['task'] == 'add_edit-subscription' ) {

	$get_link_property = new jsonrpc\method( 'customer.get_linkproperty' );
	$get_link_property->param( 'api_token', $jsonrpc_api_token );
	$get_link_property->param( 'hash',      $_SESSION['user']['hash'] );
	$get_link_property->param( 'linkcustomer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
	$get_link_property->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_link_property );

	if ( isset( $_GET['subscription_id'] )) {

		$get_subscription = new jsonrpc\method( 'customer.get_subscription' );
		$get_subscription->param( 'api_token', $jsonrpc_api_token );
		$get_subscription->param( 'hash',      $_SESSION['user']['hash'] );
		$get_subscription->param( 'customer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
		$get_subscription->param( 'subscription_id', isset( $_GET['subscription_id'] ) ? $_GET['subscription_id'] : NULL );
		$get_subscription->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_subscription );

	}

	$get_service_subscrption = new jsonrpc\method( 'customer.get_service_subscription' );
	$get_service_subscrption->param( 'api_token',  $jsonrpc_api_token );
	$get_service_subscrption->param( 'hash',       $_SESSION['user']['hash'] );
	$get_service_subscrption->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_service_subscrption );

	$jsonrpc_client->send();
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );


	if ( $result[ $get_link_property->id ]['status'] ) {
		$get_link_property_rows = $result[ $get_link_property->id ]['data'];
	}
	
	if ( $result[ $get_service_subscrption->id ]['status'] ) {
		$service_subscription_rows = $result[ $get_service_subscrption->id ]['data'];
	}

	$active_subs = 1;

	if ( isset( $_GET['subscription_id'] )) {
	//Subscription data
		if ( $result[ $get_subscription->id ]['status'] ) {
			$subscriptions_edit = $result[ $get_subscription->id ]['data']['subscription_rows_e'];
			$active_subs = (int)$subscriptions_edit['active'];
		}	

	}

	$subscription_options = array( array(
		'value'   => '0',
		'display' => '[Select]'
	) );

	$property_options = array( array(
		'value'   => '0',
		'display' => '[Select]'
	) );

	if ( !empty( $get_link_property_rows ) ) {
		foreach ( $get_link_property_rows as $link_property ) {

			$property_options[] = [
				'class'   => 'subscription_property',
				'display' => $link_property['name'],
				'value'   => $link_property['property_id']
			];
		}
	}

	if ( !empty( $service_subscription_rows ) ) {
		foreach ( $service_subscription_rows as $service_subscription ) {

			$subscription_id 	= $service_subscription['subscription_id'];
			$service_name    	= $service_subscription['service_name'];
			$subscription_name  = $service_subscription['subscription_name'];
			$subscription_count = $service_subscription['count'];
			$subscription_price = $service_subscription['price'];

			switch ( $service_subscription['unit'] ) {
				case "d":
					$subscription_unit = "Day(s)";
				  break;
				case "w":
					$subscription_unit = "Week(s)";
				  break;
				case "m":
					$subscription_unit = "Month(s)";
				  break;
				case "y":
					$subscription_unit = "Year(s)";
				break;
				default:
					$subscription_unit = '';
			  }

			$subscription_all = $service_name." / ". $subscription_name." / Every: ".$subscription_count." ".$subscription_unit ;

			$subscription_options[] = [
				'class' => $subscription_unit,
				'display' => $subscription_all,
				'value'   => $subscription_id
			];
		}
	}

// WEEK
	$week_start_end= [[
		'value'   => '',
		'display' => '[Select]'
	]];

	$days_week = [
		'Sunday',
		'Monday',
		'Tuesday',
		'Wednesday',
		'Thursday',
		'Friday',
		'Saturday '
	];

	foreach ( $days_week as $day ) {	

		$week_start_end[]= [
			'value'   =>  date("N", strtotime( $day )),
			'display' =>$day
		];
	}

// MONTH
	$month_start_end= [[
		'value'   => '',
		'display' => '[Select]'
	]];

	$month_values = [];
	for( $i=1; $i<=31; $i++ )
	{
		$month_values +=  [ $i => $i ];
	}

	foreach ( $month_values as $month_value ) {
			
		$month_start_end[]= [
			'value'   => $month_value,
			'display' =>$month_value
		];
	}

// YEAR
$year_start_end= [[
	'value'   => '',
	'display' => '[Select]'
]];

$months = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
    'July ',
    'August',
    'September',
    'October',
    'November',
    'December'
];

$month_num = 1;
foreach ( $months as $month ) {
			
	$year_start_end[]= [
		'value'   => $month_num,
		'display' =>$month
	];

	$month_num += 1;
}

	echo '<form name="add-subscription">';
	echo form_display( array(

		array(
			'type'  => 'hidden',
			'name'  => 'customer_id',
			'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
		),
		array(
			'type'  => 'hidden',
			'name'  => 'xref_unit',
			'value' => ( isset( $_GET['subscription_id'] ) ? $subscriptions_edit['unit'] : '' ),
		),
		array(
			'type'  => 'hidden',
			'name'  => 'xref_subscription_id',
			'value' => ( isset( $_GET['subscription_id'] ) ? $subscriptions_edit['subscription_id'] : 0 ),
		),
		array(
			'type'  => 'hidden',
			'name'  => 'd_w_m_y',
			'value' => ( isset( $_GET['subscription_id'] ) ? $subscriptions_edit['unit'] : 0 )
		),
		array(
			'type'  => 'linebreak',
		),
		array(
			'type'  => 'select',
			'label' => 'Property',
			'name'  => 'property_id',
			'selected' => ( isset( $subscriptions_edit['property_id'] ) ? $subscriptions_edit['property_id']: '' ),
			'options'  =>$property_options,
			'class' => 'width-300px subscription_id',
		),
		array(
			'type'  => 'select',
			'label' => 'Subscription',
			'name'  => 'subscription_id',
			'selected' => ( isset( $_GET['subscription_id'] ) ? $_GET['subscription_id']: '' ),
			'options'  =>$subscription_options,
			'class' => 'width-300px subscription_id',
		),
		array(
			'type'     => 'parent-container',
			'class'    => 'week_container',
			'children' => array(
				array(
					'type'  => 'select',
					'label' => 'Start Day ',
					'name'  => 'start_day',
					'selected' =>( isset( $_GET['subscription_id'] ) ?  $subscriptions_edit['start_day'] : 0 ),
					'options'  =>$week_start_end,
					'class' => 'width-300px',
				),
				array(
					'type'  => 'select',
					'label' => 'End Day',
					'name'  => 'end_day',
					'selected' =>( isset( $_GET['subscription_id'] ) ?  $subscriptions_edit['end_day'] : 0 ),
					'options'  =>$week_start_end,
					'class' => 'width-300px',
				),
			)
		),
		array(
			'type'     => 'parent-container',
			'class'    => 'month_container',
			'children' => array(
				array(
					'type'  => 'select',
					'label' => 'Start Date',
					'name'  => 'start_date',
					'selected' =>( isset( $_GET['subscription_id'] ) ?  $subscriptions_edit['start_date'] : 0 ),
					'options'  =>$month_start_end,
					'class' => 'width-300px',
				),
				array(
					'type'  => 'select',
					'label' => 'End Date',
					'name'  => 'end_date',
					'selected' =>( isset( $_GET['subscription_id'] ) ?  $subscriptions_edit['end_date'] : 0 ),
					'options'  =>$month_start_end,
					'class' => 'width-300px',
				),
			)
		),
		array(
			'type'     => 'parent-container',
			'class'    => 'year_container',
			'children' => array(
				array(
					'type'  => 'select',
					'label' => 'Start Month',
					'name'  => 'start_month',
					'selected' =>( isset( $_GET['subscription_id'] ) ?  $subscriptions_edit['start_month'] : 0 ),
					'options'  =>$year_start_end,
					'class' => 'width-300px',
				),
				array(
					'type'  => 'select',
					'label' => 'End Month',
					'name'  => 'end_month',
					'selected' =>( isset( $_GET['subscription_id'] ) ?  $subscriptions_edit['end_month'] : 0 ),
					'options'  =>$year_start_end,
					'class' => 'width-300px',
				),
			)
		),
		array(
				'type'  => 'text',
				'label' => 'Price',
				'class' => 'float_only width-300px',
				'name'  => 'price',
				'value' =>  ( isset( $_GET['subscription_id'] ) ? $subscriptions_edit['price'] : '' ),
		),
		array(
			'type'  => 'checkbox',
			'options' => [
							[
								'display' => 'Active',
								'name'	  => 'active',
								'value'   => ( $active_subs )  ? 1 : 0 ,
								'checked' => ( $active_subs )  ? TRUE : FALSE 
							]
					]
		),
		array(
			'type'     => 'parent-container',
			'class'    => 'full-box',
			'children' => array(
				array(
					'type'  => 'button',
					'value' => 'Save',
					'class' => 'two-button-middle add_edit-subs-save'
				),
				array(
					'type'  => 'button',
					'value' => 'Cancel',
					'class' => 'two-button-middle add_edit-subscription-cancel'
				)
			)
		)
	)
	, $form_templates['popup_form'] );

	echo '</form>';
	echo <<<HTML

<script type="text/javascript">

	$('.float_only').keypress(function(event) {
		if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
		event.preventDefault();
		}
	});


	$('.week_container').hide();
	$('.month_container').hide();
	$('.year_container').hide();
	
	var xref_unit  = $('[name=xref_unit]').val();

	if ( xref_unit == "w" ) {
		$('.week_container').show();
	}
	if ( xref_unit == "m" ) {
		$('.month_container').show();
	}
	if ( xref_unit == "y" ) {
		$('.year_container').show();
	}
	
	
	$(".subscription_id").change(function(){

		var subscription_id_price = $('[name=subscription_id]').val();
		var values = {
			'task': 'get_subscription_price',
			'subscription_id': subscription_id_price		
		}

		$.post('/handlers/customer.php', values, function(result) {
			
			var result_json = $.parseJSON(result);
			if (result_json.status == 'success') {

				$('[name=price]').val(result_json.data);
	
			} else if (result_json.status == 'error') {
				let error_msg = '';
				if (result_json.errors instanceof Array) {
					for (let i = 0; i < result_json.errors.length; i++) {
						error_msg += result_json.errors[i];
					}
				} else {
					error_msg = result_json.errors
				}
				alert(error_msg);
			} else {
				error_handler({
					'function': 'subcription_price_error',
					'error': result_json.errors,
					'data': result_json.data
				});
			}
		});


	
		var has_day     = "Day(s)";
		var has_week    = "Week(s)";
		var has_month   = "Month(s)";
		var has_year    = "Year(s)";
		var has_select  = "[Select]";

		var unit  = $(this).find(':selected').text();

		var day_true    = ( unit.indexOf( has_day )   !== -1 ); 
		var week_true   = ( unit.indexOf( has_week )  !== -1 ); 
		var month_true  = ( unit.indexOf( has_month ) !== -1 ); 
		var year_true   = ( unit.indexOf( has_year )  !== -1 ); 
		var select_true = ( unit.indexOf( has_select )!== -1 ); 
		
		if ( day_true || select_true ) {
			$('[name=d_w_m_y]').val('d');
			$('.week_container').hide();
			$('.month_container').hide();
			$('.year_container').hide();

			$('[name=start_day]').val('');
			$('[name=end_day]').val('');

			$('[name=start_date]').val('');
			$('[name=end_date]').val('');

			$('[name=start_month]').val('');
			$('[name=end_month]').val('');

		}
		if ( week_true ) {
			$('[name=d_w_m_y]').val('w');
			$('.week_container').show();
			$('.month_container').hide();
			$('.year_container').hide();

			$('[name=start_day]').val('');
			$('[name=end_day]').val('');

			$('[name=start_date]').val('');
			$('[name=end_date]').val('');
			
			$('[name=start_month]').val('');
			$('[name=end_month]').val('');
		}
		if ( month_true ) {
			$('[name=d_w_m_y]').val('m');
			$('.week_container').hide();
			$('.month_container').show();
			$('.year_container').hide();

			$('[name=start_day]').val('');
			$('[name=end_day]').val('');

			$('[name=start_date]').val('');
			$('[name=end_date]').val('');
			
			$('[name=start_month]').val('');
			$('[name=end_month]').val('');
		}
		if ( year_true ) {
			$('[name=d_w_m_y]').val('y');
			$('.week_container').hide();
			$('.month_container').hide();
			$('.year_container').show();

			$('[name=start_day]').val('');
			$('[name=end_day]').val('');

			$('[name=start_date]').val('');
			$('[name=end_date]').val('');
			
			$('[name=start_month]').val('');
			$('[name=end_month]').val('');
		}
		
});

	$(".add_edit-subs-save").off().on('click', function(e) {
		e.preventDefault();
		e.stopPropagation();
		if ($("input[name=active]").is(':checked')) {
			var active = 1;
		} else {
			var active = 0;
		}

		var d_w_m_y = $('[name=d_w_m_y]').val();
		var customer_id = $('[name=customer_id]').val();
		var property_id = $('[name=property_id]').val();
		var subscription_id = $('[name=subscription_id]').val();
		var xref_subscription_id = $('[name=xref_subscription_id]').val();

		var start_day = $('[name=start_day]').val();
		var end_day   = $('[name=end_day]').val();

		var start_date = $('[name=start_date]').val();
		var end_date   = $('[name=end_date]').val();

		var start_month = $('[name=start_month]').val();
		var end_month   = $('[name=end_month]').val();

		var price     = $('[name=price]').val();
		var active    = active;

		if ( property_id === "0" ) {
			alert("Please select Property!");

			return false;
		} 

		if ( subscription_id === "0" ) {
			alert("Please select Subscription!");

			return false;
		} 

		var values = {
			'task': 'save_customer_subscription',
			'd_w_m_y': d_w_m_y,
			'customer_id': customer_id,
			'property_id': property_id,
			'subscription_id': subscription_id,
			'xref_subscription_id': xref_subscription_id,

			'start_day': start_day,
			'end_day': end_day,

			'start_date': start_date,
			'end_date': end_date,

			'start_month': start_month,
			'end_month': end_month,

			'price':  price,
			'active': active
		};
		$.post('/handlers/customer.php', values, function(result) {
			
			var result_json = $.parseJSON(result);
			if (result_json.status == 'success') {
				var customer_id = $('[name=customer_id]').val();
				create_popup('add_edit-subscription');
				load_page('customer', {
					'task': 'addedit',
					'customer_id': customer_id
				}, customer.form_actions);
			} else if (result_json.status == 'error') {
				let error_msg = '';
				if (result_json.errors instanceof Array) {
					for (let i = 0; i < result_json.errors.length; i++) {
						error_msg += result_json.errors[i];
					}
				} else {
					error_msg = result_json.errors
				}
				alert(error_msg);
			} else {
				error_handler({
					'function': 'subscription_save',
					'error': result_json.errors,
					'data': result_json.data
				});
			}
		});
	});
	$(".add_edit-subscription-cancel").off().on('click', function(e) {
		e.preventDefault();
		e.stopPropagation();
		create_popup('add_edit-subscription');
	});
</script>
HTML;

} else if ( $_GET['task'] == "add_edit_profile" ) { 

	if ( isset( $_GET['payment_id'] ) ) {
		$get_adn_payment = new jsonrpc\method('customer.get_adn_payment_profile');
		$get_adn_payment->param( 'api_token', 	$jsonrpc_api_token );
		$get_adn_payment->param( 'hash',     	$_SESSION['user']['hash'] );
		$get_adn_payment->param( 'customer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
		$get_adn_payment->param( 'profile_id',  isset( $_GET['profile_id'] )  ? $_GET['profile_id']  : NULL );
		$get_adn_payment->param( 'payment_id',  isset( $_GET['payment_id'] )  ? $_GET['payment_id']  : NULL );
		$get_adn_payment->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_adn_payment );

		$get_payment_profile = new jsonrpc\method('customer.get_payment_profile');
		$get_payment_profile->param( 'api_token', 	$jsonrpc_api_token );
		$get_payment_profile->param( 'hash',      	$_SESSION['user']['hash'] );
		$get_payment_profile->param( 'customer_id', isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : NULL );
		$get_payment_profile->param( 'payment_id',  isset( $_GET['payment_id'] )  ? $_GET['payment_id']  : NULL );
		$get_payment_profile->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $get_payment_profile );
	
		$jsonrpc_client->send();
		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );



		if ( $result[ $get_adn_payment->id ]['status'] ) {	

			$adn_first_name  	  = $result[ $get_adn_payment->id ]['data']['first_name'];
			$adn_last_name   	  = $result[ $get_adn_payment->id ]['data']['last_name'];
			$adn_company     	  = $result[ $get_adn_payment->id ]['data']['company'];
			$adn_address     	  = $result[ $get_adn_payment->id ]['data']['address'];
			$adn_city        	  = $result[ $get_adn_payment->id ]['data']['city'];
			$adn_state       	  = $result[ $get_adn_payment->id ]['data']['state'];
			$adn_zip      	 	  = $result[ $get_adn_payment->id ]['data']['zip'];
			$adn_country     	  = $result[ $get_adn_payment->id ]['data']['country'];
			$adn_card_number 	  = $result[ $get_adn_payment->id ]['data']['card_number'];
			$adn_card_expire_date = $result[ $get_adn_payment->id ]['data']['expiration_date'];
			$adn_card_type 		  = $result[ $get_adn_payment->id ]['data']['card_type'];
		}

		if ( $result[ $get_payment_profile->id ]['status'] ) {
			$payments = $result[ $get_payment_profile->id ]['data'];

			foreach ( $payments as $payment ) {
				$card_expire = $payment['expire'];
			}
		}
	}

// Build the profile form
echo '<form autocomplete="off" name="add-profile">';

echo form_display([
	[
		'type'  => 'hidden',
		'name'  => 'customer_id',
		'value' => ( isset( $_GET['customer_id'] ) ? $_GET['customer_id'] : 0 )
	],
	[
		'type'  => 'hidden',
		'name'  => 'profile_id',
		'value' => ( isset( $_GET['profile_id'] ) ? $_GET['profile_id'] : '' )
	],
	[
		'type'  => 'hidden',
		'name'  => 'payment_id',
		'value' => ( isset( $_GET['payment_id'] ) ? $_GET['payment_id'] : '' )
	],
	[
		'type'  => 'hidden',
		'name'  => 'card_expire',
		'value' => ( isset( $card_expire ) ? $card_expire : '' )
	],
	[
		'type'  => 'text',
		'label' => 'First Name',
		'class' => 'width-250px',
		'name'  => 'adn_first_name',
		'value' => ( isset( $adn_first_name ) ? $adn_first_name : '' )
	],
	[
		'type'  => 'text',
		'label' => 'Last Name',
		'class' => 'width-250px',
		'name'  => 'adn_last_name',
		'value' => ( isset( $adn_last_name ) ? $adn_last_name : '' )
	],
	[
		'type'  => 'text',
		'label' => 'Company',
		'class' => 'width-250px',
		'name'  => 'company',
		'value' => ( isset( $adn_company ) ? $adn_company : '' )
	],
	[
		'type'  => 'text',
		'label' => 'Address',
		'class' => 'width-250px',
		'name'  => 'address',
		'value' => ( isset( $adn_address ) ? $adn_address : '' )
	],
	[
		'type'  => 'text',
		'label' => 'City',
		'class' => 'width-250px',
		'name'  => 'city',
		'value' => ( isset( $adn_city ) ? $adn_city : '' )
	],
	[
		'type'  => 'text',
		'label' => 'State',
		'class' => 'width-250px',
		'name'  => 'state',
		'value' => ( isset( $adn_state ) ? $adn_state : '' )
	],
	[
		'type'  => 'text',
		'label' => 'Zip',
		'class' => 'width-250px',
		'name'  => 'zip',
		'value' => ( isset( $adn_zip ) ? $adn_zip : '' )
	],
	[
		'type'  => 'text',
		'label' => 'Country',
		'class' => 'width-250px',
		'name'  => 'country',
		'value' => ( isset( $adn_country ) ? $adn_country : '' )
	],
	[
		'type'  => 'text',
		'label' => 'Card Number',
		'class' => 'width-250px',
		'name'  => 'card_number',
		'value' => ( isset( $adn_card_number ) ? $adn_card_number : '' )
	],
	[
		'type'  => 'text',
		'label' => 'Expiration Date',
		'class' => 'width-250px',
		'name'  => 'expiration_date',
		'placeholder' => 'MM/YY',
		'value' => ( isset( $adn_card_expire_date ) ? $adn_card_expire_date : '' )
	],
	[
		'type'  => 'hidden',
		'label' => 'Card Type',
		'class' => 'width-250px',
		'name'  => 'card_type',
		'value' => ( isset( $adn_card_type ) ? $adn_card_type : '' )
	],
	[
		'type'     => 'parent-container',
		'class'    => 'full-box',
		'children' => [
			[
				'type'  => 'button',
				'value' => 'Save',
				'class' => 'two-button-middle add-profile-save'
			],
			[
				'type'  => 'button',
				'value' => 'Cancel',
				'class' => 'two-button-middle add-profile-cancel'
			]
		]
	]
], $form_templates['popup_form']);
echo '</form>';

	echo <<<HTML
<script type="text/javascript">	

$('[name=card_number]').off().on('click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	$('[name=card_number]').removeAttr('readonly');
});
$('[name=expiration_date]').off().on('click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	$('[name=expiration_date]').removeAttr('readonly');
});

$(".add-profile-save").off().on('click', function( e ) {
	e.preventDefault();
	e.stopPropagation();

	
	$('[name=card_number]').prop("readonly",true);
	$('[name=expiration_date]').prop("readonly",true);

	Save_payment();
});

	function Save_payment() {
		
	var customer_id     = $('[name=customer_id]').val();
	var profile_id      = $('[name=profile_id]').val();
	var payment_id      = $('[name=payment_id]').val();
	var first_name      = $('[name=adn_first_name]').val();
	var last_name       = $('[name=adn_last_name]').val();
	var company         = $('[name=company]').val();
	var address         = $('[name=address]').val();
	var city      	    = $('[name=city]').val();
	var state      	    = $('[name=state]').val();
	var zip      	    = $('[name=zip]').val();
	var country         = $('[name=country]').val();
	var card_number     = $('[name=card_number]').val();
	var expiration_date = $('[name=expiration_date]').val();
	var card_expire 	= $('[name=card_expire]').val();
	var card_type 		= $('[name=card_type]').val();

	if ( company ) {
		custmer_type = "business";
	} else {
		custmer_type = "individual";
	}

	var values = { 
		'task' 		   	  : 'save_customer_payment',
		'customer_id'     : customer_id,
		'profile_id' 	  : profile_id,
		'payment_id' 	  : payment_id,
		'custmer_type' 	  : custmer_type,
		'first_name' 	  : first_name,
		'last_name' 	  : last_name,
		'company' 	      : company,
		'address' 	      : address,
		'city' 	     	  : city,
		'state' 	      : state,
		'zip' 	     	  : zip,
		'country' 	      : country,
		'card_number' 	  : card_number,
		'expiration_date' : expiration_date,
		'card_expire' 	  : card_expire,
		'card_type' 	  : card_type
	}

	$.post( '/handlers/customer.php', values, function ( result ) {

		var result_json = $.parseJSON( result );

		if ( result_json.status == 'success' ) {

			var customer_id = $( '[name=customer_id]' ).val();
			
			create_popup( 'add_edit_profile' );

			load_page('customer', {
				'task' : 'addedit',
				'customer_id' : customer_id

			}, customer.form_actions );

		} else if ( result_json.status == 'error' ) {
			let error_msg = '';

			if ( result_json.errors instanceof Array ) {
				for ( let i = 0; i < result_json.errors.length; i++ ) {
					error_msg += result_json.errors[ i ];
				}
			} else {
				error_msg = result_json.errors
			}

			alert( error_msg );
		} else {
			error_handler({
				'function' : 'profile_save',
				'error'    : result_json.errors,
				'data'     : result_json.data
			});
		}
	});
}


$(".add-profile-cancel").off().on('click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	
	create_popup('add_edit_profile');
});

</script>
HTML;
}

?>
