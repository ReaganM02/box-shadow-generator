<?php
// Exit if accessed directly.
if ( !defined( 'ABSPATH' ) ) {
  exit;
}

define( 'BOX_SHADOW_PATH', get_template_directory() );
define( 'BOX_SHADOW_DIR', get_stylesheet_directory_uri() );
define( 'BOX_SHADOW_VERSION', '1.0.0' );


add_action( 'wp_enqueue_scripts', function () {
  wp_enqueue_script_module(
    'rgnmhn-box-shadow-generator',
    BOX_SHADOW_DIR . '/assets/dist/box-shadow-generator.js',
    [ '@wordpress/interactivity' ],
    BOX_SHADOW_VERSION,
  );


  wp_register_style( 'rgnmhn-box-shadow-font', false, [], BOX_SHADOW_VERSION );
  wp_enqueue_style( 'rgnmhn-box-shadow-font', '', [], BOX_SHADOW_VERSION );

  $fontPath = BOX_SHADOW_DIR . '/assets/fonts/';

  $fontTypes = [
    400 => 'inter-regular',
    700 => 'inter-bold',
    500 => 'inter-medium',
    600 => 'inter-semi-bold',
  ];

  $output = '';
  $fontFaceTemplate = '
        @font-face {
            font-family: "InterVar";
            src: url("%s") format("woff2");
            font-weight: %d;
            font-style: normal;
            font-display: swap;
            font-optical-sizing: auto;
        }';

  foreach ( $fontTypes as $fontWeight => $fileName ) {
    $fontURL = $fontPath . $fileName . '.woff2';
    $output .= sprintf(
      $fontFaceTemplate,
      esc_url( $fontURL ),
      absint( $fontWeight ),
    );
  }

  wp_add_inline_style( 'rgnmhn-box-shadow-font', $output );

  wp_enqueue_style(
    'rgnmhn-box-shadow-generator',
    BOX_SHADOW_DIR . '/assets/css/box-shadow-generator.css',
    [],
    BOX_SHADOW_VERSION,
  );

} );

function boxShadowGetTemplate( string $file )
{
  $file = BOX_SHADOW_PATH . '/templates/' . $file . '.php';
  if ( $file ) {
    require_once $file;
  }
  else {
    echo 'File not found';
  }
}
