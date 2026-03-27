<?php namespace admin\service; 

function save_chemical_service( $params ) {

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

    if ( !\JSONRPC::check_api_token( $params['api_token'] ) ) {
        return \JSONRPC::build_result( FALSE, "api_token_failure: {$params['api_token']}" );
    }

// Verify user hash
    $user_id = \User::verify_hash( $params['hash'] );
    if ( empty( $user_id )) {
        return \JSONRPC::build_result( FALSE, 'invalid_hash' );
    }

    \JSONRPC::audit_log( $user_id, __NAMESPACE__ . '\\' . __FUNCTION__, json_encode( $params ));

// Verify admin access
    if ( !\User::security_check( $user_id, 'admin' )) {
        return \JSONRPC::build_result( FALSE, 'not_authorized' );
    }
  
    $edit_chemical_id = $params['edit_chemical_id'];	
    $chemical_id      = $params['chemical_id'];	
	$service_id       = $params['service_id'];
	$quantity	      = $params['quantity'];

   if ( $edit_chemical_id != '0' ) { 
  
    //CHECK IF SERVICE HAS ALREADY CHEMICALS
        $chemical_exist_query = <<<SQL
SELECT * 
  FROM `xref_service_chemical` 
 WHERE chemical_id = :exist_chemical_id AND service_id = :exist_service_id
SQL;
   
        $chemical_exist_stmt = \DB::dbh()->prepare( $chemical_exist_query );
        $chemical_exist_stmt ->execute([	
            ':exist_chemical_id' => $chemical_id,
            ':exist_service_id' => $service_id
        ]);

        $chemical_exist_row = $chemical_exist_stmt->fetchAll( \PDO::FETCH_ASSOC );

        if ( $chemical_id == $edit_chemical_id ) {

            \DB::delete_xref_data( 'xref_service_chemical', ['chemical_id' => $edit_chemical_id , 'service_id' => $service_id ] , '' );

            $insert_chemical_xref = <<<SQL
INSERT INTO xref_service_chemical
    SET service_id  = :service_id,
        chemical_id = :chemical_id,
        quantity    = :quantity
SQL;

            $chemical_xref_stmt = \DB::dbh()->prepare( $insert_chemical_xref );
            $chemical_xref_stmt ->execute( [
            ':service_id'   => $service_id,
            ':chemical_id'  => $chemical_id,
            ':quantity'     => $quantity
             ]);

        } else {

        $chemical_array = [];
        foreach( $chemical_exist_row as $i => $chemical ) { 
            $chemical_array[ $i ] = $chemical['chemical_id'];
        }

        if ( in_array( $chemical_id, $chemical_array ) ) {
           return \JSONRPC::build_result( FALSE, 'Chemical already exist!' );
        } else { 

            $update_chemical_xref = <<<SQL
UPDATE xref_service_chemical
   SET chemical_id = :chemical_id,
        quantity  = :quantity
WHERE chemical_id = :edit_chemical_id
AND  service_id = :service_id
SQL;

            $update_chemical_stmt = \DB::dbh()->prepare( $update_chemical_xref );
            $update_chemical_stmt ->execute([
                ':service_id'       => $service_id,
                ':chemical_id'      => $chemical_id,
                ':edit_chemical_id' => $edit_chemical_id,
                ':quantity'         => $quantity
            ]);
        } 
        } 
   } else { 

//CHECK IF SERVICE HAS ALREADY CHEMICALS
	$chemical_exist_query = <<<SQL
    SELECT * 
    FROM `xref_service_chemical` 
    WHERE chemical_id = :exist_chemical_id AND service_id = :exist_service_id
SQL;

    $chemical_exist_stmt = \DB::dbh()->prepare( $chemical_exist_query );
	$chemical_exist_stmt ->execute([	
		':exist_chemical_id' => $chemical_id,
		':exist_service_id' => $service_id
	]);

	$exist_count = $chemical_exist_stmt->rowCount();

        if ( $exist_count > 0) {
            //IF EXIST
            return \JSONRPC::build_result( FALSE, 'Chemical already exist!' );
        } else { 

            $insert_chemical_xref = <<<SQL
    INSERT INTO xref_service_chemical
        SET service_id  = :service_id,
            chemical_id = :chemical_id,
            quantity    = :quantity
SQL;

            $chemical_xref_stmt = \DB::dbh()->prepare( $insert_chemical_xref );
            $chemical_xref_stmt ->execute( [
            ':service_id'   => $service_id,
            ':chemical_id'  => $chemical_id,
            ':quantity'     => $quantity
            ]);
        }
     }
    return \JSONRPC::build_result( TRUE, 'save xref_service_chemical');
}
	
?>