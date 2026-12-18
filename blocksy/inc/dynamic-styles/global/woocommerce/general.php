<?php

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound, VariableAnalysis.CodeAnalysis.VariableAnalysis.UndefinedVariable -- Variables belong to the rendering scope.

// quantity input colors
$has_custom_quantity = blocksy_get_theme_mod( 'has_custom_quantity', 'yes' );

if ( 'yes' === $has_custom_quantity ) {
	blocksy_output_colors(
		array(
			'value'     => blocksy_get_theme_mod( 'global_quantity_color' ),
			'default'   => array(
				'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
				'hover'   => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			),
			'css'       => $css,
			'variables' => array(
				'default' => array(
					'selector' => '.quantity',
					'variable' => 'quantity-initial-color',
				),

				'hover'   => array(
					'selector' => '.quantity',
					'variable' => 'quantity-hover-color',
				),
			),
		)
	);

	blocksy_output_colors(
		array(
			'value'     => blocksy_get_theme_mod( 'global_quantity_arrows' ),
			'default'   => array(
				'default'        => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
				'default_type_2' => array( 'color' => 'var(--theme-text-color)' ),
				'hover'          => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			),
			'css'       => $css,
			'variables' => array(
				'default'        => array(
					'selector' => '.quantity[data-type="type-1"]',
					'variable' => 'quantity-arrows-initial-color',
				),

				'default_type_2' => array(
					'selector' => '.quantity[data-type="type-2"]',
					'variable' => 'quantity-arrows-initial-color',
				),

				'hover'          => array(
					'selector' => '.quantity',
					'variable' => 'quantity-arrows-hover-color',
				),
			),
		)
	);
}


// sale badge
blocksy_output_font_css(
	array(
		'font_value' => blocksy_get_theme_mod(
			'product_badge_font',
			blocksy_typography_default_values(
				array(
					'size'        => '12px',
					'variation'   => 'n6',
					'line-height' => '1.1',
				)
			)
		),
		'css'        => $css,
		'tablet_css' => $tablet_css,
		'mobile_css' => $mobile_css,
		'selector'   => '.onsale, .out-of-stock-badge, [class*="ct-woo-badge-"]',
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'saleBadgeColor' ),
		'default'   => array(
			'text'       => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			'background' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
		),
		'css'       => $css,
		'variables' => array(
			'text'       => array(
				'selector' => ':root',
				'variable' => 'badge-text-color',
			),

			'background' => array(
				'selector' => ':root',
				'variable' => 'badge-background-color',
			),
		),
	)
);


// out of stock badge
blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'outOfStockBadgeColor' ),
		'default'   => array(
			'text'       => array( 'color' => '#ffffff' ),
			'background' => array( 'color' => '#24292E' ),
		),
		'css'       => $css,
		'variables' => array(
			'text'       => array(
				'selector' => '.out-of-stock-badge',
				'variable' => 'badge-text-color',
			),

			'background' => array(
				'selector' => '.out-of-stock-badge',
				'variable' => 'badge-background-color',
			),
		),
	)
);


// store notice
blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'wooNoticeContent' ),
		'default'   => array(
			'default' => array( 'color' => '#ffffff' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.demo_store',
				'variable' => 'theme-text-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'wooNoticeBackground' ),
		'default'   => array(
			'default' => array( 'color' => 'var(--theme-palette-color-1)' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.demo_store',
				'variable' => 'background-color',
			),
		),
	)
);


// info message
blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'info_message_text_color' ),
		'default'   => array(
			'default' => array( 'color' => 'var(--theme-text-color)' ),
			'hover'   => array( 'color' => 'var(--theme-link-hover-color)' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-info, .cart-empty, .woocommerce-thankyou-order-received, .wc-block-components-notice-banner.is-info',
				'variable' => 'theme-text-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-info, .cart-empty, .woocommerce-thankyou-order-received, .wc-block-components-notice-banner.is-info',
				'variable' => 'theme-link-hover-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'info_message_background_color' ),
		'default'   => array(
			'default' => array( 'color' => '#F0F1F3' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-info, .cart-empty, .woocommerce-thankyou-order-received, .wc-block-components-notice-banner.is-info',
				'variable' => 'background-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'info_message_button_text_color' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			'hover'   => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-info, .cart-empty, .wc-block-components-notice-banner.is-info',
				'variable' => 'theme-button-text-initial-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-info, .cart-empty, .wc-block-components-notice-banner.is-info',
				'variable' => 'theme-button-text-hover-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'info_message_button_background' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			'hover'   => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-info, .cart-empty, .wc-block-components-notice-banner.is-info',
				'variable' => 'theme-button-background-initial-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-info, .cart-empty, .wc-block-components-notice-banner.is-info',
				'variable' => 'theme-button-background-hover-color',
			),
		),
	)
);


// success message
blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'success_message_text_color' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			'hover'   => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-message, .wc-block-components-notice-banner.is-success',
				'variable' => 'theme-text-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-message, .wc-block-components-notice-banner.is-success',
				'variable' => 'theme-link-hover-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'success_message_background_color' ),
		'default'   => array(
			'default' => array( 'color' => '#F0F1F3' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-message, .wc-block-components-notice-banner.is-success',
				'variable' => 'background-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'success_message_button_text_color' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			'hover'   => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-message, .wc-block-components-notice-banner.is-success',
				'variable' => 'theme-button-text-initial-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-message, .wc-block-components-notice-banner.is-success',
				'variable' => 'theme-button-text-hover-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'success_message_button_background' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
			'hover'   => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-message, .wc-block-components-notice-banner.is-success',
				'variable' => 'theme-button-background-initial-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-message, .wc-block-components-notice-banner.is-success',
				'variable' => 'theme-button-background-hover-color',
			),
		),
	)
);


// error message
blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'error_message_text_color' ),
		'default'   => array(
			'default' => array( 'color' => '#ffffff' ),
			'hover'   => array( 'color' => '#ffffff' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-error, .wc-block-components-notice-banner.is-error',
				'variable' => 'theme-text-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-error, .wc-block-components-notice-banner.is-error',
				'variable' => 'theme-link-hover-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'error_message_background_color' ),
		'default'   => array(
			'default' => array( 'color' => 'rgba(218, 0, 28, 0.7)' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-error, .wc-block-components-notice-banner.is-error',
				'variable' => 'background-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'error_message_button_text_color' ),
		'default'   => array(
			'default' => array( 'color' => '#ffffff' ),
			'hover'   => array( 'color' => '#ffffff' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-error, .wc-block-components-notice-banner.is-error',
				'variable' => 'theme-button-text-initial-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-error, .wc-block-components-notice-banner.is-error',
				'variable' => 'theme-button-text-hover-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'error_message_button_background' ),
		'default'   => array(
			'default' => array( 'color' => '#b92c3e' ),
			'hover'   => array( 'color' => '#9c2131' ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woocommerce-error, .wc-block-components-notice-banner.is-error',
				'variable' => 'theme-button-background-initial-color',
			),

			'hover'   => array(
				'selector' => '.woocommerce-error, .wc-block-components-notice-banner.is-error',
				'variable' => 'theme-button-background-hover-color',
			),
		),
	)
);


// account page
blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'account_nav_text_color' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword() ),
			'active'  => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword() ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.ct-acount-nav',
				'variable' => 'account-nav-text-initial-color',
			),

			'active'  => array(
				'selector' => '.ct-acount-nav',
				'variable' => 'account-nav-text-active-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'account_nav_background_color' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword() ),
			'active'  => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword() ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.ct-acount-nav',
				'variable' => 'account-nav-background-initial-color',
			),

			'active'  => array(
				'selector' => '.ct-acount-nav',
				'variable' => 'account-nav-background-active-color',
			),
		),
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'account_nav_divider_color' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword() ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.ct-acount-nav',
				'variable' => 'account-nav-divider-color',
			),
		),
	)
);

blocksy_output_box_shadow(
	array(
		'css'      => $css,
		'selector' => '.ct-acount-nav',
		'value'    => blocksy_get_theme_mod(
			'account_nav_shadow',
			blocksy_box_shadow_value(
				array(
					'enable'   => false,
					'h_offset' => 0,
					'v_offset' => 10,
					'blur'     => 20,
					'spread'   => 0,
					'inset'    => false,
					'color'    => array(
						'color' => 'rgba(0, 0, 0, 0.03)',
					),
				)
			)
		),
	)
);


// cart page
blocksy_output_border(
	array(
		'css'          => $css,
		'tablet_css'   => $tablet_css,
		'mobile_css'   => $mobile_css,
		'selector'     => '.ct-woocommerce-cart-form .cart_totals',
		'variableName' => 'cart-totals-border',
		'value'        => blocksy_get_theme_mod( 'cart_totals_border' ),
		'default'      => array(
			'width' => 2,
			'style' => 'solid',
			'color' => array(
				'color' => 'var(--theme-border-color)',
			),
		),
		'responsive'   => true,
	)
);

blocksy_output_spacing(
	array(
		'css'        => $css,
		'tablet_css' => $tablet_css,
		'mobile_css' => $mobile_css,
		'selector'   => '.ct-woocommerce-cart-form .cart_totals',
		'property'   => 'cart-totals-border-radius',
		'value'      => blocksy_get_theme_mod(
			'cart_totals_border_radius',
			blocksy_spacing_value()
		),
	)
);

blocksy_output_spacing(
	array(
		'css'        => $css,
		'tablet_css' => $tablet_css,
		'mobile_css' => $mobile_css,
		'selector'   => '.ct-woocommerce-cart-form .cart_totals',
		'property'   => 'cart-totals-padding',
		'value'      => blocksy_get_theme_mod(
			'cart_totals_padding',
			array(
				'desktop' => blocksy_spacing_value(
					array(
						'top'    => '30px',
						'left'   => '30px',
						'right'  => '30px',
						'bottom' => '30px',
					)
				),
				'tablet'  => blocksy_spacing_value(
					array(
						'top'    => '25px',
						'left'   => '25px',
						'right'  => '25px',
						'bottom' => '25px',
					)
				),
				'mobile'  => blocksy_spacing_value(
					array(
						'top'    => '25px',
						'left'   => '25px',
						'right'  => '25px',
						'bottom' => '25px',
					)
				),
			)
		),
	)
);


// checkout page
blocksy_output_border(
	array(
		'css'          => $css,
		'tablet_css'   => $tablet_css,
		'mobile_css'   => $mobile_css,
		'selector'     => '.ct-order-review',
		'variableName' => 'order-review-border',
		'value'        => blocksy_get_theme_mod( 'checkout_order_border' ),
		'default'      => array(
			'width' => 2,
			'style' => 'solid',
			'color' => array(
				'color' => 'var(--theme-border-color)',
			),
		),
		'responsive'   => true,
	)
);

blocksy_output_spacing(
	array(
		'css'        => $css,
		'tablet_css' => $tablet_css,
		'mobile_css' => $mobile_css,
		'selector'   => '.ct-order-review',
		'property'   => 'order-review-border-radius',
		'value'      => blocksy_get_theme_mod(
			'checkout_order_border_radius',
			blocksy_spacing_value()
		),
	)
);

blocksy_output_spacing(
	array(
		'css'        => $css,
		'tablet_css' => $tablet_css,
		'mobile_css' => $mobile_css,
		'selector'   => '.ct-order-review',
		'property'   => 'order-review-padding',
		'value'      => blocksy_get_theme_mod(
			'checkout_order_padding',
			array(
				'desktop' => blocksy_spacing_value(
					array(
						'top'    => '35px',
						'left'   => '35px',
						'right'  => '35px',
						'bottom' => '35px',
					)
				),
				'tablet'  => blocksy_spacing_value(
					array(
						'top'    => '30px',
						'left'   => '30px',
						'right'  => '30px',
						'bottom' => '30px',
					)
				),
				'mobile'  => blocksy_spacing_value(
					array(
						'top'    => '25px',
						'left'   => '25px',
						'right'  => '25px',
						'bottom' => '25px',
					)
				),
			)
		),
	)
);

blocksy_output_spacing(
	array(
		'css'         => $css,
		'tablet_css'  => $tablet_css,
		'mobile_css'  => $mobile_css,
		'selector'    => '.ct-checkout-cart-item',
		'property'    => 'theme-border-radius',
		'value'       => blocksy_get_theme_mod(
			'checkout_product_image_border_radius',
			blocksy_spacing_value()
		),
		'empty_value' => 3,
	)
);


// woo listing top
blocksy_output_font_css(
	array(
		'font_value' => blocksy_get_theme_mod(
			'shop_results_count_font',
			blocksy_typography_default_values(
				array(
					'size'           => '11px',
					'variation'      => 'n5',
					'letter-spacing' => '0.05em',
					'text-transform' => 'uppercase',
				)
			)
		),
		'css'        => $css,
		'tablet_css' => $tablet_css,
		'mobile_css' => $mobile_css,
		'selector'   => '.woo-listing-top .woocommerce-result-count',
	)
);

blocksy_output_colors(
	array(
		'value'     => blocksy_get_theme_mod( 'shop_results_count_color' ),
		'default'   => array(
			'default' => array( 'color' => Blocksy_Css_Injector::get_skip_rule_keyword( 'DEFAULT' ) ),
		),
		'css'       => $css,
		'variables' => array(
			'default' => array(
				'selector' => '.woo-listing-top .woocommerce-result-count',
				'variable' => 'theme-text-color',
			),
		),
	)
);
