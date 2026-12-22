<?php
/**
 * Template part: pembungkus kolom grid untuk kartu artikel.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="col-12 col-md-6 col-lg-4">
	<?php
	get_template_part(
		'template-parts/components/card-news',
		null,
		array(
			'variant'       => 'default',
			'heading_level' => 'h2',
		)
	);
	?>
</div>
