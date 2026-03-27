<?php

	function create_notification( $message, $setfor_user_id, $setby_user_id = NULL ) {
	/**
	 * Adds a notification.
	 *
	 * @param string message        - The message body of the notification
	 * @param int    setfor_user_id - ID of user who receives the notification.
	 * @param int    setby_user_id  - ID of user who sent the notification or null for system-based notification.
	 *
	 * @return int - The ID of notification added, or 0 if no notification was added.
	 */

		require( \env::$paths['methods'] . '/../config.php' );
		

		\function_init( [ 'dbh' ] );

	//Check if setfor_user_id is a valid user ID
		$setfor_user_query = <<<SQL
  SELECT *
    FROM user
   WHERE user_id = :user_id
SQL;

		$setfor_user_result = dbh()->prepare( $setfor_user_query );
		$setfor_user_result->bindParam( ':user_id', $setfor_user_id, \PDO::PARAM_INT );

		$setfor_user_result->execute( );


		if ( !$setfor_user_result->rowCount() ) {
			error_log( 'setfor_user_id is not a valid user id' );

			return 0;
		}

	//If setby_user_id is not null, check if value is a valid user ID 
		if ( $setby_user_id ) {
			$setby_user_query = <<<SQL
  SELECT *
    FROM user
   WHERE user_id = :user_id
SQL;
		  
			$setby_user_result = dbh()->prepare( $setby_user_query );
			$setby_user_result->bindParam( ':user_id', $setby_user_id, \PDO::PARAM_INT );
	
			$setby_user_result->execute( );
	
	
			if ( !$setby_user_result->rowCount() ) {
				error_log( 'setby_user_id is not a valid user id' );
	
				return 0;
			}
		}

	// Add the notification
		$notification_query = <<<SQL
  INSERT INTO notification
     SET message        = :message,
         setby_user_id  = :setby_user_id,
         setfor_user_id = :setfor_user_id
SQL;
		$notification_stmt = dbh()->prepare( $notification_query );

		$notification_stmt->bindParam( ':message',        $message,        \PDO::PARAM_STR );
		$notification_stmt->bindParam( ':setby_user_id',  $setby_user_id,  ( $setby_user_id ? \PDO::PARAM_INT : \PDO::PARAM_NULL ) );
		$notification_stmt->bindParam( ':setfor_user_id', $setfor_user_id, \PDO::PARAM_INT );

		$notification_stmt->execute();

		$get_notification_id_query = <<<SQL
  SELECT LAST_INSERT_ID() as notification_id
SQL;
		$get_notification_id_result = dbh()->prepare( $get_notification_id_query );

		$get_notification_id_result->execute();

		$get_notification_id_row = $get_notification_id_result->fetch( \PDO::FETCH_ASSOC );

		return $get_notification_id_row['notification_id'];
	}

?>
