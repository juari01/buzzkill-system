<?php namespace report;

function get_job_completed( $params ) {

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
    $wheres[]    = 'is_deleted = 0';
    $wheres[]    = 'complete IS NOT NULL';



    if ( !empty( $params['search_job'] )) {
        
        if ( !empty( $params['user'] )) {
            $wheres[]    = '`job`.assigneduser_id = :user';
            $bind_params[':user'] = [
                'value' => $params['user'],
                'type'  => \PDO::PARAM_INT
            ];
        }
        if ( !empty( $params['start'] ) && !empty( $params['end'] ) ) {
            $wheres[]   = '(`job`.complete BETWEEN :start AND :end )';
            $bind_params[':start'] = [
                'value' => $params['start'],
                'type'  => \PDO::PARAM_STR
            ];

            $bind_params[':end'] = [
                'value' => $params['end'],
                'type'  => \PDO::PARAM_STR
            ];

        } else if ( !empty( $params['start'] ) && empty( $params['end'] ) ){
            $wheres[]   = '(`job`.complete > :start )';
            $bind_params[':start'] = [
                'value' => $params['start'],
                'type'  => \PDO::PARAM_STR
            ];
        }

        else if ( empty( $params['start'] ) && !empty( $params['end'] ) ){
            $wheres[]   = '(`job`.complete < :end )';
            $bind_params[':end'] = [
                'value' => $params['end'],
                'type'  => \PDO::PARAM_STR
            ];
        }
        
    } else if ( !empty( $params['click_nav'] )) {
        $wheres[] = "`job`.complete = 'jcxvncjhvhj323jxcbnvhjxcbvh32423kjxnv'";
    }

    
    if ( !empty( $params['limit'] )) {
        $query_limit           = 'LIMIT :offset, :limit';
        $bind_params[':limit'] = array(
            'value' => (int)$params['limit'],
            'type'  => \PDO::PARAM_INT
        );
        if ( !empty( $params['offset'] )) {
            $bind_params[':offset'] = array(
                'value' => (int)$params['offset'],
                'type'  => \PDO::PARAM_INT
            );
        } else {
            $bind_params[':offset'] = array(
                'value' => 0,
                'type'  => \PDO::PARAM_INT
            );
        }
    } else {
        $query_limit = "";
    }

    if ( !empty( $params['nav'] )) {
        $wheres[]    = "`job`.complete = 'jcxvncjhvhj323jxcbnvhjxcbvh32423kjxnv'";
    }

    $query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
    $query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER BY `job`.complete DESC';
    
    $report_query = <<<SQL
   SELECT `job`.job_id,`job`.customer_id,`user`.user_id,`user`.first_name AS user_fname,`user`.last_name AS user_lname, `customer`.first_name, `customer`.last_name,`job`.property_id,`property`.name AS property_name, `job`.service_id,`service`.name AS service_name ,`job`.price,`job`.start_datetime,`job`.end_datetime, `job`.complete 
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
    $query_limit
    
SQL;

    $report_stmt = \DB::dbh()->prepare( $report_query );
    \DB::bind_params( $report_stmt, $bind_params );
    $report_stmt->execute();

    // $data = array();
    //     foreach ( $report_stmt->fetchAll( \PDO::FETCH_ASSOC ) as $i => $completed_row ) {
    //         $data[ $i ] = $completed_row;
    //     }


    $completed_rows = $report_stmt->fetchAll( \PDO::FETCH_ASSOC );

        return \JSONRPC::build_result( TRUE, 'completed', $completed_rows );
     
}

?>
