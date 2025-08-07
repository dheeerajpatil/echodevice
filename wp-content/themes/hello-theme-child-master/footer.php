<?php
/**
 * The template for displaying the footer.
 *
 * Contains the body & html closing tags.
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {
	if ( hello_elementor_display_header_footer() ) {
		if ( did_action( 'elementor/loaded' ) && hello_header_footer_experiment_active() ) {
			get_template_part( 'template-parts/dynamic-footer' );
		} else {
			get_template_part( 'template-parts/footer' );
		}
	}
}
?>

<?php wp_footer(); ?>
<script>
function attachJivoListeners() {
  const chatButtons = document.querySelectorAll(".open-jivochat");

  chatButtons.forEach(function (btn) {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      jivo_api.open();
    });
  });
}
	
  // This is triggered when JivoChat is fully loaded and safe
  function jivo_onLoadCallback() {
    attachJivoListeners();
  }

function waitForJivoAndBind() {
  if (typeof jivo_api !== "undefined" && typeof jivo_api.open === "function") {
    attachJivoListeners();
  } else {
    setTimeout(waitForJivoAndBind, 500); // keep trying
  }
}

document.addEventListener("DOMContentLoaded", waitForJivoAndBind);

</script> 
<script src="https://code.jivosite.com/widget/2EDZ94mzYL" async></script>


</body>
</html>
