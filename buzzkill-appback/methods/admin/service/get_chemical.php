<?php namespace admin\service;

function get_chemical( $params ) { 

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

	// Assemble WHERE clause
    $bind_params = [];

    if ( !empty( $params['service_id'] )) {
        $wheres[]                    = ' `xref_service_chemical`.service_id = :service_id';
        $bind_params[':service_id'] = [
            'value' => $params['service_id'],
            'type'  => \PDO::PARAM_INT
        ];
    }

    if ( !empty( $params['chemical_id'] )) {
        $wheres[]                    = ' `chemical`.chemical_id = :chemical_id';
        $bind_params[':chemical_id'] = [
            'value' => $params['chemical_id'],
            'type'  => \PDO::PARAM_INT
        ];
    }

        $wheres[]    = '`chemical`.active = 1';
		$query_where = !empty( $wheres )          ? ' WHERE ' . implode( ' AND ', $wheres ) : '';
		$query_order = !empty( $params['order'] ) ? ' ORDER BY ' . $params['order']         : 'ORDER BY `chemical`.name';
		
		$chemical_query = <<<SQL
    SELECT `xref_service_chemical`.`service_id`, `chemical`.chemical_id, `chemical`.name, `chemical`.active, `xref_service_chemical`.quantity
      FROM chemical
INNER JOIN  xref_service_chemical
 		ON `xref_service_chemical`.chemical_id = `chemical`.chemical_id
		$query_where
		$query_order		 
SQL;

		$chemical_stmt = \DB::dbh()->prepare( $chemical_query );

		\DB::bind_params( $chemical_stmt, $bind_params );

		$chemical_stmt->execute();

		$chemical_rows = $chemical_stmt->fetchAll( \PDO::FETCH_ASSOC );

		return \JSONRPC::build_result( TRUE, 'List chemical', $chemical_rows );
		
	}

?>