<?php
/**
 * The notice on the single product page.
 *
 * @package NPC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Frontend: builds the low-stock message.
 */
class NPC_LSN_Frontend {

	/**
	 * Whether a size of this product counts its own stock, by product id.
	 *
	 * @var array
	 */
	private $own_stock = array();

	/**
	 * Register hooks.
	 */
	public function hooks() {
		add_action( 'woocommerce_single_product_summary', array( $this, 'render' ), 25 );
		add_filter( 'woocommerce_available_variation', array( $this, 'variation' ), 10, 3 );
	}

	/**
	 * Echo the notice for the current product.
	 */
	public function render() {
		global $product;
		// One shared number would be wrong for a variation that counts its own stock: the notice then follows the choice.
		if ( $product instanceof WC_Product && ! $this->has_own_stock( $product ) ) {
			echo wp_kses_post( $this->html( $product ) );
		}
	}

	/**
	 * Add the notice to what WooCommerce shows once a variation is chosen.
	 *
	 * @param array                $data      The variation's data for the page.
	 * @param WC_Product           $product   The variable product.
	 * @param WC_Product_Variation $variation The variation.
	 * @return array
	 */
	public function variation( $data, $product, $variation ) {
		$html = '';
		if ( true === $variation->managing_stock() ) {
			$html = $this->html( $variation );
		} elseif ( $this->has_own_stock( $product ) && 'parent' === $variation->managing_stock() && $variation->is_in_stock() ) {
			$html = $this->html( $product );
		}
		if ( '' !== $html ) {
			$data['availability_html'] .= wp_kses_post( $html );
		}
		return $data;
	}

	/**
	 * Whether any variation on sale keeps a stock count of its own.
	 *
	 * @param WC_Product $product The product.
	 * @return bool
	 */
	private function has_own_stock( $product ) {
		if ( ! $product->is_type( 'variable' ) ) {
			return false;
		}
		$id = $product->get_id();
		if ( ! isset( $this->own_stock[ $id ] ) ) {
			$this->own_stock[ $id ] = false;
			foreach ( $product->get_visible_children() as $child_id ) {
				$child = wc_get_product( $child_id );
				if ( $child && true === $child->managing_stock() ) {
					$this->own_stock[ $id ] = true;
					break;
				}
			}
		}
		return $this->own_stock[ $id ];
	}

	/**
	 * The notice for a product, or an empty string.
	 *
	 * @param WC_Product $product The product.
	 * @return string
	 */
	public function html( $product ) {
		$s = NPC_LSN_Settings::get();
		if ( empty( $s['enabled'] ) || ! $product->managing_stock() || ! $product->is_in_stock() ) {
			return '';
		}
		$qty       = (int) $product->get_stock_quantity();
		$threshold = (int) $s['threshold'];
		/**
		 * Lets a site change the stock level at or below which the notice shows.
		 *
		 * @param int        $threshold The level.
		 * @param WC_Product $product   The product.
		 */
		$threshold = (int) apply_filters( 'npc_lsn_threshold', $threshold, $product );
		if ( $qty < 1 || $qty > $threshold ) {
			return '';
		}
		$color = sanitize_hex_color( $s['color'] );
		$color = $color ? $color : '#c62828';

		return sprintf(
			'<p class="npc-lsn" role="status" style="margin:0 0 1em;font-weight:600;color:%1$s"><span dir="auto">%2$s</span></p>',
			esc_attr( $color ),
			esc_html( str_replace( '{qty}', (string) $qty, $s['message'] ) )
		);
	}
}
