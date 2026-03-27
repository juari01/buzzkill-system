<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form; 

// Close session writing
session_write_close();

if ( isset( $_POST['chemical_id'] )) {
    $get_chemical = new jsonrpc\method('admin.chemical.get');
    $get_chemical->param('api_token',  $jsonrpc_api_token );
    $get_chemical->param('hash',       $_SESSION['user']['hash'] );
    $get_chemical->param('chemical_id',$_POST['chemical_id'] );
    $get_chemical->id = $jsonrpc_client->generate_unique_id();

    $jsonrpc_client->method( $get_chemical );
}

// Send request to JSON-RPC
$jsonrpc_client->send();

try {

    $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

// Get jsonrpc results
    if ( isset( $_POST['chemical_id'] ) && $result[ $get_chemical->id ]['status'] ) {
        $chemical = $result[ $get_chemical->id ]['data'][0];
    }

    require( $_SERVER['DOCUMENT_ROOT'] . '/../templates/form.php' );
    $chemical_from = new Form( $form_templates['main_form'] );
    
    $chemical_from->add_element( new Element('text', [
        'label' => 'Chemical',
        'name'  => 'name',
        'value' => ( isset( $chemical['name'] ) ? $chemical['name'] : '' ),
        'class' => 'width-300px label-required'
    ] ));

    $chemical_from->add_element( new Element( 'linebreak', [] ));
    $chemical_from->add_element( new Element( 'checkbox', [
        'label'   => 'Active',
        'options' => [
            [
                'display' => 'Active',
                'name'    => 'active',
                'value'   => 1,
                'checked' => ( isset( $chemical['active'] ) && $chemical['active'] == 1 || !isset( $_POST['chemical_id'] ) ? TRUE : FALSE )
            ]
        ]
    ] ));

    if ( isset( $chemical['chemical_id'] )) {

        $chemical_from->add_element( new Element( 'hidden', [
            'name'  => 'chemical_id',
            'value' => $chemical['chemical_id']
        ] ));
    }

    include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/common.php" );

    $content_addedit = str_replace( '%FORM_CONTENT%',
        App::form_wrapper( 'chemical_save', [
            'Chemical Form' => [
                'content' =>  [
                    'Chemical Information' => $chemical_from->render()
                ]
            ],
        ] ),
        $content_addedit
    );

    $content_addedit = str_replace( '%BACK_BUTTON_FUNCTION%', 'back-chemical', $content_addedit );

    echo json_encode( [
        'status'  => 'success',
        'content' => $content_addedit
    ] );
} catch ( Exception $e ) {
    
    echo json_encode( [
        'status'  => FALSE,
        'errors' => $jsonrpc_client->result_raw
    ] );
}


?>