<?php

use Atlas\Framework\Form\Element;
use Atlas\Framework\Form;

// Close session writing
	session_write_close();

    include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
 
    require_once( $config->get('tcpdf\server'));

 
    $pdf = new TCPDF('P','mm','A4');

    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    $pdf->AddPage();
    $pdf->Output('example_002.pdf', 'I');

    try {
	

		echo json_encode( [
			'status'  => 'success',
            'content' => $open_job_print 
		] );
		
	} catch ( Exception $e ) {
		error_log( 'DEBUG: ' . $jsonrpc_client->result_raw );

		echo json_encode( [
			'status'  => FALSE,
			'errors' => $jsonrpc_client->result_raw
		] );
	}

?>
