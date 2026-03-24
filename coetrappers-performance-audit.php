<?php
/**
 * Plugin Name: Coetrappers Performance Audit
 * Description: Starter plugin for capturing and reviewing WordPress performance metrics.
 * Version: 0.1.0
 * Author: Coetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: coetrappers-performance-audit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_PERFORMANCE_AUDIT_VERSION', '0.1.0' );
define( 'COETRAPPERS_PERFORMANCE_AUDIT_FILE', __FILE__ );
define( 'COETRAPPERS_PERFORMANCE_AUDIT_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_PERFORMANCE_AUDIT_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_PERFORMANCE_AUDIT_PATH . 'includes/class-coetrappers-performance-audit.php';

function coetrappers_performance_audit_bootstrap() {
	$plugin = new \Coetrappers\CoetrappersPerformanceAudit\CoetrappersPerformanceAuditPlugin();
	$plugin->boot();
}

coetrappers_performance_audit_bootstrap();
