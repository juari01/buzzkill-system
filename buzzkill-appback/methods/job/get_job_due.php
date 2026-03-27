<?php namespace job;

function get_job_due( $params ) {

// Atlas class autoloader
    require( \env::$paths['methods'] . '/../autoloader_atlas.php' );

// Load application configuration
    $config = new \Atlas\Config( file_get_contents( \env::$paths['methods']. '/../config.ini' ));

// Application class autoloader
    require( $config->get( 'paths\autoloader' ));

// Verify authorized API Token
    if ( empty( $params['api_token'] )) {
        return \JSONRPC::build_result( FALSE, 'api_token_missing' );
    }

    if ( !\JSONRPC::check_api_token( $params['api_token'] )) {
        return \JSONRPC::build_result( FALSE, "api_token_failure: {$params['api_token']}" );
    }

// Verify hash
    $user_id = \User::verify_hash( $params['hash'] );
    if ( empty( $user_id )) {
        return \JSONRPC::build_result( FALSE, 'invalid_hash' );
    }

    \JSONRPC::audit_log( $user_id, __NAMESPACE__ . '\\' . __FUNCTION__, json_encode( $params ));

    $bind_params = [];
    $wheres      = [];
    $wheres[]    = '`job`.is_deleted = 0';
    $wheres[]    = '`job`.complete IS NULL';
    $wheres[]    = 'CURRENT_DATE() <= `job`.start_datetime AND CURRENT_DATE() <= `job`.end_datetime OR CURRENT_DATE() >= `job`.start_datetime AND CURRENT_DATE() <= `job`.end_datetime';
    $query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
    $query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER BY `customer`.first_name ASC';
    
    $job_query = <<<SQL
   SELECT `job`.job_id,`job`.customer_id,`user`.user_id,`user`.first_name AS user_fname,`user`.last_name AS user_lname, `customer`.first_name, `customer`.last_name,`job`.property_id,`property`.name AS property_name, `job`.service_id,`service`.name AS service_name ,`job`.price,`job`.start_datetime,`job`.end_datetime,`job`.complete,`job`.is_deleted
     FROM job 
LEFT JOIN `customer` 
       ON `customer`.customer_id = `job`.customer_id 
LEFT JOIN `property` 
       ON `property`.property_id = `job`.property_id 
LEFT JOIN `service` 
       ON `service`.service_id = `job`.service_id
LEFT JOIN `user` 
       ON `user`.user_id = `job`.assigneduser_id
    $query_where
    $query_order
SQL;

    $job_stmt = \DB::dbh()->prepare( $job_query );
    $job_stmt->execute();

    $job_rows = $job_stmt->fetchAll( \PDO::FETCH_ASSOC );
        
    return \JSONRPC::build_result( TRUE, 'job', $job_rows );
        
}

?>
