<?php

// Close session writing
session_write_close();

// Start JSON-RPC Request
$job_chemical_save = new jsonrpc\method('job.save_job_chemical');
$job_chemical_save->param( 'api_token',       $jsonrpc_api_token );
$job_chemical_save->param( 'hash',            $_SESSION['user']['hash'] );
$job_chemical_save->param( 'chemical_id',     $_POST['chemical_id'] );
$job_chemical_save->param( 'edit_chemical_id',$_POST['edit_chemical_id'] );
$job_chemical_save->param( 'job_id',          $_POST['job_id'] );
$job_chemical_save->param( 'quantity',	      $_POST['quantity'] );

$job_chemical_save->id = $jsonrpc_client->generate_unique_id();

$jsonrpc_client->method( $job_chemical_save );
$jsonrpc_client->send();

try {
    $result = jsonrpc\client::parse_result( $jsonrpc_client->result );

    if ( $result[ $job_chemical_save->id ]['status'] ) {
        echo json_encode( [
            'status'  => 'success',
            'content' => '',
            'data'    => $result[ $job_chemical_save->id ]['data']
        ] );
    } else {
        echo json_encode( [
            'status' => 'error',
            'errors' => $result[ $job_chemical_save->id ]['message'],
            'data'   => $result[ $job_chemical_save->id ]['data']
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
