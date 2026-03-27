<?php

// Close session writing
session_write_close();

// Start JSON-RPC Request
$chemical_service_save = new jsonrpc\method('admin.service.save_chemical_service');
$chemical_service_save->param( 'api_token',       $jsonrpc_api_token );
$chemical_service_save->param( 'hash',            $_SESSION['user']['hash'] );
$chemical_service_save->param( 'chemical_id',     $_POST['chemical_id'] );
$chemical_service_save->param( 'edit_chemical_id',$_POST['edit_chemical_id'] );
$chemical_service_save->param( 'service_id',      $_POST['service_id'] );
$chemical_service_save->param( 'quantity',	      $_POST['quantity'] );

$chemical_service_save->id = $jsonrpc_client->generate_unique_id();

$jsonrpc_client->method( $chemical_service_save );
$jsonrpc_client->send();

try {
    $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

    if ( $result[ $chemical_service_save->id ]['status'] ) {
        echo json_encode( [
            'status'  => 'success',
            'content' => '',
            'data'    => $result[ $chemical_service_save->id ]['data']
        ] );
    } else {
        echo json_encode( [
            'status' => 'error',
            'errors' => $result[ $chemical_service_save->id ]['message'],
            'data'   => $result[ $chemical_service_save->id ]['data']
        ] );
    }

} catch ( Exception $e ) {
    error_log( 'DEBUG: ' . $jsonrpc_client->result_raw );

    echo json_encode( [
        'status'  => FALSE,
        'errors' => $jsonrpc_client->result_raw
    ] );
}

?>
