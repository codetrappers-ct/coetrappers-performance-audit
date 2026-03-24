<?php
/**
 * Plugin Name: Codetrappers Performance Audit
 * Description: Starter plugin for capturing and reviewing WordPress performance metrics.
 * Version: 0.1.0
 * Author: Codetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: codetrappers-performance-audit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_PERFORMANCE_AUDIT_VERSION', '0.1.0' );
define( 'COETRAPPERS_PERFORMANCE_AUDIT_FILE', __FILE__ );
define( 'COETRAPPERS_PERFORMANCE_AUDIT_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_PERFORMANCE_AUDIT_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_PERFORMANCE_AUDIT_PATH . 'includes/class-codetrappers-performance-audit.php';

function codetrappers_performance_audit_bootstrap() {
	$plugin = new \Codetrappers\CodetrappersPerformanceAudit\CodetrappersPerformanceAuditPlugin();
	$plugin->boot();
}

codetrappers_performance_audit_bootstrap();
