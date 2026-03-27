<?php 

// Close session writing
session_write_close();

include( "{$_SERVER['DOCUMENT_ROOT']}/includes/contents/job/jobs.php" );
include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
$content = new Job();

if ( !isset( $_POST['task'] ) || $_POST['task'] == 'index' ) {
	if ( isset( $_POST['i'] ) ) {
		$index = $_POST['i'];
		$index_overdue = $_POST['i'];
	} else {
		$index = 1;
		$index_overdue = 1;
	}

	if ( isset( $_POST['delete_job'] ) ) {

		$delete_job = new jsonrpc\method('job.delete_job');
		$delete_job->param( 'api_token', $jsonrpc_api_token );
		$delete_job->param( 'hash', $_SESSION['user']['hash'] );
		$delete_job->param( 'job_id', $_POST['job_id'] );
		$delete_job->id = $jsonrpc_client->generate_unique_id();
		$jsonrpc_client->method( $delete_job );
	}

	$get_jobs = new jsonrpc\method('job.get');
	$get_jobs->param( 'api_token', $jsonrpc_api_token );
	$get_jobs->param( 'hash',      $_SESSION['user']['hash'] );
	$get_jobs->param( 'count',     true );
	$get_jobs->param( 'not_zero',  true );
	$get_jobs->param( 'limit',     20 );
	$get_jobs->param( 'offset',    ( $index - 1 ) * 20 );
	$get_jobs->param( 'selected_job', isset( $_POST['selected_job'] ) ? $_POST['selected_job'] : 1 );
	$get_jobs->id = $jsonrpc_client->generate_unique_id();
	if ( isset( $_POST['search'] ) ) {
		$get_jobs->param('search', $_POST['search'] );
	}
	$jsonrpc_client->method( $get_jobs );

// Retrieve overdue jobs
	$get_jobs_overdue = new jsonrpc\method('job.get_job_overdue');
	$get_jobs_overdue->param( 'api_token', $jsonrpc_api_token );
	$get_jobs_overdue->param( 'hash',      $_SESSION['user']['hash'] );
	$get_jobs_overdue->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_jobs_overdue );

// Retrieve due jobs
	$get_jobs_due = new jsonrpc\method('job.get_job_due');
	$get_jobs_due->param( 'api_token', $jsonrpc_api_token );
	$get_jobs_due->param( 'hash',      $_SESSION['user']['hash'] );
	$get_jobs_due->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_jobs_due );

// Retrieve due assigned
	$get_jobs_assigned = new jsonrpc\method('job.get_job_assigned');
	$get_jobs_assigned->param( 'api_token', $jsonrpc_api_token );
	$get_jobs_assigned->param( 'hash',      $_SESSION['user']['hash'] );
	$get_jobs_assigned->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_jobs_assigned );

// Retrieve completed unpaid
	$get_jobs_completed_unpaid = new jsonrpc\method('job.get_job_completed_unpaid');
	$get_jobs_completed_unpaid->param( 'api_token', $jsonrpc_api_token );
	$get_jobs_completed_unpaid->param( 'hash',      $_SESSION['user']['hash'] );
	$get_jobs_completed_unpaid->id = $jsonrpc_client->generate_unique_id();
	$jsonrpc_client->method( $get_jobs_completed_unpaid );

	$jsonrpc_client->send();
	$result = jsonrpc\client::parse_result( $jsonrpc_client->result );

	$job_management = false;
	$technician		= false;

	if ( $result[ $get_jobs->id ]['status'] ) {
		$job_management = $result[ $get_jobs->id ]['data']['job_management'];
	}
	if ( $result[ $get_jobs->id ]['status'] ) {
		$technician = $result[ $get_jobs->id ]['data']['technician'];
	}

	// Display assigned user on jobs
	if ( $result[ $get_jobs_assigned->id ]['status'] ) {
		
		$group_assign_user = $result[ $get_jobs_assigned->id ]['data']['assign_user_group'];
		$assign_jobs = $result[ $get_jobs_assigned->id ]['data']['assign_job'];

		include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );

		foreach ( $assign_jobs as $index => $assign_job ) {

			$table_assign_job = $content->get_list( $assign_job, $job_management, $technician, $pay_card = false );
			$content_index    = str_replace('%TABLE_CONTENT_ASSIGNED'.$index.'%', App::table_display( $table_assign_job ), $content_index );

		} 

	}


// Display overdue jobs
	if ( $result[ $get_jobs_overdue->id ]['status'] ) { 
		
		$jobs_overdue  	    = $result[ $get_jobs_overdue->id ]['data'];
		$table_jobs_overdue = $content->get_list( $jobs_overdue, $job_management, $technician, $pay_card = false );
		$content_index 		= str_replace('%TABLE_CONTENT_OVERDUE%', App::table_display( $table_jobs_overdue ), $content_index );
	}

// Display due jobs
	if ( $result[ $get_jobs_due->id ]['status'] ) { 
		// include( "{$_SERVER['DOCUMENT_ROOT']}/includes/html/job/html_job.php" );
		$jobs_due  	    = $result[ $get_jobs_due->id ]['data'];
		$table_jobs_due = $content->get_list( $jobs_due, $job_management, $technician, $pay_card = false );
		$content_index = str_replace('%TABLE_CONTENT_DUE%', App::table_display( $table_jobs_due ), $content_index );
	}


// Display completed job unpaid
	if ( $result[ $get_jobs_completed_unpaid->id ]['status'] ) { 
		$jobs_completed_unpaid 		  = $result[ $get_jobs_completed_unpaid->id ]['data'];
		$table_jobs_completed_unpaid  = $content->get_list( $jobs_completed_unpaid, $job_management, $technician, $pay_card = true );
		$content_index  	  		  = str_replace('%TABLE_CONTENT_COMPLETE_UNPAID%', App::table_display( $table_jobs_completed_unpaid ), $content_index );
	}


	if ( $result[ $get_jobs->id ]['status'] ) {

		echo json_encode( [
			'status'  => 'success',
			'content' => $content_index
		] );

	} else {
		echo json_encode( [
			'status' => FALSE,
			'errors' => $result[ $get_jobs->id ]['message']
		] );
	}
}

?>
