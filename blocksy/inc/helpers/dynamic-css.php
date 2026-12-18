<?php

function blocksy_has_css_in_files() {
	/**
	 * Filters whether global dynamic CSS is served from generated files.
	 *
	 * @since 1.6.2
	 *
	 * @param bool $has_files_cache Whether global dynamic CSS files are available.
	 */
	return apply_filters( 'blocksy:dynamic-css:has_files_cache', false );
}

function blocksy_is_global_dynamic_css_up_to_date() {
	return blocksy_manager()->dynamic_css->is_global_css_up_to_date();
}

function blocksy_get_all_dynamic_styles_for( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'context'       => null,
			'fonts_manager' => null,
		)
	);

	$css        = new Blocksy_Css_Injector(
		array(
			'fonts_manager' => $args['fonts_manager'],
		)
	);
	$mobile_css = new Blocksy_Css_Injector(
		array(
			'fonts_manager' => $args['fonts_manager'],
		)
	);
	$tablet_css = new Blocksy_Css_Injector(
		array(
			'fonts_manager' => $args['fonts_manager'],
		)
	);

	blocksy_theme_get_dynamic_styles(
		array(
			'name'        => 'global',
			'css'         => $css,
			'mobile_css'  => $mobile_css,
			'tablet_css'  => $tablet_css,
			'context'     => $args['context'],
			'chunk'       => 'global',
			'forced_call' => true,
		)
	);

	/**
	 * Fires when collecting global dynamic CSS styles.
	 *
	 * @since 1.6.2
	 *
	 * @param array $args {
	 *     Dynamic CSS collectors and context.
	 *
	 *     @type string|null          $context    Output context.
	 *     @type Blocksy_Css_Injector $css        Desktop CSS injector.
	 *     @type Blocksy_Css_Injector $tablet_css Tablet CSS injector.
	 *     @type Blocksy_Css_Injector $mobile_css Mobile CSS injector.
	 * }
	 */
	do_action(
		'blocksy:global-dynamic-css:enqueue',
		array(
			'context'    => $args['context'],
			'css'        => $css,
			'tablet_css' => $tablet_css,
			'mobile_css' => $mobile_css,
		)
	);

	return array(
		'css'        => $css,
		'tablet_css' => $tablet_css,
		'mobile_css' => $mobile_css,
	);
}

function blocksy_get_dynamic_css_file_content( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'context' => null,
		)
	);

	$css_output = blocksy_get_all_dynamic_styles_for(
		array(
			'context' => $args['context'],
		)
	);

	$css        = $css_output['css'];
	$tablet_css = $css_output['tablet_css'];
	$mobile_css = $css_output['mobile_css'];

	// $content = "/* Desktop CSS */";
	$content  = '';
	$content .= trim( $css->build_css_structure() );

	// $content .= "\n\n/* Tablet CSS */\n";
	$content .= '@media (max-width: 999.98px) {';
	$content .= '  ' . trim( $tablet_css->build_css_structure() );
	$content .= '}';

	// $content .= "\n\n/* Mobile CSS */\n";
	$content .= '@media (max-width: 689.98px) {';
	$content .= trim( $mobile_css->build_css_structure() );
	$content .= '}';

	return $content;
}

function blocksy_dynamic_styles_should_call( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'context'     => null,
			'chunk'       => null,
			'forced_call' => false,
		)
	);

	if ( ! $args['context'] ) {
		throw new Error( '$context not provided. This is required!' );
	}

	if ( ! $args['chunk'] ) {
		throw new Error( '$chunk not provided. This is required!' );
	}

	if ( ! $args['forced_call'] && blocksy_has_css_in_files() ) {
		if ( 'inline' === $args['context'] ) {
			if ( 'global' === $args['chunk'] || 'woocommerce' === $args['chunk'] ) {
				return false;
			}
		}

		if ( 'files:global' === $args['context'] ) {
			if ( 'woocommerce' === $args['chunk'] ) {
				if ( ! class_exists( 'WooCommerce' ) ) {
					return false;
				}
			} else {
				if ( 'global' !== $args['chunk'] ) {
					return false;
				}
			}
		}
	}

	return true;
}

/**
 * Evaluate a file with dynamic styles.
 *
 * @param string $name Name of dynamic CSS file.
 * @param array $variables list of data to pass in file.
 * @throws Error When $css not provided.
 */
function blocksy_theme_get_dynamic_styles( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'path'        => null,
			'name'        => '',
			'css'         => null,

			'context'     => null,
			'chunk'       => null,
			'forced_call' => false,
			'prefixes'    => null,
		)
	);

	if ( ! isset( $args['css'] ) ) {
		throw new Error( '$css instance not provided. This is required!' );
	}

	if ( ! blocksy_dynamic_styles_should_call( $args ) ) {
		return;
	}

	if ( ! $args['path'] ) {
		$args['path'] = get_template_directory() . '/inc/dynamic-styles/' . $args['name'] . '.php';
	}

	if ( ! $args['prefixes'] ) {
		blocksy_get_variables_from_file( $args['path'], array(), $args );
	} else {
		foreach ( $args['prefixes'] as $prefix ) {
			blocksy_get_variables_from_file(
				$args['path'],
				array(),
				array_merge(
					$args,
					array(
						'prefix' => $prefix,
					)
				)
			);
		}
	}
}

function blocksy_has_dynamic_css_in_frontend() {
	$is_site_preview = isset( $_REQUEST['wp_site_preview'] );

	// wp_site_preview is a special IFRAME_REQUEST.
	// It is placed in the new Appearanca -> Design view for classic themes.
	if ( $is_site_preview ) {
		return true;
	}

	if ( defined( 'IFRAME_REQUEST' ) && IFRAME_REQUEST ) {
		return false;
	}

	return true;
}
