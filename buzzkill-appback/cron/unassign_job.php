<?php 

ini_set( 'max_execution_time', 0 ); 
ini_set( 'memory_limit', '-1');

require( __DIR__ .'/../autoloader_atlas.php');
$config = new \Atlas\Config( file_get_contents( __DIR__ .'/../config.ini'));
require( __DIR__ .'/../autoloader_app.php');

// Unassign job user when job uncompleted
$execute_unassign_job   = \cron::unassign_uncomplete_job( 0 );

?>