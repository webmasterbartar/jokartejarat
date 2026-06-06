<?php
/**
 * Jokar Tejarat theme.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JOKAR_TEJARAT_VERSION', '1.11.2' );
define( 'JOKAR_TEJARAT_DIR', get_template_directory() );
define( 'JOKAR_TEJARAT_URI', get_template_directory_uri() );

require_once JOKAR_TEJARAT_DIR . '/inc/urls.php';
require_once JOKAR_TEJARAT_DIR . '/inc/nav.php';
require_once JOKAR_TEJARAT_DIR . '/inc/site-contact.php';
require_once JOKAR_TEJARAT_DIR . '/inc/footer.php';
require_once JOKAR_TEJARAT_DIR . '/inc/hero.php';
require_once JOKAR_TEJARAT_DIR . '/inc/blog.php';
require_once JOKAR_TEJARAT_DIR . '/inc/home-blog.php';
require_once JOKAR_TEJARAT_DIR . '/inc/seed-blog-posts.php';
require_once JOKAR_TEJARAT_DIR . '/inc/customs-calculator.php';
require_once JOKAR_TEJARAT_DIR . '/inc/admin/calculator-settings.php';
require_once JOKAR_TEJARAT_DIR . '/inc/admin/home-documents.php';
require_once JOKAR_TEJARAT_DIR . '/inc/admin/menu.php';
require_once JOKAR_TEJARAT_DIR . '/inc/contact.php';
require_once JOKAR_TEJARAT_DIR . '/inc/about.php';
require_once JOKAR_TEJARAT_DIR . '/inc/services.php';
require_once JOKAR_TEJARAT_DIR . '/inc/pages.php';
require_once JOKAR_TEJARAT_DIR . '/inc/performance.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once JOKAR_TEJARAT_DIR . '/inc/woocommerce/attributes.php';
	require_once JOKAR_TEJARAT_DIR . '/inc/woocommerce/product-fields.php';
	require_once JOKAR_TEJARAT_DIR . '/inc/woocommerce/product-images.php';
	require_once JOKAR_TEJARAT_DIR . '/inc/woocommerce/single-product.php';
	require_once JOKAR_TEJARAT_DIR . '/inc/archive.php';
	require_once JOKAR_TEJARAT_DIR . '/inc/archive-ajax.php';
}

/**
 * Theme setup.
 */
function jokar_tejarat_setup() {
	load_theme_textdomain( 'jokar-tejarat', JOKAR_TEJARAT_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 350,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'jokar-tejarat' ),
			'footer'  => __( 'منوی فوتر', 'jokar-tejarat' ),
		)
	);
}
add_action( 'after_setup_theme', 'jokar_tejarat_setup' );

/**
 * Enqueue design stylesheet.
 */
function jokar_tejarat_enqueue_assets() {
	wp_enqueue_style(
		'jokar-tejarat-abzar',
		JOKAR_TEJARAT_URI . '/assets/css/abzar.css',
		array(),
		JOKAR_TEJARAT_VERSION
	);

	wp_enqueue_style(
		'jokar-tejarat-header',
		JOKAR_TEJARAT_URI . '/assets/css/site-header.css',
		array( 'jokar-tejarat-abzar' ),
		JOKAR_TEJARAT_VERSION
	);

	wp_enqueue_script(
		'jokar-tejarat-header',
		JOKAR_TEJARAT_URI . '/assets/js/site-header.js',
		array(),
		JOKAR_TEJARAT_VERSION,
		true
	);

	wp_enqueue_style(
		'jokar-tejarat-footer',
		JOKAR_TEJARAT_URI . '/assets/css/site-footer.css',
		array( 'jokar-tejarat-abzar' ),
		JOKAR_TEJARAT_VERSION
	);

	if ( is_front_page() ) {
		wp_enqueue_style(
			'jokar-tejarat-hero',
			JOKAR_TEJARAT_URI . '/assets/css/site-hero.css',
			array( 'jokar-tejarat-abzar' ),
			JOKAR_TEJARAT_VERSION
		);
	}

	if ( is_front_page() || is_page( 'abzar' ) ) {
		wp_enqueue_script(
			'jokar-tejarat-calculator',
			JOKAR_TEJARAT_URI . '/assets/js/site-calculator.js',
			array(),
			JOKAR_TEJARAT_VERSION,
			true
		);
	}

	if ( is_front_page() || is_page( 'abzar' ) ) {
		$duty = function_exists( 'jokar_calc_get_duty_map' )
			? jokar_calc_get_duty_map()
			: array();

		if ( empty( $duty ) ) {
			foreach ( jokar_calc_get_years() as $year ) {
				$duty[ (string) $year ] = jokar_calc_duty_rate_for_year( (int) $year );
			}
		}

		wp_localize_script(
			'jokar-tejarat-calculator',
			'jokarCalc',
			array(
				'rates'      => jokar_calc_get_rates(),
				'dutyByYear' => $duty,
				'disclaimer' => jokar_calc_get_disclaimer(),
				'i18n'       => array(
					'enterPrice'      => __( 'قیمت خرید را وارد کنید.', 'jokar-tejarat' ),
					'modelYearPrefix' => __( 'مدل', 'jokar-tejarat' ),
					'irrSuffix'       => __( 'تومان', 'jokar-tejarat' ),
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'jokar_tejarat_enqueue_assets' );

/**
 * Single product gallery script.
 */
function jokar_tejarat_enqueue_single_product_assets() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	wp_enqueue_script(
		'jokar-tejarat-product-single',
		JOKAR_TEJARAT_URI . '/assets/js/product-single.js',
		array(),
		JOKAR_TEJARAT_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'jokar_tejarat_enqueue_single_product_assets', 20 );

/**
 * Live AJAX filtering on inventory archive.
 */
function jokar_tejarat_enqueue_archive_filters() {
	if ( ! function_exists( 'jokar_is_inventory_page' ) || ! jokar_is_inventory_page() ) {
		return;
	}

	wp_enqueue_script(
		'jokar-tejarat-archive-filters',
		JOKAR_TEJARAT_URI . '/assets/js/archive-filters.js',
		array(),
		JOKAR_TEJARAT_VERSION,
		true
	);

	wp_localize_script(
		'jokar-tejarat-archive-filters',
		'jokarArchive',
		array(
			'restUrl' => rest_url( 'jokar/v1/inventory' ),
			'baseUrl' => jokar_inventory_url(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'jokar_tejarat_enqueue_archive_filters', 20 );

/**
 * Body classes for design pages.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function jokar_tejarat_body_class( $classes ) {
	$classes[] = 'page';

	if ( is_front_page() ) {
		$classes[] = 'jokar-front-page';
	}

	if ( function_exists( 'jokar_is_inventory_page' ) && jokar_is_inventory_page() ) {
		$classes[] = 'jokar-inventory-page';
	}

	if ( is_singular( 'post' ) ) {
		$classes[] = 'jokar-blog-single-page';
	}

	if ( is_category() || is_tag() ) {
		$classes[] = 'jokar-blog-tax-archive';
	}

	if ( function_exists( 'jokar_is_services_page' ) && jokar_is_services_page() ) {
		$classes[] = 'jokar-services-page';
	}

	return $classes;
}
add_filter( 'body_class', 'jokar_tejarat_body_class' );

/**
 * HTML language attributes — RTL for public site.
 *
 * @param string $output Language attributes.
 * @return string
 */
function jokar_tejarat_language_attributes( $output ) {
	if ( is_admin() ) {
		return $output;
	}

	return 'dir="rtl" lang="fa-IR"';
}
add_filter( 'language_attributes', 'jokar_tejarat_language_attributes' );

/**
 * Front page document title.
 *
 * @param string $title Document title.
 * @return string
 */
function jokar_tejarat_document_title( $title ) {
	if ( is_front_page() ) {
		return 'جوکار تجارت — واردات مستقیم کشنده اروپایی';
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'jokar_tejarat_document_title' );

/**
 * Render front page hero section.
 *
 * @return string
 */
function jokar_tejarat_get_home_hero_html() {
	ob_start();
	get_template_part( 'template-parts/home/hero' );
	$html = ob_get_clean();

	return is_string( $html ) ? $html : '';
}

/**
 * Render WooCommerce home inventory section.
 *
 * @return string
 */
function jokar_tejarat_get_home_inventory_html() {
	if ( ! function_exists( 'jokar_get_home_inventory_products' ) ) {
		return '';
	}

	ob_start();
	get_template_part( 'template-parts/home/inventory' );
	$html = ob_get_clean();

	return is_string( $html ) ? $html : '';
}

/**
 * Replace static inventory HTML with dynamic WooCommerce cards.
 *
 * @param string $html Page HTML.
 * @return string
 */
function jokar_tejarat_inject_home_inventory( $html ) {
	$html = preg_replace( '/<section class="home-inv"[\s\S]*?<\/section>\s*/', '', $html, 1 );

	$inventory = jokar_tejarat_get_home_inventory_html();
	if ( '' === $inventory ) {
		return $html;
	}

	$marker = 'class="home-services"';
	$start  = strpos( $html, $marker );
	if ( false === $start ) {
		return $html . $inventory;
	}

	$close = strpos( $html, '</section>', $start );
	if ( false === $close ) {
		return $html . $inventory;
	}

	$close += strlen( '</section>' );

	return substr( $html, 0, $close ) . $inventory . substr( $html, $close );
}

/**
 * Render home blog carousel section.
 *
 * @return string
 */
function jokar_tejarat_get_home_blog_html() {
	ob_start();
	get_template_part( 'template-parts/home/blog-posts' );
	$html = ob_get_clean();

	return is_string( $html ) ? $html : '';
}

/**
 * Inject blog carousel after FAQ section.
 *
 * @param string $html Page HTML.
 * @return string
 */
function jokar_tejarat_inject_home_blog( $html ) {
	$blog = jokar_tejarat_get_home_blog_html();
	if ( '' === $blog ) {
		return $html;
	}

	$start = strpos( $html, '<section class="home-faq"' );
	if ( false === $start ) {
		return $html . $blog;
	}

	$close = strpos( $html, '</section>', $start );
	if ( false === $close ) {
		return $html . $blog;
	}

	$close += strlen( '</section>' );

	return substr( $html, 0, $close ) . $blog . substr( $html, $close );
}

/**
 * Render home document download block.
 *
 * @return string
 */
function jokar_tejarat_get_home_document_html() {
	if ( ! function_exists( 'jokar_get_home_featured_document' ) ) {
		return '';
	}

	ob_start();
	get_template_part( 'template-parts/home/document', 'download' );
	$html = ob_get_clean();

	return is_string( $html ) ? $html : '';
}

/**
 * Replace static document section with admin-managed block.
 *
 * @param string $html Page HTML.
 * @return string
 */
function jokar_tejarat_inject_home_document( $html ) {
	$html = preg_replace( '/<section class="home-doc"[\s\S]*?<\/section>\s*/', '', $html, 1 );

	$doc_html = jokar_tejarat_get_home_document_html();
	if ( '' === $doc_html ) {
		return $html;
	}

	$marker = '<section class="home-faq"';
	$start  = strpos( $html, $marker );
	if ( false === $start ) {
		return $html . $doc_html;
	}

	return substr( $html, 0, $start ) . $doc_html . substr( $html, $start );
}

/**
 * Load home page markup export.
 */
function jokar_tejarat_get_home_content_html() {
	$html = function_exists( 'jokar_tejarat_get_home_static_html' )
		? jokar_tejarat_get_home_static_html()
		: '';

	if ( '' === $html ) {
		return jokar_tejarat_get_home_hero_html();
	}

	$html = jokar_tejarat_inject_home_inventory( $html );
	$html = jokar_tejarat_inject_home_blog( $html );
	$html = jokar_tejarat_inject_home_document( $html );

	return jokar_tejarat_get_home_hero_html() . $html;
}

/**
 * On theme activation.
 */
function jokar_tejarat_activate() {
	if ( function_exists( 'jokar_install_product_attributes' ) ) {
		jokar_install_product_attributes();
	}

	if ( function_exists( 'jokar_ensure_core_pages' ) ) {
		jokar_ensure_core_pages();
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'jokar_tejarat_activate' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

/**
 * Add Floating Call Button
 */
function add_floating_call_button() {
    ?>
    <style>
    .floating-call-button {
        position: fixed;
        left: 0;
        top: 40%;
        transform: translateY(-50%);
        background-color: var(--color-accent-gold, #e09f3e);
        color: var(--color-navy-deep, #1b263b);
        border-top-right-radius: 50px;
        border-bottom-right-radius: 50px;
        padding: 15px;
        font-size: 15px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 12px rgba(27, 38, 59, 0.22);
        cursor: pointer;
        z-index: 9999;
        width: 60px;
        text-decoration: none;
        transition: opacity 0.2s ease, box-shadow 0.2s ease;
    }

    .floating-call-button:hover {
        opacity: 0.92;
        box-shadow: 0 6px 16px rgba(27, 38, 59, 0.28);
    }

    .floating-call-button svg {
        width: 20px;
        height: 20px;
        fill: var(--color-navy-deep, #1b263b);
        flex-shrink: 0;
        transform: scaleX(-1); /* جهت معکوس */
    }

    .floating-call-button .call-text {
        font-size: 15px;
        white-space: nowrap;
    }

    /* Modal Styles */
    .phone-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 99999;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .phone-modal {
        position: fixed;
        bottom: -100%;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        max-width: 500px;
        background: white;
        border-radius: 20px 20px 0 0;
        padding: 25px;
        z-index: 100000;
        transition: bottom 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
    }

    .phone-modal.active {
        bottom: 0;
    }

    .phone-modal-overlay.active {
        display: block;
        opacity: 1;
    }

    .phone-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .phone-modal-title {
        font-size: 20px;
        font-weight: 600;
        color: #333;
    }

    .phone-modal-close {
        cursor: pointer;
        padding: 5px;
    }

    .phone-modal-close svg {
        width: 24px;
        height: 24px;
        fill: #666;
        transition: fill 0.3s ease;
    }

    .phone-modal-close:hover svg {
        fill: #333;
    }

    .phone-numbers-list {
        display: grid;
        gap: 15px;
    }

    .phone-number-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
    }

    .phone-number-item:hover {
        background: #edf2f7;
        transform: translateY(-2px);
    }

    .phone-number-icon {
        margin-right: 15px;
    }

    .phone-number-icon svg {
        width: 24px;
        height: 24px;
        fill: var(--color-accent-gold, #e09f3e);
    }

    .phone-number-details {
        flex: 1;
    }

    .phone-number {
		padding-right:12px;
        font-size: 17px;
        font-weight: 600;
        color: #2d3748;
        direction: ltr;
        display: inline-block;
    }

    .phone-label {
        font-size: 14px;
        color: #718096;
        margin-top: 2px;
    }

    .phone-modal-title{
        font-weight: 900 !important; 
    }
    .phone-number-details{
        display: flex;
        justify-content: space-between;
    }
    .phone-number{
        align-items: center !important;
    }
    .phone-label{
        font-weight: 700 !important; 
    }
    </style>

    <a href="#" id="floatingCallButton" class="floating-call-button">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.54.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.25a1 1 0 011 1 11.36 11.36 0 00.57 3.54 1 1 0 01-.21 1.11l-2.2 2.2z"/>
        </svg>
    </a>

    <!-- Modal Structure -->
    <div class="phone-modal-overlay">
        <div class="phone-modal">
            <div class="phone-modal-header">
                <div class="phone-modal-title">شماره‌های تماس</div>
                <div class="phone-modal-close">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </div>
            </div>
            <div class="phone-numbers-list">
				<?php foreach ( jokar_get_site_quick_contacts() as $item ) : ?>
                <a
					href="<?php echo esc_url( $item['href'] ); ?>"
					class="phone-number-item"
					<?php echo ! empty( $item['external'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
                    <div class="phone-number-icon">
                        <span class="material-symbols-outlined" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
                    </div>
                    <div class="phone-number-details">
                        <div class="phone-number" dir="ltr"><?php echo esc_html( $item['value'] ); ?></div>
                        <div class="phone-label"><?php echo esc_html( $item['label'] ); ?></div>
                    </div>
                </a>
				<?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('floatingCallButton');
        const modal = document.querySelector('.phone-modal');
        const overlay = document.querySelector('.phone-modal-overlay');
        const closeBtn = document.querySelector('.phone-modal-close');
        const tamasElements = document.querySelectorAll('.tamas');

        // Function to open modal
        function openModal(e) {
            e.preventDefault();
            overlay.classList.add('active');
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }

        // Modal functionality
        btn.addEventListener('click', openModal);
        
        // Add click event to all elements with 'tamas' class
        tamasElements.forEach(element => {
            element.addEventListener('click', openModal);
        });

        function closeModal() {
            modal.classList.remove('active');
            setTimeout(() => {
                overlay.classList.remove('active');
            }, 300);
        }

        closeBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeModal();
            }
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'add_floating_call_button');

