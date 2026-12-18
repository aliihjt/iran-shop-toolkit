<?php
/**
 * Size charts: made once, linked to product categories, shown in a pop-up on the product page.
 *
 * @package IranShopToolkit
 */

defined( 'ABSPATH' ) || exit;

/**
 * A size chart is a private post: title, table rows (meta), notes (content) and categories (meta).
 */
class IST_Size_Guide {

	const POST_TYPE   = 'ist_size_chart';
	const META_ROWS   = '_ist_rows';
	const META_CATS   = '_ist_cats';
	const META_CHOICE = '_ist_size_chart';
	const NONCE       = 'ist_size_chart_nonce';

	/**
	 * Hooks everything.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_type' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'meta_boxes' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_chart' ) );
		add_action( 'save_post_product', array( __CLASS__, 'save_product_choice' ) );

		if ( IST_Settings::get( 'size_guide' ) ) {
			// Right above the size and color choices; works in classic and block themes.
			add_action( 'woocommerce_before_add_to_cart_form', array( __CLASS__, 'render_button' ) );
		}
	}

	/**
	 * Registers the chart type under the Products menu.
	 */
	public static function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array(
					'name'          => __( 'Size charts', 'iran-shop-toolkit' ),
					'singular_name' => __( 'Size chart', 'iran-shop-toolkit' ),
					'add_new'       => __( 'Add size chart', 'iran-shop-toolkit' ),
					'add_new_item'  => __( 'Add size chart', 'iran-shop-toolkit' ),
					'edit_item'     => __( 'Edit size chart', 'iran-shop-toolkit' ),
					'not_found'     => __( 'No size charts yet.', 'iran-shop-toolkit' ),
					'menu_name'     => __( 'Size charts', 'iran-shop-toolkit' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'edit.php?post_type=product',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'product',
				'map_meta_cap'    => true,
			)
		);
	}

	/**
	 * Adds the editing boxes.
	 */
	public static function meta_boxes() {
		add_meta_box( 'ist-rows', __( 'Size table', 'iran-shop-toolkit' ), array( __CLASS__, 'box_rows' ), self::POST_TYPE, 'normal', 'high' );
		add_meta_box( 'ist-cats', __( 'Show for these categories', 'iran-shop-toolkit' ), array( __CLASS__, 'box_cats' ), self::POST_TYPE, 'side' );
		add_meta_box( 'ist-product-chart', __( 'Size chart', 'iran-shop-toolkit' ), array( __CLASS__, 'box_product' ), 'product', 'side' );
	}

	/**
	 * The table box: one row per line, cells split with | or a comma.
	 *
	 * @param WP_Post $post Chart.
	 */
	public static function box_rows( $post ) {
		wp_nonce_field( 'ist_save_chart', self::NONCE );
		$rows = (string) get_post_meta( $post->ID, self::META_ROWS, true );
		if ( '' === $rows ) {
			$rows = __( "Size | Chest (cm) | Length (cm) | Sleeve (cm)\nM | 104 | 70 | 22\nL | 110 | 72 | 23\nXL | 116 | 74 | 24", 'iran-shop-toolkit' );
		}
		echo '<p>' . esc_html__( 'One row per line. Split the cells with | (the first row is the header). The text in the editor above appears under the table, for example how to measure.', 'iran-shop-toolkit' ) . '</p>';
		echo '<textarea name="ist_rows" class="large-text code" rows="10" style="direction:rtl">' . esc_textarea( $rows ) . '</textarea>';

		$table = self::table_html( $rows );
		if ( $table ) {
			echo '<p><strong>' . esc_html__( 'Preview', 'iran-shop-toolkit' ) . '</strong></p>' . $table; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in table_html().
		}
	}

	/**
	 * The categories box.
	 *
	 * @param WP_Post $post Chart.
	 */
	public static function box_cats( $post ) {
		$chosen = array_map( 'intval', (array) get_post_meta( $post->ID, self::META_CATS, true ) );
		$terms  = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);
		if ( is_wp_error( $terms ) || ! $terms ) {
			echo '<p>' . esc_html__( 'No product categories yet.', 'iran-shop-toolkit' ) . '</p>';
			return;
		}
		echo '<p class="description">' . esc_html__( 'Products in these categories, and in their sub-categories, show this chart.', 'iran-shop-toolkit' ) . '</p>';
		echo '<div style="max-height:260px;overflow:auto">';
		foreach ( $terms as $term ) {
			echo '<label style="display:block;margin:4px 0"><input type="checkbox" name="ist_cats[]" value="' . esc_attr( $term->term_id ) . '" ' . checked( in_array( (int) $term->term_id, $chosen, true ), true, false ) . '> ' . esc_html( $term->name ) . '</label>';
		}
		echo '</div>';
	}

	/**
	 * The box on the product screen: automatic, none, or one chart.
	 *
	 * @param WP_Post $post Product.
	 */
	public static function box_product( $post ) {
		wp_nonce_field( 'ist_save_product', self::NONCE );
		$choice = (string) get_post_meta( $post->ID, self::META_CHOICE, true );
		$charts = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		echo '<select name="ist_chart" style="width:100%">';
		echo '<option value="">' . esc_html__( 'Automatic (by category)', 'iran-shop-toolkit' ) . '</option>';
		echo '<option value="none" ' . selected( $choice, 'none', false ) . '>' . esc_html__( 'No size chart', 'iran-shop-toolkit' ) . '</option>';
		foreach ( $charts as $chart ) {
			echo '<option value="' . esc_attr( $chart->ID ) . '" ' . selected( $choice, (string) $chart->ID, false ) . '>' . esc_html( get_the_title( $chart ) ) . '</option>';
		}
		echo '</select>';
	}

	/**
	 * Saves a chart.
	 *
	 * @param int $post_id Chart ID.
	 */
	public static function save_chart( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ self::NONCE ] ) ), 'ist_save_chart' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$rows = isset( $_POST['ist_rows'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ist_rows'] ) ) : '';
		update_post_meta( $post_id, self::META_ROWS, $rows );

		$cats = isset( $_POST['ist_cats'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['ist_cats'] ) ) : array();
		update_post_meta( $post_id, self::META_CATS, array_values( array_filter( $cats ) ) );
	}

	/**
	 * Saves the chart choice of a product.
	 *
	 * @param int $post_id Product ID.
	 */
	public static function save_product_choice( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ self::NONCE ] ) ), 'ist_save_product' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$choice = isset( $_POST['ist_chart'] ) ? sanitize_key( wp_unslash( $_POST['ist_chart'] ) ) : '';
		if ( 'none' !== $choice && '' !== $choice ) {
			$choice = (string) absint( $choice );
		}
		if ( '' === $choice || '0' === $choice ) {
			delete_post_meta( $post_id, self::META_CHOICE );
		} else {
			update_post_meta( $post_id, self::META_CHOICE, $choice );
		}
	}

	/**
	 * Finds the chart for a product: its own choice first, then the closest category.
	 *
	 * @param int $product_id Product ID.
	 * @return WP_Post|null
	 */
	public static function chart_for( $product_id ) {
		$choice = (string) get_post_meta( $product_id, self::META_CHOICE, true );
		if ( 'none' === $choice ) {
			return null;
		}
		if ( '' !== $choice ) {
			$chart = get_post( (int) $choice );
			return ( $chart && self::POST_TYPE === $chart->post_type && 'publish' === $chart->post_status ) ? $chart : null;
		}

		$term_ids = wc_get_product_term_ids( $product_id, 'product_cat' );
		if ( ! $term_ids ) {
			return null;
		}

		$charts = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'menu_order date',
				'order'          => 'ASC',
			)
		);

		// Own categories win over parent categories.
		$levels = array( $term_ids );
		$parents = array();
		foreach ( $term_ids as $term_id ) {
			$parents = array_merge( $parents, get_ancestors( $term_id, 'product_cat', 'taxonomy' ) );
		}
		$levels[] = array_unique( $parents );

		foreach ( $levels as $ids ) {
			foreach ( $charts as $chart ) {
				$cats = array_map( 'intval', (array) get_post_meta( $chart->ID, self::META_CATS, true ) );
				if ( array_intersect( $cats, array_map( 'intval', $ids ) ) ) {
					return $chart;
				}
			}
		}
		return null;
	}

	/**
	 * Turns the rows text into an escaped HTML table.
	 *
	 * @param string $rows Rows text.
	 * @return string
	 */
	public static function table_html( $rows ) {
		$lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $rows ) ), 'strlen' );
		if ( ! $lines ) {
			return '';
		}
		$html  = '<div class="ist-table-wrap"><table class="ist-size-table">';
		$first = true;
		foreach ( $lines as $line ) {
			$sep   = false !== strpos( $line, '|' ) ? '|' : ( false !== strpos( $line, '،' ) ? '،' : ',' );
			$cells = array_map( 'trim', explode( $sep, $line ) );
			$tag   = $first ? 'th' : 'td';
			$html .= $first ? '<thead><tr>' : '<tr>';
			foreach ( $cells as $i => $cell ) {
				$cell_tag = ( ! $first && 0 === $i ) ? 'th scope="row"' : $tag;
				$html    .= '<' . $cell_tag . '>' . esc_html( IST_Persian::maybe_digits( $cell ) ) . '</' . ( ( ! $first && 0 === $i ) ? 'th' : $tag ) . '>';
			}
			$html .= $first ? '</tr></thead><tbody>' : '</tr>';
			$first = false;
		}
		$html .= '</tbody></table></div>';
		return $html;
	}

	/**
	 * Prints the button and its pop-up on the product page.
	 */
	public static function render_button() {
		global $product;
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		$chart = self::chart_for( $product->get_id() );
		if ( ! $chart ) {
			return;
		}
		$table = self::table_html( get_post_meta( $chart->ID, self::META_ROWS, true ) );
		if ( '' === $table ) {
			return;
		}
		IST_Order_Buttons::enqueue();
		$dialog_id = 'ist-size-guide-' . $product->get_id();
		?>
		<button type="button" class="ist-size-guide-button" data-ist-open="<?php echo esc_attr( $dialog_id ); ?>" aria-haspopup="dialog">
			<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.3 15.3a2.4 2.4 0 0 1 0 3.4l-2.6 2.6a2.4 2.4 0 0 1-3.4 0L2.7 8.7a2.41 2.41 0 0 1 0-3.4l2.6-2.6a2.41 2.41 0 0 1 3.4 0Z"/><path d="m14.5 12.5 2-2M11.5 9.5l2-2M8.5 6.5l2-2M17.5 15.5l2-2"/></svg>
			<?php esc_html_e( 'Size guide', 'iran-shop-toolkit' ); ?>
		</button>
		<dialog id="<?php echo esc_attr( $dialog_id ); ?>" class="ist-dialog" aria-labelledby="<?php echo esc_attr( $dialog_id ); ?>-title">
			<div class="ist-dialog-head">
				<h2 id="<?php echo esc_attr( $dialog_id ); ?>-title"><?php echo esc_html( get_the_title( $chart ) ); ?></h2>
				<button type="button" class="ist-dialog-close" data-ist-close aria-label="<?php esc_attr_e( 'Close', 'iran-shop-toolkit' ); ?>">&times;</button>
			</div>
			<?php
			echo $table; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in table_html().
			$notes = trim( (string) $chart->post_content );
			if ( '' !== $notes ) {
				echo '<div class="ist-size-notes">' . wp_kses_post( wpautop( $notes ) ) . '</div>';
			}
			?>
		</dialog>
		<?php
	}
}
