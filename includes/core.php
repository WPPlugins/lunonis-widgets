<?php
/**
 * The three widgets: allowed values, sanitising, markup, scripts, shortcodes and blocks.
 *
 * @package LunonisWidgets
 */

defined( 'ABSPATH' ) || exit;

/**
 * The widgets. `script`: the service's file that draws the box, loaded only on pages that show it. `class`: the box the
 * script looks for. `button`: whether the drawn box has a button that leads to the service. `links`: where the optional
 * credit link goes, by language; its keys are the languages the widget has.
 *
 * @return array<string,array{shortcode:string,class:string,script:string,brand:string,button:bool,links:array<string,string>}>
 */
function lunonis_widgets_all() {
	return array(
		'moon'          => array(
			'shortcode' => 'lunonis_moon',
			'class'     => 'lunonis-moon',
			'script'    => 'https://lunonis.com/widget/moon.js',
			'brand'     => 'Lunonis',
			'button'    => false,
			'links'     => array(
				'en' => 'https://lunonis.com/moon-calendar',
				'es' => 'https://lunonis.com/es/calendario-lunar',
				'pt' => 'https://lunonis.com/pt/calendario-lunar',
				'fr' => 'https://lunonis.com/fr/calendrier-lunaire',
				'de' => 'https://lunonis.com/de/mondkalender',
				'it' => 'https://lunonis.com/it/calendario-lunare',
				'pl' => 'https://lunonis.com/pl/kalendarz-ksiezycowy',
				'tr' => 'https://lunonis.com/tr/ay-takvimi',
				'ja' => 'https://lunonis.com/ja/moon-calendar',
				'zh' => 'https://lunonis.com/zh/moon-calendar',
				'uk' => 'https://lunonis.com/uk/misiachnyi-kalendar',
				'ko' => 'https://lunonis.com/ko/moon-calendar',
				'id' => 'https://lunonis.com/id/moon-calendar',
				'nl' => 'https://lunonis.com/nl/maankalender',
			),
		),
		'birth-chart'   => array(
			'shortcode' => 'lunonis_birth_chart',
			'class'     => 'lunonis-birth',
			'script'    => 'https://lunonis.com/widget/birth.js',
			'brand'     => 'Lunonis',
			'button'    => true,
			'links'     => array(
				'en' => 'https://lunonis.com/birth-chart-calculator',
				'es' => 'https://lunonis.com/es/carta-astral',
				'pt' => 'https://lunonis.com/pt/mapa-astral',
				'fr' => 'https://lunonis.com/fr/theme-astral',
				'de' => 'https://lunonis.com/de/geburtshoroskop-berechnen',
				'it' => 'https://lunonis.com/it/tema-natale',
				'pl' => 'https://lunonis.com/pl/horoskop-urodzeniowy',
				'tr' => 'https://lunonis.com/tr/dogum-haritasi',
				'ja' => 'https://lunonis.com/ja/birth-chart-calculator',
				'zh' => 'https://lunonis.com/zh/birth-chart-calculator',
				'uk' => 'https://lunonis.com/uk/natalna-karta',
				'ko' => 'https://lunonis.com/ko/birth-chart-calculator',
				'id' => 'https://lunonis.com/id/birth-chart-calculator',
				'nl' => 'https://lunonis.com/nl/geboortehoroscoop-berekenen',
			),
		),
		'compatibility' => array(
			'shortcode' => 'lunonis_compatibility',
			'class'     => 'synastia-compat',
			'script'    => 'https://synastia.com/widget/compat.js',
			'brand'     => 'Synastia',
			'button'    => true,
			'links'     => array(
				'en' => 'https://synastia.com/compatibility-by-date-of-birth',
				'es' => 'https://synastia.com/es/sinastria-de-pareja',
				'pt' => 'https://synastia.com/pt/sinastria-amorosa',
				'fr' => 'https://synastia.com/fr/synastrie-couple',
				'de' => 'https://synastia.com/de/partnerhoroskop',
				'it' => 'https://synastia.com/it/sinastria-di-coppia',
				'pl' => 'https://synastia.com/pl/horoskop-partnerski',
				'tr' => 'https://synastia.com/tr/burc-uyumu-dogum-haritasi',
				'uk' => 'https://synastia.com/uk/sumisnist-za-datoyu-narodzhennya',
				'nl' => 'https://synastia.com/nl/relatiehoroscoop',
			),
		),
	);
}

/**
 * Name and description of a widget, for the admin screens.
 *
 * @param string $id Widget id.
 * @return array{0:string,1:string}
 */
function lunonis_widgets_label( $id ) {
	$labels = array(
		'moon'          => array( __( 'Moon Today', 'lunonis-widgets' ), __( 'Today\'s Moon phase, Moon sign and the next New and Full Moon.', 'lunonis-widgets' ) ),
		'birth-chart'   => array( __( 'Birth Chart', 'lunonis-widgets' ), __( 'Visitors enter a birth date and see their Sun and Moon signs.', 'lunonis-widgets' ) ),
		'compatibility' => array( __( 'Compatibility', 'lunonis-widgets' ), __( 'Visitors enter two birthdays and see how well the two birth charts match.', 'lunonis-widgets' ) ),
	);
	return $labels[ $id ];
}

/**
 * Native names of the languages.
 *
 * @return array<string,string>
 */
function lunonis_widgets_languages() {
	return array(
		'en' => 'English',
		'es' => 'Español',
		'pt' => 'Português',
		'fr' => 'Français',
		'de' => 'Deutsch',
		'it' => 'Italiano',
		'pl' => 'Polski',
		'tr' => 'Türkçe',
		'ja' => '日本語',
		'zh' => '简体中文',
		'uk' => 'Українська',
		'ko' => '한국어',
		'id' => 'Bahasa Indonesia',
		'nl' => 'Nederlands',
	);
}

/**
 * Clean the attributes. Anything not on the allow list falls back to a default.
 *
 * @param mixed $atts Raw values (shortcode, block or widget).
 * @return array{lang:string,size:string,theme:string}
 */
function lunonis_widgets_clean_atts( $atts ) {
	$atts  = is_array( $atts ) ? $atts : array();
	$value = static function ( $key, $allowed, $fallback ) use ( $atts ) {
		$v = isset( $atts[ $key ] ) && is_scalar( $atts[ $key ] ) ? sanitize_key( $atts[ $key ] ) : '';
		return in_array( $v, $allowed, true ) ? $v : $fallback;
	};
	return array(
		'lang'  => $value( 'lang', array_keys( lunonis_widgets_languages() ), 'auto' ),
		'size'  => $value( 'size', array( 'small', 'wide' ), 'small' ),
		'theme' => $value( 'theme', array( 'light', 'dark' ), 'light' ),
	);
}

/**
 * One of the two settings, both off by default.
 *
 * @param string $name `credit` or `hide_button`.
 * @return bool
 */
function lunonis_widgets_option( $name ) {
	$options = get_option( 'lunonis_widgets_options', array() );
	return is_array( $options ) && ! empty( $options[ $name ] );
}

/**
 * Load what a widget needs. Called only when that widget is output.
 *
 * @param string $id Widget id.
 */
function lunonis_widgets_enqueue( $id ) {
	$widget = lunonis_widgets_all()[ $id ];
	wp_enqueue_script(
		'lunonis-widgets-' . $id,
		$widget['script'],
		array(),
		null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- The service sets its own cache headers.
		array(
			'strategy'  => 'async',
			'in_footer' => true,
		)
	);
	if ( $widget['button'] && lunonis_widgets_option( 'hide_button' ) ) {
		wp_enqueue_script( 'lunonis-widgets-hide-button', LUNONIS_WIDGETS_URL . 'assets/hide-button.js', array(), LUNONIS_WIDGETS_VERSION, array( 'in_footer' => true ) );
	}
}

/**
 * Build the box. The credit link, when the site owner has switched it on, is the brand name only and nofollow.
 *
 * @param string $id   Widget id.
 * @param mixed  $atts Raw attributes.
 * @return string HTML, already escaped.
 */
function lunonis_widgets_render( $id, $atts ) {
	$widget = lunonis_widgets_all()[ $id ];
	$a      = lunonis_widgets_clean_atts( $atts );
	$lang   = 'auto' === $a['lang'] ? strtolower( substr( determine_locale(), 0, 2 ) ) : $a['lang'];
	if ( ! isset( $widget['links'][ $lang ] ) ) {
		$lang = 'en';
	}

	lunonis_widgets_enqueue( $id );

	$credit = lunonis_widgets_option( 'credit' )
		? '<a href="' . esc_url( $widget['links'][ $lang ] ) . '" rel="nofollow">' . esc_html( $widget['brand'] ) . '</a>'
		: '';
	return sprintf(
		'<div class="%1$s" data-lang="%2$s" data-size="%3$s" data-theme="%4$s">%5$s</div>',
		esc_attr( $widget['class'] ),
		esc_attr( $lang ),
		esc_attr( $a['size'] ),
		esc_attr( $a['theme'] ),
		$credit
	);
}

/** [lunonis_moon], [lunonis_birth_chart] and [lunonis_compatibility], each with lang, size and theme. */
function lunonis_widgets_register_shortcodes() {
	foreach ( lunonis_widgets_all() as $id => $widget ) {
		add_shortcode(
			$widget['shortcode'],
			static function ( $atts ) use ( $id ) {
				return lunonis_widgets_render( $id, $atts );
			}
		);
	}
}

/** Register the blocks from blocks/<id>/block.json; the front end is rendered by PHP. */
function lunonis_widgets_register_blocks() {
	wp_register_script(
		'lunonis-widgets-editor',
		LUNONIS_WIDGETS_URL . 'assets/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		LUNONIS_WIDGETS_VERSION,
		true
	);
	wp_set_script_translations( 'lunonis-widgets-editor', 'lunonis-widgets' );

	$names = lunonis_widgets_languages();
	$data  = array();
	foreach ( lunonis_widgets_all() as $id => $widget ) {
		$languages = array();
		foreach ( array_keys( $widget['links'] ) as $code ) {
			$languages[] = array(
				'value' => $code,
				'label' => $names[ $code ],
			);
		}
		$data[ 'lunonis-widgets/' . $id ] = array(
			'title'     => lunonis_widgets_label( $id )[0],
			'languages' => $languages,
		);
		register_block_type(
			LUNONIS_WIDGETS_DIR . 'blocks/' . $id,
			array(
				'render_callback' => static function ( $attributes ) use ( $id ) {
					return '<div ' . get_block_wrapper_attributes() . '>' . lunonis_widgets_render( $id, $attributes ) . '</div>';
				},
			)
		);
	}
	wp_add_inline_script( 'lunonis-widgets-editor', 'window.lunonisWidgets = ' . wp_json_encode( $data ) . ';', 'before' );
}
