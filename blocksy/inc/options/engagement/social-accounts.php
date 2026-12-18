<?php
/**
 * Social Accounts
 *
 * @copyright 2019-present Creative Themes
 * @license   http://www.gnu.org/copyleft/gpl.html GNU General Public License
 * @package   Blocksy
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Include scope, variables are local to blocksy_get_options().

$social_section_options = array();
$network_labels         = wp_list_pluck( blocksy_get_social_networks_list(), 'label' );
natcasesort( $network_labels );

foreach ( $network_labels as $id => $label ) {
	$social_section_options[ $id ] = array(
		'label'   => $label,
		'type'    => 'text',
		'design'  => 'block',
		'value'   => '',
		'setting' => array( 'transport' => 'postMessage' ),
	);
}

$options = array( // phpcs:ignore VariableAnalysis.CodeAnalysis.VariableAnalysis.UnusedVariable -- Read by the options loader.
	blocksy_rand_md5()       => array(
		'type' => 'ct-divider',
	),

	'social_section_options' => array(
		'label'         => __( 'Social Network Accounts', 'blocksy' ),
		'type'          => 'ct-panel',
		'setting'       => array( 'transport' => 'postMessage' ),
		'search'        => array(
			'label' => __( 'Search networks', 'blocksy' ),
			'clear' => __( 'Clear search', 'blocksy' ),
			'empty' => __( 'No matching networks.', 'blocksy' ),
		),
		'inner-options' => $social_section_options,
	),
);
