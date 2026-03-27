<?php

	function get_days( $days ) {
	/**
	 * Table Days
	 * Converts number to days
	 * the result.
	*/
		$result_day = '';

		switch ( $days ) {
			case "7":
				$result_day = "Sunday";
				break;
			case "1":
				$result_day = "Monday";
				break;
			case "2":
				$result_day = "Tuesday";
				break;
			case "3":
				$result_day = "Wednesday";
				break;
			case "4":
				$result_day = "Thursday";
				break;
			case "5":
				$result_day = "Friday";
				break;
			case "6":
				$result_day = "Saturday";
				break;
		}
	
		return $result_day;
    }

    function get_month( $month ) {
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

    function get_unit( $unit ) { 
        
        $result_unit = '';

        switch ( $unit ) {
			case "d":
				$result_unit = "Day(s)";
				break;
			case "w":
				$result_unit = "Week(s)";
				break;
			case "m":
				$result_unit = "Month(s)";
				break;
			case "y":
				$result_unit = "Year(s)";
				break;
		}
	
		return $result_unit;

    }

?>
