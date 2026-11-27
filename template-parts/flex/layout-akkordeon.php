<?php
/**
 * Accordion
 * Fields: items (repeater: title, body), first_open (bool)
 */
$items      = get_sub_field('items') ?: [];
$first_open = (bool) get_sub_field('first_open');

if ( empty( $items ) ) {
	return;
}

$acc_id = 'accordion-' . wp_unique_id();
?>
<div class="projecttheme-accordion accordion" id="<?php echo esc_attr( $acc_id ); ?>">
	<?php foreach ( $items as $index => $item ) :
		$heading_id  = $acc_id . '-heading-' . $index;
		$collapse_id = $acc_id . '-panel-' . $index;
		$is_open     = $first_open && $index === 0;
		$title       = $item['title'] ?? sprintf( __( 'Entry %d', 'projecttheme' ), $index + 1 );
		$body        = $item['body'] ?? '';
	?>
		<div class="projecttheme-accordion__item accordion-item<?php echo $is_open ? ' is-open' : ''; ?>">
			<h2 class="projecttheme-accordion__heading accordion-header" id="<?php echo esc_attr( $heading_id ); ?>">
				<button
					class="projecttheme-accordion__button accordion-button<?php echo $is_open ? '' : ' collapsed'; ?>"
					type="button"
					data-bs-toggle="collapse"
					data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>"
					aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
					aria-controls="<?php echo esc_attr( $collapse_id ); ?>"
				>
					<span class="projecttheme-accordion__title"><?php echo esc_html( $title ); ?></span>
					<span class="projecttheme-accordion__icon" aria-hidden="true"></span>
				</button>
			</h2>
			<div
				id="<?php echo esc_attr( $collapse_id ); ?>"
				class="projecttheme-accordion__collapse accordion-collapse collapse<?php echo $is_open ? ' show' : ''; ?>"
				aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"
				data-bs-parent="#<?php echo esc_attr( $acc_id ); ?>"
			>
				<div class="projecttheme-accordion__body accordion-body">
					<div class="rte"><?php echo wp_kses_post( $body ); ?></div>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>