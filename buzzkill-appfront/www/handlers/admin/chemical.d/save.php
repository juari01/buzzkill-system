<?php

// Close session writing
session_write_close();

// Start JSON-RPC Request
$chemical_save = new jsonrpc\method( 'admin.chemical.save' );
$chemical_save->param( 'api_token', $jsonrpc_api_token );
$chemical_save->param( 'hash',      $_SESSION['user']['hash'] );

if ( !isset( $_POST['active'] )) {
    $_POST['active'] = 0;
}

$chemical_save->param( [
    'values' => $_POST
] );

if ( isset( $_POST['chemical_id'] )) {
    $chemical_save->param([
        'where' => [
            'chemical_id' => $_POST['chemical_id']
        ]
    ]);
}

$chemical_save->id = $jsonrpc_client->generate_unique_id();
$jsonrpc_client->method( $chemical_save );
$jsonrpc_client->send();

try {

    $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

    if ( $result[ $chemical_save->id ]['status'] ) {
        echo json_encode( [
            'status'  => 'success',
            'content' => '',
            'data'    => $result[ $chemical_save->id ]['data']
        ] );
    } else {
        echo json_encode( [
            'status' => 'error',
            'errors' => $result[ $chemical_save->id ]['message'],
            'data'   => $result[ $chemical_save->id ]['data']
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
