<?php
/**
 * Seed 5 demo blog posts (Persian).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JOKAR_BLOG_SEED_BATCH', 'v1-5' );

/**
 * Demo article definitions.
 *
 * @return array<int, array<string, mixed>>
 */
function jokar_get_blog_seed_catalog() {
	return array(
		array(
			'slug'     => 'import-truck-europe-guide',
			'title'    => 'راهنمای کامل واردات کشنده از اروپا',
			'category' => 'راهنمای واردات',
			'image'    => 4484078,
			'excerpt'  => 'از انتخاب مدل در مبدأ تا تحویل در ایران؛ مراحل، زمان‌بندی و نکات قراردادی که قبل از پرداخت باید بدانید.',
			'content'  => '<p>واردات مستقیم کشنده از اروپا برای بسیاری از رانندگان حرفه‌ای، راهی مطمئن برای دسترسی به ناوگان کم‌کارکرد و استاندارد Euro 6 است. در این راهنما، مسیر کلی از بازدید اولیه تا ترخیص در گمرک بازرگان را مرور می‌کنیم.</p><p>اولین قدم، تعیین دقیق نیاز عملیاتی است: خط بین‌المللی، نوع بار، و محدودیت‌های ثبت سفارش. سپس بازرسی فنی در محل فروشنده، بررسی سابقه سرویس و تطابق شماره شاسی با مدارک انجام می‌شود.</p><p>پس از عقد قرارداد خرید، حمل بین‌المللی با بیمه کامل و رهگیری مراحل آغاز می‌شود. در ایران، محاسبه عوارض، ارز و مدارک گمرکی باید پیش از ورود کالا آماده باشد تا از توقف‌های پرهزینه جلوگیری شود.</p>',
		),
		array(
			'slug'     => 'bazargan-customs-documents',
			'title'    => 'مدارک لازم برای ترخیص کشنده در گمرک بازرگان',
			'category' => 'گمرک و ترخیص',
			'image'    => 11087830,
			'excerpt'  => 'چک‌لیست مدارک هوشمند ناوگان، کارت بازرگانی، کوتا و نکاتی که کارگزاران گمرکی معمولاً در ابتدا می‌پرسند.',
			'content'  => '<p>ترخیص کشنده در مرز بازرگان بدون آماده‌سازی مدارک، می‌تواند هفته‌ها به تأخیر بیفتد. مهم‌ترین پرونده‌ها شامل اسناد مالکیت، فاکتور خرید معتبر، گواهی مبدأ و بیمه‌نامه حمل است.</p><p>در سمت ایران، کارت هوشمند ناوگان، مدارک هویتی و در برخی موارد کارت بازرگانی الزامی است. هماهنگی با کارگزار گمرک پیش از رسیدن کامیون به گیت، هزینه انبارداری را به حداقل می‌رساند.</p><p>پیشنهاد می‌شود نسخه PDF تمام مدارک را در یک پوشه واحد نگه دارید و قبل از ارسال، تاریخ‌ها و شماره شاسی را با خودرو تطبیق دهید.</p>',
		),
		array(
			'slug'     => 'volvo-fh-vs-scania-r',
			'title'    => 'مقایسه Volvo FH و Scania R برای خطوط بین‌المللی',
			'category' => 'اخبار ناوگان',
			'image'    => 2449444,
			'excerpt'  => 'مصرف سوخت، راحتی کابین، دسترسی قطعات و ارزش بازفروش؛ کدام پلتفرم برای کسب‌وکار شما منطقی‌تر است؟',
			'content'  => '<p>دو نام بزرگ در بازار کشنده اروپا، Volvo FH و Scania R هستند. هر دو برای مسافت‌های طولانی طراحی شده‌اند، اما تفاوت‌هایی در تجربه رانندگی و هزینه مالکیت دارند.</p><p>Volvo FH معمولاً در ایمنی فعال و راحتی کابین خواب‌دار امتیاز بالایی می‌گیرد. Scania R در پیکربندی‌های متنوع محور و گیربکس، انعطاف خوبی برای بارهای مختلف ارائه می‌دهد.</p><p>برای واردات، علاوه بر مشخصات فنی، باید به دسترسی خدمات پس از فروش و قیمت قطعات در ایران نیز توجه کرد.</p>',
		),
		array(
			'slug'     => 'euro-6-registration-rules',
			'title'    => 'استاندارد Euro 6 و تأثیر آن بر ثبت سفارش کشنده',
			'category' => 'قوانین و استانداردها',
			'image'    => 3802508,
			'excerpt'  => 'چرا برخی مدل‌ها راحت‌تر وارد می‌شوند و چه زمانی Euro 5 هنوز گزینه اقتصادی محسوب می‌شود.',
			'content'  => '<p>مقررات آلایندگی نقش مستقیمی در پذیرش واردات ناوگان سنگین دارد. کشنده‌های Euro 6 معمولاً با قوانین روز هم‌راستاتر هستند، اما قیمت خرید در اروپا بالاتر است.</p><p>برای برخی کاربردها، مدل‌های Euro 5 با کارکرد مشخص هنوز در بازار دوم ایران طرفدار دارند؛ مشروط بر تأیید مسیر ثبت سفارش و استان مقصد.</p><p>قبل از پرداخت بیعانه در اروپا، حتماً وضعیت استاندارد موتور و کد VIN را با مشاور حقوقی یا بازرگانی بررسی کنید.</p>',
		),
		array(
			'slug'     => 'pre-purchase-inspection-checklist',
			'title'    => 'چک‌لیست بازرسی فنی قبل از خرید کشنده در اروپا',
			'category' => 'راهنمای واردات',
			'image'    => 572897,
			'excerpt'  => 'موتور، گیربکس، شاسی، سیستم تعلیق و تست دیاگ؛ ۱۵ مورد که در گزارش بازرسی باید ببینید.',
			'content'  => '<p>خرید کشنده دست‌دوم در اروپا بدون بازرسی مستقل، ریسک بالایی دارد. حتی با سابقه سرویس منظم، تست عملی در جاده و دیاگ می‌تواند مشکلات پنهان را نشان دهد.</p><p>در بازدید حضوری، به صدای موتور در دور سرد و گرم، لکه روغن، بازی در یاتاقان‌ها و وضعیت تایرها توجه کنید. گزارش شاسی و زیربگ باید ضربه‌های شدید یا جوشکاری‌های مشکوک را مستند کند.</p><p>درخواست تست حداقل ۵۰ کیلومتر جاده‌ای و بررسی کد خطاها پیش از امضای نهایی قرارداد، استاندارد پیشنهادی جوکار تجارت است.</p>',
		),
	);
}

/**
 * Ensure category exists.
 *
 * @param string $name Category name.
 * @return int Term ID.
 */
function jokar_ensure_post_category( $name ) {
	$slug = sanitize_title( $name );
	$term = term_exists( $slug, 'category' );

	if ( $term ) {
		return (int) $term['term_id'];
	}

	$result = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
	if ( is_wp_error( $result ) ) {
		return 0;
	}

	return (int) $result['term_id'];
}

/**
 * Attach featured image from Pexels.
 *
 * @param int    $post_id Post ID.
 * @param int    $pexels_id Pexels photo ID.
 * @param string $title Alt text.
 */
function jokar_attach_blog_seed_image( $post_id, $pexels_id, $title ) {
	if ( ! function_exists( 'jokar_pexels_truck_image_url' ) || ! function_exists( 'jokar_import_truck_image_webp' ) ) {
		return;
	}

	$url    = jokar_pexels_truck_image_url( $pexels_id );
	$result = jokar_import_truck_image_webp( $post_id, $url, $title );

	if ( is_wp_error( $result ) || ! $result ) {
		return;
	}

	set_post_thumbnail( $post_id, (int) $result );
}

/**
 * Create or update one demo post.
 *
 * @param array<string, mixed> $row Article row.
 * @return int Post ID or 0.
 */
function jokar_create_blog_seed_post( $row ) {
	$existing = get_page_by_path( $row['slug'], OBJECT, 'post' );
	$post_id  = $existing instanceof WP_Post ? $existing->ID : 0;

	$post_data = array(
		'post_title'   => $row['title'],
		'post_name'    => $row['slug'],
		'post_content' => $row['content'],
		'post_excerpt' => $row['excerpt'],
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_author'  => 1,
	);

	if ( $post_id ) {
		$post_data['ID'] = $post_id;
		$post_id         = wp_update_post( $post_data, true );
	} else {
		$post_id = wp_insert_post( $post_data, true );
	}

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return 0;
	}

	$cat_id = jokar_ensure_post_category( $row['category'] );
	if ( $cat_id ) {
		wp_set_post_categories( $post_id, array( $cat_id ) );
	}

	update_post_meta( $post_id, '_jokar_demo_article', 'yes' );
	update_post_meta( $post_id, '_jokar_blog_seed_batch', JOKAR_BLOG_SEED_BATCH );

	jokar_attach_blog_seed_image( $post_id, (int) $row['image'], $row['title'] );

	return (int) $post_id;
}

/**
 * Trash default Hello World post if present.
 */
function jokar_trash_default_hello_post() {
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello instanceof WP_Post && 'trash' !== $hello->post_status ) {
		wp_trash_post( $hello->ID );
	}
}

/**
 * Seed all demo articles.
 *
 * @param bool $force Re-attach images even if posts exist.
 * @return array{created: int, ids: int[]}
 */
function jokar_seed_blog_posts( $force = false ) {
	@set_time_limit( 300 );

	$result = array(
		'created' => 0,
		'ids'     => array(),
	);

	jokar_trash_default_hello_post();

	foreach ( jokar_get_blog_seed_catalog() as $row ) {
		$post_id = jokar_create_blog_seed_post( $row );
		if ( $post_id ) {
			if ( $force ) {
				jokar_attach_blog_seed_image( $post_id, (int) $row['image'], $row['title'] );
			}
			$result['ids'][] = $post_id;
			++$result['created'];
		}
	}

	update_option( 'jokar_blog_seeded_batch', JOKAR_BLOG_SEED_BATCH, false );

	return $result;
}

/**
 * Admin tools page.
 */
function jokar_blog_seed_admin_menu() {
	add_management_page(
		__( '۵ مقاله تست', 'jokar-tejarat' ),
		__( '۵ مقاله تست', 'jokar-tejarat' ),
		'edit_posts',
		'jokar-seed-blog',
		'jokar_blog_seed_admin_page'
	);
}
add_action( 'admin_menu', 'jokar_blog_seed_admin_menu' );

/**
 * Admin page output.
 */
function jokar_blog_seed_admin_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'دسترسی مجاز نیست.', 'jokar-tejarat' ) );
	}

	$message = '';
	if ( isset( $_POST['jokar_seed_blog'] ) && check_admin_referer( 'jokar_seed_blog' ) ) {
		$force  = ! empty( $_POST['jokar_blog_force_images'] );
		$out    = jokar_seed_blog_posts( $force );
		$message = sprintf(
			/* translators: %d: count */
			esc_html__( '%d مقاله ساخته/به‌روز شد.', 'jokar-tejarat' ),
			(int) $out['created']
		);
	}

	$batch = get_option( 'jokar_blog_seeded_batch', '' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( '۵ مقاله تست وبلاگ', 'jokar-tejarat' ); ?></h1>
		<?php if ( $message ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>
		<p>
			<strong><?php esc_html_e( 'وضعیت:', 'jokar-tejarat' ); ?></strong>
			<?php echo $batch ? esc_html( $batch ) : esc_html__( 'هنوز اجرا نشده', 'jokar-tejarat' ); ?>
		</p>
		<form method="post">
			<?php wp_nonce_field( 'jokar_seed_blog' ); ?>
			<p>
				<label>
					<input type="checkbox" name="jokar_blog_force_images" value="1" />
					<?php esc_html_e( 'بارگذاری مجدد تصاویر WebP', 'jokar-tejarat' ); ?>
				</label>
			</p>
			<button type="submit" name="jokar_seed_blog" class="button button-primary">
				<?php esc_html_e( 'ساخت / به‌روزرسانی ۵ مقاله', 'jokar-tejarat' ); ?>
			</button>
		</form>
	</div>
	<?php
}
