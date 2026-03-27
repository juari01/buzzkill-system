<?php namespace job;

	function delete_job_chemical( $params ) {
	/**
	 * Retrieve a list of users.
	 * 
	 * @param string  api_token  - The token used to authenticate the JSON-RPC client.
	 * @param int     user_id    - User ID
	 * @param int     region_id  - Region ID
	 * @param int     active     - 1 - Active | 0 - Inactive
	 * @param string  order      - comma-separated list of columns with sorting order
	 * @param string  hash       - The hash for the user accessing this method.
	 *
	 * @return array build_result()
	 */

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


        $job_id  = $params['job_id'];
        $chemical_id = $params['chemical_id'];

        $del_xref_job_chemical = <<<SQL
DELETE
  FROM `xref_job_chemical`
 WHERE job_id  = :job_id
   AND chemical_id = :chemical_id
SQL;

        $del_xref_job_chemical_stmt = \DB::dbh()->prepare( $del_xref_job_chemical );
        $del_xref_job_chemical_stmt ->execute([
            ':job_id' => $job_id,
            ':chemical_id'=> $chemical_id
        ]);

		
        return \JSONRPC::build_result( TRUE, 'xref_job_chemical');

	}
?>
