<?php
/**
 * Public-facing functionality for Sidrah Tours Enterprise.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Public shortcode and asset hooks. */
class STE_Public {

	/** Registers public hooks. */
	public function __construct() {
		add_shortcode( 'sidrah_tours', array( $this, 'render_tours_shortcode' ) );
		add_shortcode( 'sidrah_booking_form', array( $this, 'render_booking_form_shortcode' ) );
		add_shortcode( 'sidrah_customer_dashboard', array( $this, 'render_customer_dashboard_shortcode' ) );
		add_shortcode( 'sidrah_customer_login', array( $this, 'render_customer_login_shortcode' ) );
		add_shortcode( 'sidrah_document_upload', array( $this, 'render_document_upload_shortcode' ) );
	}

	/** Renders published tour packages. */
	public function render_tours_shortcode( $atts ) {
		$atts  = shortcode_atts( array( 'limit' => 6 ), $atts, 'sidrah_tours' );
		$query = new WP_Query( array( 'post_type' => 'ste_tour', 'post_status' => 'publish', 'posts_per_page' => absint( $atts['limit'] ) ) );
		ob_start();
		$this->render_notice_messages();
		if ( $query->have_posts() ) {
			echo '<div class="ste-tour-grid">';
			while ( $query->have_posts() ) {
				$query->the_post();
				$price = get_post_meta( get_the_ID(), '_ste_price', true );
				?>
				<article class="ste-tour-card">
					<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>" class="ste-tour-card__image"><?php the_post_thumbnail( 'medium_large' ); ?></a><?php endif; ?>
					<div class="ste-tour-card__body">
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<?php if ( $price ) : ?><p class="ste-tour-card__price">₹<?php echo esc_html( number_format_i18n( (float) $price ) ); ?></p><?php endif; ?>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<a class="ste-tour-card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View Package', 'sidrah-tours-enterprise' ); ?></a>
						<a class="ste-button" href="<?php echo esc_url( add_query_arg( 'package_id', get_the_ID(), get_permalink() ) ); ?>#sidrah-booking-form"><?php esc_html_e( 'Book with ₹5000 Deposit', 'sidrah-tours-enterprise' ); ?></a>
					</div>
				</article>
				<?php
			}
			echo '</div>';
		} else {
			echo '<p class="ste-tour-empty">' . esc_html__( 'No tour packages are available yet.', 'sidrah-tours-enterprise' ) . '</p>';
		}
		wp_reset_postdata();
		return ob_get_clean();
	}

	/** Renders a secure booking form. */
	public function render_booking_form_shortcode() {
		$selected_package = isset( $_GET['package_id'] ) ? absint( $_GET['package_id'] ) : 0;
		$packages         = get_posts( array( 'post_type' => 'ste_tour', 'post_status' => 'publish', 'numberposts' => 100 ) );
		ob_start();
		$this->render_notice_messages();
		?>
		<form id="sidrah-booking-form" class="ste-booking-form" method="post">
			<?php wp_nonce_field( 'ste_create_booking', 'ste_booking_nonce' ); ?>
			<h2><?php esc_html_e( 'Book Your Hajj or Umrah Package', 'sidrah-tours-enterprise' ); ?></h2>
			<label><?php esc_html_e( 'Package', 'sidrah-tours-enterprise' ); ?><select name="package_id" required><option value=""><?php esc_html_e( 'Select package', 'sidrah-tours-enterprise' ); ?></option><?php foreach ( $packages as $package ) : ?><option value="<?php echo esc_attr( $package->ID ); ?>" <?php selected( $selected_package, $package->ID ); ?>><?php echo esc_html( get_the_title( $package ) ); ?></option><?php endforeach; ?></select></label>
			<label><?php esc_html_e( 'Full Name', 'sidrah-tours-enterprise' ); ?><input name="customer_name" required value="<?php echo esc_attr( wp_get_current_user()->display_name ); ?>" /></label>
			<label><?php esc_html_e( 'Email', 'sidrah-tours-enterprise' ); ?><input type="email" name="customer_email" required value="<?php echo esc_attr( wp_get_current_user()->user_email ); ?>" /></label>
			<label><?php esc_html_e( 'WhatsApp Phone', 'sidrah-tours-enterprise' ); ?><input name="customer_phone" required /></label>
			<label><?php esc_html_e( 'Travellers', 'sidrah-tours-enterprise' ); ?><input type="number" min="1" name="travellers" value="1" required /></label>
			<p class="ste-deposit-note"><?php esc_html_e( 'A ₹5000 deposit is required to reserve your booking. Remaining balance can be paid in installments.', 'sidrah-tours-enterprise' ); ?></p>
			<button class="ste-button" type="submit"><?php esc_html_e( 'Create Booking', 'sidrah-tours-enterprise' ); ?></button>
		</form>
		<?php
		return ob_get_clean();
	}

	/** Renders customer dashboard with booking tracking. */
	public function render_customer_dashboard_shortcode() {
		if ( ! is_user_logged_in() ) {
			return $this->render_customer_login_shortcode();
		}
		$query = STE_Bookings::get_customer_bookings();
		ob_start();
		?>
		<div class="ste-customer-dashboard"><h2><?php esc_html_e( 'My Booking Dashboard', 'sidrah-tours-enterprise' ); ?></h2>
		<?php if ( $query->have_posts() ) : ?>
			<div class="ste-booking-list">
			<?php while ( $query->have_posts() ) : $query->the_post(); $booking_id = get_the_ID(); $payment_url = STE_Bookings::get_razorpay_payment_url( $booking_id ); ?>
				<div class="ste-booking-card"><h3><?php echo esc_html( get_the_title( (int) get_post_meta( $booking_id, '_ste_package_id', true ) ) ); ?></h3><p><?php esc_html_e( 'Status:', 'sidrah-tours-enterprise' ); ?> <strong><?php echo esc_html( get_post_meta( $booking_id, '_ste_booking_status', true ) ); ?></strong></p><p><?php esc_html_e( 'Paid:', 'sidrah-tours-enterprise' ); ?> ₹<?php echo esc_html( get_post_meta( $booking_id, '_ste_amount_paid', true ) ); ?> / ₹<?php echo esc_html( get_post_meta( $booking_id, '_ste_total_amount', true ) ); ?></p><?php if ( $payment_url ) : ?><button class="ste-button ste-razorpay-button" data-booking-id="<?php echo esc_attr( $booking_id ); ?>" type="button"><?php esc_html_e( 'Pay ₹5000 Deposit', 'sidrah-tours-enterprise' ); ?></button><?php endif; ?></div>
			<?php endwhile; ?>
			</div>
		<?php else : ?><p><?php esc_html_e( 'You do not have any bookings yet.', 'sidrah-tours-enterprise' ); ?></p><?php endif; wp_reset_postdata(); ?>
		<h3><?php esc_html_e( 'Documents', 'sidrah-tours-enterprise' ); ?></h3><?php echo $this->render_document_upload_shortcode(); $this->render_document_history(); ?></div>
		<?php
		return ob_get_clean();
	}

	/** Renders a secure customer document upload form. */
	public function render_document_upload_shortcode( $atts = array() ) {
		if ( ! is_user_logged_in() ) {
			return $this->render_customer_login_shortcode();
		}

		$atts       = shortcode_atts( array( 'booking_id' => 0 ), $atts, 'sidrah_document_upload' );
		$booking_id = absint( $atts['booking_id'] );

		ob_start();
		$this->render_notice_messages();
		include STE_PLUGIN_PATH . 'templates/public/document-upload.php';
		return ob_get_clean();
	}

	/** Renders uploaded document history for the current customer. */
	private function render_document_history() {
		$documents = STE_Documents::get_user_documents( get_current_user_id() );
		if ( empty( $documents ) ) {
			echo '<p>' . esc_html__( 'No documents uploaded yet.', 'sidrah-tours-enterprise' ) . '</p>';
			return;
		}

		echo '<div class="ste-document-list">';
		foreach ( $documents as $document ) {
			$url = $document->attachment_id ? wp_get_attachment_url( $document->attachment_id ) : '';
			echo '<div class="ste-document-card"><strong>' . esc_html( ucwords( str_replace( '_', ' ', $document->document_type ) ) ) . '</strong><span>' . esc_html( $document->status ) . '</span>';
			if ( $url ) {
				echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Download', 'sidrah-tours-enterprise' ) . '</a>';
			}
			echo '</div>';
		}
		echo '</div>';
	}

	/** Renders login form. */
	public function render_customer_login_shortcode() {
		if ( is_user_logged_in() ) {
			return '<p>' . esc_html__( 'You are already logged in.', 'sidrah-tours-enterprise' ) . '</p>';
		}
		return '<div class="ste-login-card"><h2>' . esc_html__( 'Customer Login', 'sidrah-tours-enterprise' ) . '</h2>' . wp_login_form( array( 'echo' => false ) ) . '</div>';
	}

	/** Renders booking notices from redirects. */
	private function render_notice_messages() {
		if ( isset( $_GET['ste_booking'] ) ) {
			echo '<p class="ste-success">' . esc_html__( 'Booking created successfully. Please check your dashboard for deposit and installment tracking.', 'sidrah-tours-enterprise' ) . '</p>';
		}
		if ( isset( $_GET['ste_document'] ) ) {
			echo '<p class="ste-success">' . esc_html__( 'Document uploaded successfully and is pending verification.', 'sidrah-tours-enterprise' ) . '</p>';
		}
		if ( isset( $_GET['ste_error'] ) ) {
			echo '<p class="ste-error">' . esc_html( sanitize_text_field( wp_unslash( $_GET['ste_error'] ) ) ) . '</p>';
		}
	}
}
