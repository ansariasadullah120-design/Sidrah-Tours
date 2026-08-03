<?php
/** Document upload template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<form class="ste-document-form" method="post" enctype="multipart/form-data">
	<?php wp_nonce_field( 'ste_upload_document', 'ste_document_nonce' ); ?>
	<input type="hidden" name="booking_id" value="<?php echo esc_attr( $booking_id ); ?>" />
	<label>
		<?php esc_html_e( 'Document Type', 'sidrah-tours-enterprise' ); ?>
		<select name="document_type" required>
			<?php foreach ( STE_Documents::TYPES as $type ) : ?>
				<option value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( ucwords( str_replace( '_', ' ', $type ) ) ); ?></option>
			<?php endforeach; ?>
		</select>
	</label>
	<label>
		<?php esc_html_e( 'Upload File', 'sidrah-tours-enterprise' ); ?>
		<input type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png" required />
	</label>
	<button class="ste-button" type="submit"><?php esc_html_e( 'Upload Document', 'sidrah-tours-enterprise' ); ?></button>
</form>
