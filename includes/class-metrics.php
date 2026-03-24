<?php
namespace Codetrappers\CodetrappersPerformanceAudit;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Metrics {
	public static function capture() {
		return array(
			'memory_usage' => size_format( memory_get_usage( true ) ),
			'php_version'  => PHP_VERSION,
			'timestamp'    => current_time( 'mysql', true ),
		);
	}
}
