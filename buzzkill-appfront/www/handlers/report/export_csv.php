<?php

// Common start
include( "{$_SERVER['DOCUMENT_ROOT']}/../components/start.php" );

$jsonrpc_client = new jsonrpc\client();
$jsonrpc_client->server( $config->get( 'jsonrpc\main\server' ));


if ( $_GET['task'] == 'export_csv' ) {

    // Retrieve completed unpaid
		$get_job_completed = new jsonrpc\method('report.get_job_completed');
		$get_job_completed->param( 'api_token', $jsonrpc_api_token );
		$get_job_completed->param( 'hash',      $_SESSION['user']['hash'] );
		$get_job_completed->param( 'search_job',true);
		$get_job_completed->param( 'start',     isset( $_GET['start'] ) ? $_GET['start'] : NULL );
		$get_job_completed->param( 'end',       isset( $_GET['end'] )   ? $_GET['end']   : NULL );
		$get_job_completed->param( 'user',      isset( $_GET['user'] )  ? $_GET['user']  : NULL );
		$get_job_completed->id = $jsonrpc_client->generate_unique_id();

		$jsonrpc_client->method( $get_job_completed );
        
        $jsonrpc_client->send();

		$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

        if ( $result[ $get_job_completed->id ]['status'] ) { 
            $jobs_completed = $result[ $get_job_completed->id ]['data'];
        }


        //CSV Filename
$fname = 'job_completed.csv';

// Header Row Data: Array
$header = ["Customer Name","Property Name", "Service", "Price", "Start Date Time", "End Date Time","Assigned","Date Completed"];

if( count( $jobs_completed ) <= 0 ){
    echo "<script> alert('No data has fetched.'); location.href = './'; </script>";
    exit;
}
 
    //Open a File
    $file = fopen("php://memory","w");
    
    // Attach Header
    fputcsv($file, $header,',');
    
    foreach ( $jobs_completed as $row ) { 
        fputcsv($file, [$row['first_name'] .' '. $row['last_name'] , $row['property_name'], $row['service_name'], $row['price'], App::format_date( $row['start_datetime'] ), App::format_date( $row['end_datetime'] ), $row['user_fname'] . ' ' . $row['user_lname'], App::format_date( $row['complete'] ) ], ',');
    }
    
    fseek($file,0);
    
    // Add headers to download the file
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="'.$fname.'";');
    
    // Read File
    fpassthru($file);
    exit;
 }

?>