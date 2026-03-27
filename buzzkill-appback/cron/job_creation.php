<?php 

ini_set( 'max_execution_time', 0 ); 
ini_set( 'memory_limit', '-1');

require( __DIR__ .'/../autoloader_atlas.php');
$config = new \Atlas\Config( file_get_contents( __DIR__ .'/../config.ini'));
require( __DIR__ .'/../autoloader_app.php');

// Job creation "DAY"
$execute_job_day   = \cron::job_creation_day('d');

// Job creation "WEEK"
$execute_job_week  = \cron::job_creation_week('w');

// Job creation "MONTH"
$execute_job_month = \cron::job_creation_month('m');

// Job creation "YEAR"
$execute_job_year  = \cron::job_creation_year('y');

?>