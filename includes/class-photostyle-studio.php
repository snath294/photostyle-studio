<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class PhotoStyle_Studio {
 private static $instance = null;
 public static function instance() {
  if ( null === self::$instance ) { self::$instance = new self(); }
  return self::$instance;
 }
 private function __construct() {
  add_shortcode( 'photostyle_studio', array( $this, 'render_shortcode' ) );
  add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
 }
 public function register_assets() {
  wp_register_style( 'photostyle-studio', PHOTOSTYLE_STUDIO_URL . 'public/css/editor.css', array(), PHOTOSTYLE_STUDIO_VERSION );
  wp_register_script( 'photostyle-studio', PHOTOSTYLE_STUDIO_URL . 'public/js/editor.js', array(), PHOTOSTYLE_STUDIO_VERSION, true );
 }
 public function render_shortcode( $atts = array(), $content = null ) {
  wp_enqueue_style( 'photostyle-studio' ); wp_enqueue_script( 'photostyle-studio' );
  $id = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'photostyle-studio-' ) : 'photostyle-studio-' . wp_rand( 1000, 999999 );
  ob_start(); ?>
  <section id="<?php echo esc_attr( $id ); ?>" class="pss-app" data-pss-app aria-label="<?php esc_attr_e( 'PhotoStyle Studio photo editor', 'photostyle-studio' ); ?>">
   <header class="pss-header"><div><p class="pss-eyebrow"><?php esc_html_e( 'FREE ONLINE PHOTO EDITOR', 'photostyle-studio' ); ?></p><h2>PhotoStyle Studio</h2><p class="pss-subtitle"><?php esc_html_e( 'Give your photos a fresh look with one-click styles and simple editing tools.', 'photostyle-studio' ); ?></p></div><span class="pss-free-label">100% Free</span></header>
   <div class="pss-workspace">
    <aside class="pss-sidebar">
     <div class="pss-panel-section"><h3>Your photo</h3><label class="pss-upload-button">＋ Upload photo<input type="file" accept="image/jpeg,image/png,image/webp" data-pss-upload></label><p class="pss-help">JPG, PNG or WebP. Up to 15 MB. Your image stays in this browser.</p></div>
     <div class="pss-panel-section"><div class="pss-section-heading"><h3>Presets</h3><span>12</span></div><div class="pss-preset-grid" data-pss-presets></div></div>
     <div class="pss-panel-section"><h3>Adjustments</h3>
      <?php $controls = array( 'brightness' => array( 'Brightness', 50, 150, 100 ), 'contrast' => array( 'Contrast', 50, 150, 100 ), 'saturation' => array( 'Saturation', 0, 200, 100 ), 'warmth' => array( 'Warmth', -50, 50, 0 ) ); foreach ( $controls as $key => $c ) : ?>
       <label class="pss-range-label" for="<?php echo esc_attr( $id . '-' . $key ); ?>"><span><?php echo esc_html( $c[0] ); ?></span><output data-pss-output="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $c[3] ); ?></output></label>
       <input id="<?php echo esc_attr( $id . '-' . $key ); ?>" class="pss-range" type="range" min="<?php echo esc_attr( $c[1] ); ?>" max="<?php echo esc_attr( $c[2] ); ?>" value="<?php echo esc_attr( $c[3] ); ?>" data-pss-control="<?php echo esc_attr( $key ); ?>">
      <?php endforeach; ?>
     </div>
     <div class="pss-panel-section"><h3>Transform</h3><div class="pss-button-row"><button type="button" class="pss-secondary-button" data-pss-rotate>↻ Rotate</button><button type="button" class="pss-secondary-button" data-pss-flip>↔ Flip</button></div><button type="button" class="pss-text-button" data-pss-reset>Reset edits</button></div>
    </aside>
    <main class="pss-main"><div class="pss-canvas-toolbar"><span data-pss-status role="status" aria-live="polite">Upload a photo to begin</span><div class="pss-button-row"><button type="button" class="pss-secondary-button" data-pss-before disabled>Hold to compare</button><button type="button" class="pss-primary-button" data-pss-download disabled>Download photo</button></div></div>
     <div class="pss-canvas-wrap"><div class="pss-empty-state" data-pss-empty><div class="pss-empty-icon">✦</div><h3>Your creativity starts here</h3><p>Upload a photo and choose a preset to see the transformation.</p></div><canvas data-pss-canvas aria-label="Edited photo preview" hidden></canvas></div>
     <p class="pss-footer-note">PhotoStyle Studio processes your photo locally in your browser. Nothing is uploaded to this website by this editor.</p>
    </main>
   </div>
  </section>
  <?php return ob_get_clean();
 }
}
