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

if ( $_GET['task'] == 'add_edit_chemical' ) { 

    $get_chemical = new jsonrpc\method( 'admin.chemical.get' );
    $get_chemical->param( 'api_token', $jsonrpc_api_token );
    $get_chemical->param( 'hash',      $_SESSION['user']['hash'] );
    $get_chemical->param( 'active', 1 );
    $get_chemical->id = $jsonrpc_client->generate_unique_id();
    $jsonrpc_client->method( $get_chemical );

    if ( isset( $_GET['chemical_id'] )) {

        $get_edit_chemical = new jsonrpc\method( 'admin.service.get_chemical' );
        $get_edit_chemical->param( 'api_token',  $jsonrpc_api_token );
        $get_edit_chemical->param( 'hash',       $_SESSION['user']['hash'] );
        $get_edit_chemical->param( 'service_id', isset( $_GET['service_id'] ) ? $_GET['service_id'] : NULL );
        $get_edit_chemical->param( 'chemical_id',isset( $_GET['chemical_id'] )? $_GET['chemical_id'] : NULL );
        $get_edit_chemical->id = $jsonrpc_client->generate_unique_id();
        $jsonrpc_client->method( $get_edit_chemical );
        
    }

    $jsonrpc_client->send();
    $result = jsonrpc\client::parse_result( $jsonrpc_client->result );
    
    if ( $result[ $get_chemical->id ]['status'] ) {
        $get_chemical_row = $result[ $get_chemical->id ]['data'];
    }

    if ( isset( $_GET['chemical_id'] )) {
        if ( $result[ $get_edit_chemical->id ]['status'] ) {
            foreach ( $result[ $get_edit_chemical->id ]['data'] as $edit_chemical ) { 
            }
        }
    }
  
    $chemical_options = [[
        'value'   => '0',
        'display' => '[Select]'
    ]];

    if ( !empty( $get_chemical_row ) ) {
        foreach ( $get_chemical_row as $chemical ) {
            $chemical_options[] = [
                'display' => $chemical['name'],
                'name'    => 'option_chemical_id',
                'value'   => $chemical['chemical_id']
            ];
        }
    }

// Build the Add email form
    echo '<form name="add_edit_service_chemicals">';
    echo form_display([
        [
            'type'  => 'hidden',
            'name'  => 'service_id',
            'value' => ( isset( $_GET['service_id'] ) ? $_GET['service_id'] : 0 )
        ],
        [
            'type'  => 'hidden',
            'name'  => 'edit_chemical_id',
            'value' => ( isset( $_GET['chemical_id'] ) ? $_GET['chemical_id'] : 0 )
        ],
        [
            'type'  => 'hidden',
            'name'  => 'job_id',
            'value' => ( isset( $_GET['job_id'] ) ? $_GET['job_id'] : 0 )
        ],
        [
            'type'  => 'hidden',
            'name'  => 'job_chemical',
            'value' => ( isset( $_GET['job_chemical'] ) ? 1 : 0 )
        ],
        [
            'type'  => 'linebreak'
        ],
        [
            'type'  => 'select',
            'label' => 'Chemical',
            'name'  => 'chemical_list',
            'selected' => ( isset( $edit_chemical['chemical_id'] ) ? $edit_chemical['chemical_id']: '' ),
            'options'  => $chemical_options,
            'class' => 'width-300px',
        ],
        [
            'type'  => 'number',
            'label' => 'Quantity',
            'class' => 'width-300px',
            'name'  => 'quantity',
            'value' => ( isset( $edit_chemical['quantity'] ) ? $edit_chemical['quantity'] : '0' )
        ],
        [
            'type'     => 'parent-container',
            'class'    => 'full-box',
            'children' => [
                [
                    'type'  => 'button',
                    'value' => 'Save',
                    'class' => 'two-button-middle chemical_service_save'
                ],
                [
                    'type'  => 'button',
                    'value' => 'Cancel',
                    'class' => 'two-button-middle chemical_service_cancel'
                ]
            ]
        ]
    ]
    , $form_templates['popup_form'] );
    echo '</form>';

    echo <<<HTML
    <script type="text/javascript">	

$(".chemical_service_save").off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();

	var chemical_id      = $('[name=chemical_list]').val();
	var edit_chemical_id = $('[name=edit_chemical_id]').val();
	var service_id       = $('[name=service_id]').val();
	var quantity         = $('[name=quantity]').val();
	var job_chemical     = $('[name=job_chemical]').val();
	var job_id           = $('[name=job_id]').val();

    if ( chemical_id == '0' ) {
        alert("Chemical required!");
        return false;
    }

	var values = {
			'task'             : 'save_chemical_service',
			'chemical_id'      : chemical_id,
			'edit_chemical_id' : edit_chemical_id,
			'service_id'       : service_id,
			'quantity'         : quantity
		};

    $.post( '/handlers/admin/chemical.php', values, function ( result ) {

    var result_json = $.parseJSON( result );

    if ( result_json.status == 'success' ) {

	create_popup('add_chemical');

       if ( job_chemical == 0 ) {
            load_page('admin/service', {
                'task' : 'addedit',
                'service_id' : service_id
            }, services.form_actions );
        } else {
            load_page( 'job', {
                'task'     : 'job_open',
                'job_idtr' : job_id
            }, job.form_actions );

        }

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
            'function' : 'chemical_service_save',
            'error'    : result_json.errors,
            'data'     : result_json.data
        } );
    }

    } );
	
});

$(".chemical_service_cancel").off().on( 'click', function( e ) {
	e.preventDefault();
	e.stopPropagation();
	create_popup( 'add_chemical' );
});

</script>

HTML;
}

?>