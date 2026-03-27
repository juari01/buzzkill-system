<?php

	$navigation = [
		[
			'name'     => 'Dashboard',
			// 'function' => 'load_page( "dashboard" ); navbar_display_none();',
			'function' => '',
			'icon'     => '',
			'security' => ''
		],
		[
			'name'     => 'Reports',
			'function' => 'load_page( "report/job", {}, report.init_actions ); navbar_display_none();',
			'icon'     => '',
			'security' => '',
		],
		[
			'name'     => 'Customers',
			'function' => 'load_page( "customer", {}, customer.init_actions ); navbar_display_none();',
			'icon'     => '',
			'security' => ''
		],
		[
			'name'     => 'Properties',
			'function' => 'load_page( "property", {}, property.init_actions ); navbar_display_none();',
			'icon'     => '',
			'security' => ''
		],
		[
			'name'     => 'Jobs',
			'function' => 'load_page( "job", {}, job.init_actions ); navbar_display_none();',
			'icon'     => '',
			'security' => ''
		],
		[
			'name'     => 'Files',
			'function' => 'load_page( "files",  {}, files.init_actions ); navbar_display_none();',
			'icon'     => '',
			'security' => ''
		],
		[
			'name'     => 'Administration',
			'function' => '',
			'icon'     => '',
			'security' => 'admin',
			'children' => [
				[
					'name'     => 'Groups',
					'function' => 'load_page( "admin/groups", {}, groups.init_actions ); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
				[
					'name'     => 'Users',
					'function' => 'load_page( "admin/users", {}, users.init_actions ); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
				[
					'name'     => 'Paths',
				    'function' => 'load_page( "admin/paths", {}, paths.init_actions); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
				[
					'name'     => 'Area',
					'function' => 'load_page( "admin/area", {}, areas.init_actions ); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
				[
					'name'     => 'Zone',
				    'function' => 'load_page( "admin/zone", {}, zones.init_actions); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
				[
					'name'     => 'Chemicals',
				    'function' => 'load_page( "admin/chemical", {}, chemical.init_actions); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
				[
					'name'     => 'Service',
				    'function' => 'load_page( "admin/service", {}, services.init_actions); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
				[
					'name'     => 'Subscription',
				    'function' => 'load_page( "admin/subscription", {}, subscriptions.init_actions); navbar_display_none();',
					'icon'     => 'image.png',
					'security' => 'admin'
				],
			]
		]
	];

?>
