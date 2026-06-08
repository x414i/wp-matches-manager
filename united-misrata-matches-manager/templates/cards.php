<?php
/**
 * Template: Cards View
 *
 * @package UMMM
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $query->have_posts() ) {
	echo '<div class="ummm-no-matches"><p>' . esc_html__( 'لا توجد مباريات لعرضها.', 'ummm' ) . '</p></div>';
	return;
}
?>
<div class="ummm-wrapper ummm-cards-view" dir="rtl">
	<div class="ummm-cards-grid">
		<?php
		while ( $query->have_posts() ) :
			$query->the_post();
			$data        = ummm_get_match_data( get_the_ID() );
			$status_cls  = esc_attr( ummm_status_class( $data['status'] ) );
			$status_lbl  = esc_html( ummm_status_label( $data['status'] ) );
			$is_live     = ( 'live' === $data['status'] );
			?>
			<article class="ummm-card <?php echo $status_cls; ?><?php echo $is_live ? ' ummm-card--live' : ''; ?>"
					data-match="<?php echo esc_attr( wp_json_encode( $data ) ); ?>"
					style="cursor: pointer;">

				<div class="ummm-card__header">
					<span class="ummm-badge <?php echo $status_cls; ?><?php echo $is_live ? ' ummm-badge--pulse' : ''; ?>">
						<?php if ( $is_live ) : ?>
							<span class="ummm-live-dot"></span>
						<?php endif; ?>
						<?php echo $status_lbl; ?>
					</span>
					<?php if ( $data['competition'] ) : ?>
						<span class="ummm-card__competition"><?php echo esc_html( $data['competition'] ); ?></span>
					<?php endif; ?>
				</div>

				<div class="ummm-card__matchup">

					<div class="ummm-card__team ummm-card__team--home">
						<div class="ummm-card__team-logo">
							<?php echo ummm_team_logo_html( $data['home_team_image'], $data['home_team'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<span class="ummm-card__team-name"><?php echo esc_html( $data['home_team'] ?: __( 'الفريق المستضيف', 'ummm' ) ); ?></span>
					</div>

					<div class="ummm-card__score-block">
						<?php if ( $data['score_ft'] ) : ?>
							<div class="ummm-card__score"><?php echo esc_html( $data['score_ft'] ); ?></div>
							<?php if ( $data['score_ht'] ) : ?>
								<div class="ummm-card__score-ht"><?php echo esc_html__( 'ش1: ', 'ummm' ); ?><?php echo esc_html( $data['score_ht'] ); ?></div>
							<?php endif; ?>
						<?php else : ?>
							<div class="ummm-card__score ummm-card__score--vs">VS</div>
						<?php endif; ?>
					</div>

					<div class="ummm-card__team ummm-card__team--away">
						<div class="ummm-card__team-logo">
							<?php echo ummm_team_logo_html( $data['away_team_image'], $data['away_team'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<span class="ummm-card__team-name"><?php echo esc_html( $data['away_team'] ?: __( 'الفريق الضيف', 'ummm' ) ); ?></span>
					</div>

				</div>

			</article>
		<?php endwhile; ?>
	</div>

	<?php if ( $query->max_num_pages > 1 ) : ?>
		<div class="ummm-pagination">
			<?php
			echo wp_kses_post( paginate_links( array(
				'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
				'format'    => '?paged=%#%',
				'current'   => max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) ),
				'total'     => $query->max_num_pages,
				'prev_text' => __( '&laquo; السابق', 'ummm' ),
				'next_text' => __( 'التالي &raquo;', 'ummm' ),
			) ) );
			?>
		</div>
	<?php endif; ?>

	<!-- Modal Structure -->
	<div id="ummm-match-modal" class="ummm-modal" aria-hidden="true">
		<div class="ummm-modal__overlay" tabindex="-1" data-micromodal-close>
			<div class="ummm-modal__container" role="dialog" aria-modal="true" aria-labelledby="ummm-modal-title">
				<header class="ummm-modal__header">
					<h2 class="ummm-modal__title" id="ummm-modal-title">
						<?php esc_html_e( 'تفاصيل المباراة', 'ummm' ); ?>
					</h2>
					<button class="ummm-modal__close" aria-label="Close modal" data-micromodal-close></button>
				</header>
				<main class="ummm-modal__content" id="ummm-modal-content">
					<!-- Match details dynamically inserted here by JS -->
				</main>
			</div>
		</div>
	</div>
</div>
