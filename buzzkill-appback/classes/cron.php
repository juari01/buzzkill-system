<?php
class cron {
public static function  job_creation_day( $day ) {
/**
 * Automatic job creation.
 *
 * @param string  api_token - The token used to authenticate the JSON-RPC client.
 * @param array   values    - Array of field values
 * @param array   where     - Array of where values
 * @param string  hash      - The hash for the user accessing this method.
 *
 * @return array build_result()
 */
      
//Check unit has "day"
$customer_subs_query= <<<SQL
    SELECT `xref_customer_subscription`.customer_id,`xref_customer_subscription`.property_id,`xref_service_subscription`.`service_id`, `xref_customer_subscription`.subscription_id, `subscription`.name,`xref_customer_subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.active 
      FROM `xref_customer_subscription` 
 LEFT JOIN `subscription` 
        ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id
 LEFT JOIN `xref_service_subscription`
        ON `xref_service_subscription`.subscription_id = `subscription`.subscription_id
     WHERE `xref_customer_subscription`.`unit` = :unit_d
SQL;
    $customer_subs_stmt = \cron::dbh()->prepare( $customer_subs_query );
    $customer_subs_stmt->execute([
        ':unit_d' => $day
    ]);

    $data = [];
        
    foreach ( $customer_subs_stmt->fetchAll( \PDO::FETCH_ASSOC ) as $i => $cust_subs_row ) { 
        $data['customer_id'][ $i ] = $cust_subs_row['customer_id'];
        $data['property_id'][ $i ] = $cust_subs_row['property_id'];
        $data['service_id'][ $i ]  = $cust_subs_row['service_id'];
        $data['price'][ $i ]  	   = $cust_subs_row['price'];

    //check if customer has job service
        $check_job = <<<SQL
        SELECT * 
          FROM job 
         WHERE customer_id = :job_customer_id
           AND service_id  = :job_service_id
SQL;

            $check_job_stmt = \cron::dbh()->prepare( $check_job );

            $check_job_stmt ->execute([
                ':job_customer_id'=>$data['customer_id'][$i],
                ':job_service_id' =>$data['service_id'][$i]
            ]);

            $data['job_count'][$i] = $check_job_stmt->rowCount();
            $data['job_row'][$i] = $check_job_stmt->fetchAll( \PDO::FETCH_ASSOC );
            $data['insert'][$i] = 0;

        if ( $data['job_count'][$i] <= 0) {
    // insert job
            
            $insert_job_query = <<<SQL
INSERT INTO job
    SET customer_id = :customer_id,
        property_id = :property_id,
            service_id = :service_id,
                price = :price
SQL;
            $insert_stmt = \cron::dbh()->prepare( $insert_job_query );
            $insert_stmt ->execute([
                    ':customer_id' => $data['customer_id'][$i],
                    ':property_id' => $data['property_id'][$i],
                    ':service_id'  => $data['service_id'][$i],
                    ':price'  	   => $data['price'][$i]
            ]);
        }
    
        }
    
    return \JSONRPC::build_result( TRUE, 'Cron Job Day');
        
}
public static function  job_creation_week( $week ) {
/**
 * Automatic job creation.
 *
 * @param string  api_token - The token used to authenticate the JSON-RPC client.
 * @param array   values    - Array of field values
 * @param array   where     - Array of where values
 * @param string  hash      - The hash for the user accessing this method.
 *
 * @return array build_result()
 */

//Check unit has "week"
    $customer_subs_query= <<<SQL
    SELECT `xref_customer_subscription`.customer_id,`xref_customer_subscription`.property_id,`xref_service_subscription`.`service_id`, `xref_customer_subscription`.subscription_id, `subscription`.name,`xref_customer_subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_day, `xref_customer_subscription`.end_day,`xref_customer_subscription`.active 
      FROM `xref_customer_subscription` 
 LEFT JOIN `subscription` 
        ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id
 LEFT JOIN `xref_service_subscription`
        ON `xref_service_subscription`.subscription_id = `subscription`.subscription_id
        WHERE `xref_customer_subscription`.`unit` = :unit_w
SQL;
    $customer_subs_stmt = \cron::dbh()->prepare( $customer_subs_query );
    $customer_subs_stmt->execute([
        ':unit_w' => $week
    ]);

    $data = [];
    
    foreach ( $customer_subs_stmt->fetchAll( \PDO::FETCH_ASSOC ) as $i => $cust_subs_row ) { 
        $data['customer_id'][ $i ] = $cust_subs_row['customer_id'];
        $data['property_id'][ $i ] = $cust_subs_row['property_id'];
        $data['service_id'][ $i ]  = $cust_subs_row['service_id'];
        $data['price'][ $i ]  	   = $cust_subs_row['price'];

        switch ( $cust_subs_row['start_day'] ) {
            case "7":
                $result_start_day = "Sunday";
                break;
            case "1":
                $result_start_day = "Monday";
                break;
            case "2":
                $result_start_day = "Tuesday";
                break;
            case "3":
                $result_start_day = "Wednesday";
                break;
            case "4":
                $result_start_day = "Thursday";
                break;
            case "5":
                $result_start_day = "Friday";
                break;
            case "6":
                $result_start_day = "Saturday";
                break;
        }

        switch ( $cust_subs_row['end_day'] ) {
            case "7":
                $result_end_day = "Sunday";
                break;
            case "1":
                $result_end_day = "Monday";
                break;
            case "2":
                $result_end_day = "Tuesday";
                break;
            case "3":
                $result_end_day = "Wednesday";
                break;
            case "4":
                $result_end_day = "Thursday";
                break;
            case "5":
                $result_end_day = "Friday";
                break;
            case "6":
                $result_end_day = "Saturday";
                break;
            case "0":
                $result_end_day = "";
                break;     
        }

        $data['start_day'][$i] = $result_start_day;
        $data['end_day'][$i]   = $result_end_day;

        $strtotime_start[$i] = strtotime('next' . $data['start_day'][ $i ]);
        $strtotime_end[$i]   = strtotime('next' . $data['end_day'][ $i ]);

        $plus_7days = "";
        if ($strtotime_start[$i] >= $strtotime_end[$i]) {
            $plus_7days = "+7 days";
        }

        $strtotime_start_day[$i] = strtotime( 'next ' . $data['start_day'][ $i ] );
        $strtotime_end_day[$i]   = strtotime( 'next ' . $data['end_day'][ $i ] . $plus_7days  );

        $insert_start[$i]   = date( 'Y-m-d',  $strtotime_start_day[$i] );
        $insert_end[$i]     = date( 'Y-m-d',  $strtotime_end_day[$i]);

        if ( $cust_subs_row['start_day'] == "0") {
            $insert_start[$i] = '';
        }
        if ( $cust_subs_row['end_day'] == "0") {
            $insert_end[$i] = '';
        }

    //check if customer has job service
        $check_job = <<<SQL
    SELECT * 
      FROM job 
     WHERE customer_id = :job_customer_id
       AND service_id  = :job_service_id
SQL;

        $check_job_stmt = \cron::dbh()->prepare( $check_job );
        $check_job_stmt ->execute([
            ':job_customer_id'=>$data['customer_id'][$i],
            ':job_service_id' =>$data['service_id'][$i]
        ]);

        $data['job_count'][$i] = $check_job_stmt->rowCount();
        $data['job_row'][$i] = $check_job_stmt->fetchAll( \PDO::FETCH_ASSOC );

    
        if ( $data['job_count'][$i] <= 0 ) {
// insert job	
            $insert_job_query = <<<SQL
INSERT INTO job
    SET customer_id = :customer_id,
        property_id = :property_id,
            service_id = :service_id,
                price = :price,
        start_datetime = :start_datetime,
        end_datetime   = :end_datetime
SQL;
            $insert_stmt = \cron::dbh()->prepare( $insert_job_query );
            $insert_stmt ->execute([
                ':customer_id'   => $data['customer_id'][$i],
                ':property_id'   => $data['property_id'][$i],
                ':service_id'    => $data['service_id'][$i],
                ':price'  	     => $data['price'][$i],
                ':start_datetime'=> $insert_start[$i],
                ':end_datetime'  => $insert_end[$i]
            ]);
        }
    
        }
        return \JSONRPC::build_result( TRUE, 'Cron Job Week' );

}

public static function  job_creation_month( $month ) { 

/**
 * Automatic job creation.
 *
 * @param string  api_token - The token used to authenticate the JSON-RPC client.
 * @param array   values    - Array of field values
 * @param array   where     - Array of where values
 * @param string  hash      - The hash for the user accessing this method.
 *
 * @return array build_result()
 */

			
// Check unit has "month"
    $customer_subs_query= <<<SQL
    SELECT `xref_customer_subscription`.customer_id,`xref_customer_subscription`.property_id,`xref_service_subscription`.`service_id`, `xref_customer_subscription`.subscription_id, `subscription`.name,`xref_customer_subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_date,`xref_customer_subscription`.end_date,`xref_customer_subscription`.active 
      FROM `xref_customer_subscription` 
 LEFT JOIN `subscription` 
        ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id
 LEFT JOIN `xref_service_subscription`
        ON `xref_service_subscription`.subscription_id = `subscription`.subscription_id
     WHERE `xref_customer_subscription`.`unit` = :unit_m
SQL;
    $customer_subs_stmt = \cron::dbh()->prepare( $customer_subs_query );
    $customer_subs_stmt ->execute([
        ':unit_m'=>$month
    ]);

    $data = [];
	
    foreach ( $customer_subs_stmt->fetchAll( \PDO::FETCH_ASSOC ) as $i => $cust_subs_row ) { 
        $data['customer_id'][ $i ] = $cust_subs_row['customer_id'];
        $data['property_id'][ $i ] = $cust_subs_row['property_id'];
        $data['service_id'][ $i ]  = $cust_subs_row['service_id'];
        $data['price'][ $i ]  	   = $cust_subs_row['price'];

//CONVERT START_DATE AND END_DATE
        $start_date_row[$i] = $cust_subs_row['start_date'];
        $end_date_row[$i]   = $cust_subs_row['end_date'];
        $today[$i]          =  date('Y-m-d');
        $todayStamp[$i]     = strtotime($today[$i]);
        $numOfDays[$i]      = date('t', $todayStamp[$i]);
        $base[$i]           = strtotime('+'.$numOfDays[$i].' days', strtotime(date('Y-m-01', $todayStamp[$i])));
        $start_date[$i]     = date('Y-m-'.$start_date_row[$i], $base[$i]);
        $end_date[$i]       = date('Y-m-'.min(date('t', $base[$i]), $end_date_row[$i] ), $base[$i]);

//check if customer has job service
        $check_job = <<<SQL
  	SELECT * 
	  FROM job 
	 WHERE customer_id = :job_customer_id
  	   AND service_id = :job_service_id
SQL;

        $check_job_stmt = \cron::dbh()->prepare( $check_job );

        $check_job_stmt ->execute( [
            ':job_customer_id'=>$data['customer_id'][$i],
            ':job_service_id' =>$data['service_id'][$i]
            ]);

        $data['job_count'][$i] = $check_job_stmt->rowCount();
        $data['job_row'][$i] = $check_job_stmt->fetchAll( \PDO::FETCH_ASSOC );
        $data['insert'][$i] = 0;

		if ( $data['job_count'][$i] <= 0) {
// insert job		
        $insert_job_query = <<<SQL
INSERT INTO job
	SET customer_id = :customer_id,
		property_id = :property_id,
		 service_id = :service_id,
     start_datetime = :start_datetime,
     end_datetime   = :end_datetime,
			  price = :price
SQL;
        $insert_stmt = \cron::dbh()->prepare( $insert_job_query );
        $insert_stmt ->execute([
            ':customer_id'   => $data['customer_id'][$i],
            ':property_id'   => $data['property_id'][$i],
            ':service_id'    => $data['service_id'][$i],
            ':start_datetime'=> $start_date[$i],
            ':end_datetime'  => $end_date[$i],
            ':price'  	     => $data['price'][$i]
        ]);
		}
	
    }

    return \JSONRPC::build_result( TRUE, 'Cron Job Month');
}

public static function job_creation_year( $year ) { 
    	
//Check unit has "year"
    $customer_subs_query= <<<SQL
        SELECT `xref_customer_subscription`.customer_id,`xref_customer_subscription`.property_id,`xref_service_subscription`.`service_id`, `xref_customer_subscription`.subscription_id, `subscription`.name,`xref_customer_subscription`.unit, `xref_customer_subscription`.price,`xref_customer_subscription`.start_month, `xref_customer_subscription`.end_month,`xref_customer_subscription`.active 
          FROM `xref_customer_subscription` 
     LEFT JOIN `subscription` 
            ON `subscription`.subscription_id = `xref_customer_subscription`.subscription_id
     LEFT JOIN `xref_service_subscription`
            ON `xref_service_subscription`.subscription_id = `subscription`.subscription_id
         WHERE `xref_customer_subscription`.`unit` = :unit_y
SQL;
    $customer_subs_stmt = \cron::dbh()->prepare( $customer_subs_query );
    $customer_subs_stmt->execute([
        ':unit_y' => $year
    ]);

    $data = [];

    foreach ( $customer_subs_stmt->fetchAll( \PDO::FETCH_ASSOC ) as $i => $cust_subs_row ) { 
        $data['customer_id'][ $i ] = $cust_subs_row['customer_id'];
        $data['property_id'][ $i ] = $cust_subs_row['property_id'];
        $data['service_id'][ $i ]  = $cust_subs_row['service_id'];
        $data['price'][ $i ]  	   = $cust_subs_row['price'];


//CONVERT START_MONTH AND END_MONTH
        $start_month_row[$i] = \cron::get_month( $cust_subs_row['start_month'] );
        $end_month_row[$i]   = \cron::get_month( $cust_subs_row['end_month'] );

        $current_year_start_m[$i] = date('Y-m-d', strtotime('first day of '. $start_month_row[$i] . ' this year'));
        $current_year_end_m[$i]   = date('Y-m-d', strtotime('last day of '. $end_month_row[$i] . ' this year'));

        $date_now[$i] = date('Y-m-d');

        $date_now_month_year[$i] = date("F Y", strtotime( $date_now[$i] ));
        $cust_start_month_year[$i] = date("F Y", strtotime( $current_year_start_m[$i] ));

        if ( $cust_start_month_year[$i] >= $date_now_month_year[$i] ) {

            $insert_start[$i] = $current_year_start_m[$i];
            $insert_end[$i]   = $current_year_end_m[$i];

        } else {

            $date_plus_year_start[$i] = strtotime( $current_year_start_m[$i] ); 
            $new_date_start[$i] = strtotime( '+ 1 year', $date_plus_year_start[$i] ); 
            $insert_start[$i] = date( 'Y-m-d', $new_date_start[$i] );

            $date_plus_year_end[$i] = strtotime( $current_year_end_m[$i] ); 
            $new_date_end[$i] = strtotime( '+ 1 year', $date_plus_year_end[$i] ); 
            $insert_end[$i] = date( 'Y-m-d', $new_date_end[$i] );
        }
            
        if ( $cust_subs_row['start_month'] == "0") {
            $insert_start[$i] = '';
        }
        if ( $cust_subs_row['end_month'] == "0") {
            $insert_end[$i] = '';
        }

	//check if customer has job service
        $check_job = <<<SQL
        SELECT * 
          FROM job 
         WHERE customer_id = :job_customer_id
           AND service_id  = :job_service_id
SQL;

        $check_job_stmt = \cron::dbh()->prepare( $check_job );
        $check_job_stmt ->execute([
            ':job_customer_id'=>$data['customer_id'][$i],
            ':job_service_id' =>$data['service_id'][$i]
        ]);

        $data['job_count'][$i] = $check_job_stmt->rowCount();
        $data['job_row'][$i]   = $check_job_stmt->fetchAll( \PDO::FETCH_ASSOC );

		if ( $data['job_count'][$i] <= 0 ) {
// insert job	
			$insert_job_query = <<<SQL
INSERT INTO job
	SET customer_id = :customer_id,
		property_id = :property_id,
		 service_id = :service_id,
			  price = :price,
     start_datetime = :start_datetime,
     end_datetime   = :end_datetime
SQL;
			$insert_stmt = \cron::dbh()->prepare( $insert_job_query );
			$insert_stmt ->execute( [
					':customer_id'   => $data['customer_id'][$i],
					':property_id'   => $data['property_id'][$i],
					':service_id'    => $data['service_id'][$i],
					':price'  	     => $data['price'][$i],
					':start_datetime'=> $insert_start[$i],
					':end_datetime'  => $insert_end[$i]
            ]);
		}
    }
    return \JSONRPC::build_result( TRUE, 'Cron Job Year');
}

public static function get_month( $month ) {
/**
 * Table Get Month
 * Converts number to Month
*/
$result_month = '';
switch ( $month ) {
    case "1":
        $result_month = "January";
        break;
    case "2":
        $result_month = "February";
        break;
    case "3":
        $result_month = "March";
        break;
    case "4":
        $result_month = "April";
        break;
    case "5":
        $result_month = "May";
        break;
    case "6":
        $result_month = "June";
        break;
    case "7":
        $result_month = "July";
        break;
    case "8":
        $result_month = "August";
        break;
    case "9":
        $result_month = "September";
        break;
    case "10":
        $result_month = "October";
        break;
    case "11":
        $result_month = "November";
        break;
    case "12":
        $result_month = "December";
        break;
}

    return  $result_month;
}

public static function unassign_uncomplete_job( $complete ){

    $uncomplete_job_query= <<<SQL
    SELECT * 
      FROM `job` 
     where complete = :complete
SQL;
    $uncomplete_job_stmt = \cron::dbh()->prepare( $uncomplete_job_query );
    $uncomplete_job_stmt->execute([
            ':complete' => $complete
    ]);

    $uncomplete_job_result = $uncomplete_job_stmt->fetchAll( \PDO::FETCH_ASSOC );
    $count_uncomplete_job  =  $uncomplete_job_stmt->rowCount();

    $data = [];
    
    if ( $count_uncomplete_job > 0) {

        foreach ( $uncomplete_job_result as $i => $uncomplete_job_row ) {  

            $data['job_id'][ $i ] = $uncomplete_job_row['job_id'];

            $update_job_query = <<<SQL
    UPDATE job
	   SET assigneduser_id = NULL
     WHERE job_id = :job_id
SQL;
            $update_job_stmt = \cron::dbh()->prepare( $update_job_query );
            $update_job_stmt ->execute( [
                ':job_id' => $data['job_id'][ $i ],	
            ]);
        }
    }
}

public static function dbh() {
/**
* Establishes a connection to the database and returns the PDO object, or
* returns the already opened object if it exists, or returns FALSE if
* ( unable to establish a connection.
*
* @return PDO - The open database connection.
*/

// Initialize $pdo to null the first time this function is being called
    static $pdo = null;
    static $err = 0;

    if ( $pdo === null ) {

    require( __DIR__ .'/../autoloader_atlas.php');
    $config = new \Atlas\Config( file_get_contents( __DIR__ .'/../config.ini'));
    require( __DIR__ .'/../autoloader_app.php');

    if ( empty( $config->get( 'db\port' ))) {
    // No port is set in config_server, set a default value

        $port = 3306;
    } else {

        $port = $config->get( 'db\port' );
    }

    try {
    // Establish a new connection

        $pdo = new PDO(
            $config->get( 'db\type' ) . ':host=' . $config->get( 'db\host' ) . ';port=' . $port . ';dbname=' . $config->get( 'db\name' ) . ';charset=UTF8',
            $config->get( 'db\user' ),
            $config->get( 'db\pass' )
        );
    } catch( PDOException $e ) {
    // Couldn't establish a connection

        error_log( "DBH: Can't establish connection: " . print_r( $e, TRUE ));

        return FALSE;
    }
    
    } elseif ( $pdo instanceof PDO ) {
    // Check if the connection is still valid

        try {
            @$pdo->query( 'SELECT 1' );
        } catch ( PDOException $e ) {
            if ( $e->errorInfo[2] == 'MySQL server has gone away' && $err < 2 ) {
            // Increment error counter to preventive infinite recursion
                ++$err;

            // Sleep for half a second to see if the MySQL server comes back
                usleep( 500000 );

            // Re-establish the broken connection
                $pdo = \cron::dbh();
            } else {
            // Couldn't re-establish connection

                error_log( "DBH: Can't re-establish connection: " . print_r( $e, TRUE ));

                return FALSE;
            }
        }
    }

    return $pdo;
}
}

?>
