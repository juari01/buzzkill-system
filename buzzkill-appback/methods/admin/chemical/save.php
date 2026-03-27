<?php namespace admin\chemical; 

function save( $params ) {
    /**
     * Insert new chemical.
     *
     * @param string  api_token - The token used to authenticate the JSON-RPC client.
     * @param array   values    - Array of field values
     * @param array   where     - Array of where values
     * @param string  hash      - The hash for the user accessing this method.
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

    // Check API Token
    if ( !\JSONRPC::check_api_token( $params['api_token'] ) ) {
        return \JSONRPC::build_result( FALSE, "api_token_failure: {$params['api_token']}" );
    }

    // Verify user hash
    $user_id = \User::verify_hash( $params['hash'] );
    if ( empty( $user_id )) {
        return \JSONRPC::build_result( FALSE, 'invalid_hash' );
    }

    \JSONRPC::audit_log( $user_id, __NAMESPACE__ . '\\' . __FUNCTION__, json_encode( $params ) );

    // Verify admin access
    if ( !\User::security_check( $user_id, 'admin' )) {
        return \JSONRPC::build_result( FALSE, 'not_authorized' );
    }

    // Specify the criteria
    $criteria = [
        'allowed_insert'  => [
            'name',
            'active'
        ],
        'allowed_update'  => [
            'name',
            'active'
        ],
        'required_insert' => [
            'name' => 'Missing Name'
        ],
        'required_update' => [
            'name' => 'Missing Name'
        ]
    ];

    // Validate submitted data
    $check_criteria = \Validate::verify_criteria( $criteria, $params, TRUE );

    if ( $check_criteria == 'verified' ) {

        // Validate duplicate chemical
        $dupe_params = [
            'id'    => [ 'chemical_id' => ( isset( $params['where']['chemical_id'] ) ? $params['where']['chemical_id'] : 0 ) ],
            'field' => [ 'name'    => $params['values']['name'] ],
        ];

        $dupe_count = \DB::check_duplicate( 'chemical', $dupe_params );

        if ( $dupe_count ) {
            return \JSONRPC::build_result( FALSE, 'Chemical name has already been taken', $params['values']['name'] );
        }

        try {

            \DB::dbh()->beginTransaction();

            // Save chemical to database
            $chemical_id = \DB::save_to_db( 'chemical', $params );
            \DB::dbh()->commit();

            return \JSONRPC::build_result( TRUE, 'save_success', [ 'chemical_id' => $chemical_id ] );

        } catch ( Exception $e ) {

            // Something went wrong while saving chemical, rollback and return
            \DB::dbh()->rollback();

            return \JSONRPC::build_result( FALSE, 'save_failed' );
        }
    }
    return \JSONRPC::build_result( FALSE, $check_criteria );
}
?>