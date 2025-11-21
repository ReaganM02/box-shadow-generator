<?php
// Exit if accessed directly.
if ( !defined( 'ABSPATH' ) ) {
  exit;
}
get_header();

$context = [
  'headerHeight' => '80px',
]

  ?>
<main class="relative bg-white m-auto border border-zinc-200 h-screen container"
      data-wp-interactive="BoxShadowGenerator"
      <?php echo wp_interactivity_data_wp_context($context, 'BoxShadowGenerator') ?>
      >
  <div class="box-shadow-header p-4 border-b" data-wp-style--height="context.headerHeight">
    <h1 class="font-bold text-lg text-center">Box Shadow Generator</h1>
  </div>
  <div data-wp-on--hidden="state.loading">
    <div class="top-0 left-0 absolute p-2 border w-96 h-screen"
         data-wp-style--top="context.headerHeight">
      <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-md text-white text-sm">New Shadow</button>
    </div>
  </div>
</main>
<?php
get_footer();
