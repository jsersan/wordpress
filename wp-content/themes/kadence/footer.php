<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package kadence
 */

namespace Kadence;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hook for bottom of inner wrap.
 */
do_action( 'kadence_after_content' );
?>
	</main><!-- #inner-wrap -->
	<?php
	do_action( 'kadence_before_footer' );
	/**
	 * Kadence footer hook.
	 *
	 * @hooked Kadence/footer_markup - 10
	 */
	do_action( 'kadence_footer' );

	do_action( 'kadence_after_footer' );
	?>
</div><!-- #wrapper -->
<?php do_action( 'kadence_after_wrapper' ); ?>

<?php wp_footer(); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Buscar todas las cards por la clase correcta
    const cards = document.querySelectorAll('.project-card');
    
    console.log('Total cards encontradas: ' + cards.length);
    
    // Mapeo de URLs por título
    const urlMap = {
        'Javascript': 'https://developer.mozilla.org/es/docs/Web/JavaScript',
        'AJAX': 'https://api.jquery.com/jQuery.ajax/',
        'Jquery': 'https://api.jquery.com/',
        'Angular': 'https://angular.io/docs',
        'React': 'https://react.dev/',
        'Vue': 'https://vuejs.org/',
        'mySQL': 'https://dev.mysql.com/doc/',
        'Ionic': 'https://ionicframework.com/docs',
        'MongoDB': 'https://www.mongodb.com/docs/',
        'Firebase': 'https://firebase.google.com/docs',
        'Google Maps': 'https://developers.google.com/maps/documentation/javascript',
        'GIS: Openlayer': 'https://openlayers.org/doc/'
    };
    
    cards.forEach(function(card) {
        // Buscar el título dentro de la card usando la clase correcta
        const titleElement = card.querySelector('.card-title');
        if (titleElement) {
            const title = titleElement.textContent.trim();
            const url = urlMap[title];
            
            if (url) {
                card.style.cursor = 'pointer';
                card.addEventListener('click', function() {
                    window.open(url, '_blank');
                });
                console.log('✓ Card configurada: ' + title);
            } else {
                console.log('✗ URL no encontrada para: ' + title);
            }
        }
    });
});
</script>
</body>
</html>
