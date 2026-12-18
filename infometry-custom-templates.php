<?php
/**
 * Plugin Name: Infometry Custom Templates
 * Description: Provides isolated Infometry product and landing page templates.
 * Version: 2.10.0
 * Author: Infometry
 * Text Domain: infometry-custom-templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INFOMETRY_CT_VERSION', '2.10.0' );
define( 'INFOMETRY_CT_PATH', plugin_dir_path( __FILE__ ) );
define( 'INFOMETRY_CT_URL', plugin_dir_url( __FILE__ ) );
define( 'INFOMETRY_CT_HOME_TEMPLATE', 'templates/page-home-design-test.php' );
define( 'INFOMETRY_CT_CONVERSA_TEMPLATE', 'templates/page-infofiscus-conversa.php' );
define( 'INFOMETRY_CT_INFORMATICA_TEMPLATE', 'templates/page-informatica-connectors.php' );
define( 'INFOMETRY_CT_GOOGLE_CONNECTORS_TEMPLATE', 'templates/page-google-cloud-connectors.php' );
define( 'INFOMETRY_CT_GOOGLE_DRIVE_TEMPLATE', 'templates/page-google-drive-connector.php' );
define( 'INFOMETRY_CT_GOOGLE_SHEETS_TEMPLATE', 'templates/page-google-sheets-connector.php' );
define( 'INFOMETRY_CT_GOOGLE_ADS_TEMPLATE', 'templates/page-google-ads-connector.php' );

/**
 * Redesigned connector and native-app product pages. Each page has its own template and its own
 * stylesheet (assets/css/<css>.css); they share only the existing connector base (Sheets/Drive CSS + JS).
 * Key = the page slug, served automatically on the Cloudways staging host.
 */
function infometry_ct_product_pages() {
	return array(
		'google-bigtable-connector'       => array( 'template' => 'templates/page-google-bigtable-connector.php', 'css' => 'google-bigtable-connector', 'body' => 'infometry-google-bigtable-page', 'label' => 'Google BigTable Connector Product' ),
		'google-pub-sub'                  => array( 'template' => 'templates/page-google-pubsub-connector.php', 'css' => 'google-pubsub-connector', 'body' => 'infometry-google-pubsub-page', 'label' => 'Google Pub/Sub Connector Product' ),
		'netsuite-to-snowflake-connector' => array( 'template' => 'templates/page-netsuite-snowflake-connector.php', 'css' => 'netsuite-snowflake-connector', 'body' => 'infometry-netsuite-snowflake-page', 'label' => 'NetSuite to Snowflake Connector Product' ),
		'marketo-to-snowflake-connector'  => array( 'template' => 'templates/page-marketo-snowflake-connector.php', 'css' => 'marketo-snowflake-connector', 'body' => 'infometry-marketo-snowflake-page', 'label' => 'Marketo to Snowflake Connector Product' ),
		'sales-analytics-native-app'      => array( 'template' => 'templates/page-sales-analytics-native-app.php', 'css' => 'sales-analytics-native-app', 'body' => 'infometry-sales-analytics-page', 'label' => 'Sales Analytics Native App Product' ),
		'finance-analytics-native-app'    => array( 'template' => 'templates/page-finance-analytics-native-app.php', 'css' => 'finance-analytics-native-app', 'body' => 'infometry-finance-analytics-page', 'label' => 'Finance Analytics Native App Product' ),
		'hubspot-connector'               => array( 'template' => 'templates/page-hubspot-connector.php', 'css' => 'global-connectors', 'body' => 'infometry-hubspot-page', 'label' => 'HubSpot Connector Product' ),
		'adaptive-insight-connector'      => array( 'template' => 'templates/page-adaptive-insight-connector.php', 'css' => 'global-connectors', 'body' => 'infometry-adaptive-insights-page', 'label' => 'Adaptive Insights Connector Product' ),
	);
}
define( 'INFOMETRY_CT_SNOWFLAKE_NATIVE_APPS_TEMPLATE', 'templates/page-snowflake-native-apps.php' );
define( 'INFOMETRY_CT_ASANA_FDP_TEMPLATE', 'templates/page-asana-fdp-case-study.php' );
define( 'INFOMETRY_CT_ASANA_FDP_ASSET_VERSION', '2.15.11' );
define( 'INFOMETRY_CT_INSURANCE_SNOWFLAKE_TEMPLATE', 'templates/page-insurance-snowflake-case-study.php' );
define( 'INFOMETRY_CT_SUNRISE_CASE_STUDY_TEMPLATE', 'templates/page-sunrise-case-study.php' );
define( 'INFOMETRY_CT_DEMATIC_CASE_STUDY_TEMPLATE', 'templates/page-dematic-case-study.php' );
define( 'INFOMETRY_CT_CONNS_TEMPLATE', 'templates/page-conns-case-study.php' );
define( 'INFOMETRY_CT_EXPEDIA_TEMPLATE', 'templates/page-expedia-case-study.php' );
define( 'INFOMETRY_CT_BELK_TEMPLATE', 'templates/page-belk-case-study.php' );
define( 'INFOMETRY_CT_TELLUS_TEMPLATE', 'templates/page-tellus-case-study.php' );
define( 'INFOMETRY_CT_CODEXIS_TEMPLATE', 'templates/page-codexis-case-study.php' );
define( 'INFOMETRY_CT_NAVIS_TEMPLATE', 'templates/page-navis-case-study.php' );
define( 'INFOMETRY_CT_DEMATIC_PM_TEMPLATE', 'templates/page-dematic-pm-case-study.php' );
define( 'INFOMETRY_CT_CONVERSA_SLACK_PR_TEMPLATE', 'templates/page-conversa-slack-press-release.php' );
define( 'INFOMETRY_CT_DEMATIC_FINANCE_TEMPLATE', 'templates/page-dematic-global-finance-case-study.php' );
define( 'INFOMETRY_CT_CONVERSA_LANDING_TEMPLATE', 'templates/page-conversa-landing.php' );
define( 'INFOMETRY_CT_CONVERSA_FORM_ID', 379751 );
define( 'INFOMETRY_CT_GOOGLE_FORM_ID', 351429 );

/** Centralized premium template for standard blog posts. */
require_once INFOMETRY_CT_PATH . 'includes/premium-blog.php';

/** Lean output (no hidden theme slider/footer, no unused builder assets) on custom-design pages. */
require_once INFOMETRY_CT_PATH . 'includes/lean-pages.php';

/** Standalone lead form for the Conversa ads landing page (does not use WPForms). */
require_once INFOMETRY_CT_PATH . 'includes/conversa-landing-form.php';

/** Small SEO fixes with no visible effect (home schema, retired duplicate URLs). */
require_once INFOMETRY_CT_PATH . 'includes/seo-fixes.php';

// Modern mega-menu design for the theme's main menu (content still comes from Appearance → Menus).
require_once INFOMETRY_CT_PATH . 'includes/mega-menu.php';
define( 'INFOMETRY_CT_HOME_META_TITLE', 'Enterprise Data Analytics & AI Solutions | Infometry' );
define( 'INFOMETRY_CT_HOME_META_DESCRIPTION', 'Explore Infometry’s data analytics, AI, cloud data, integration, Snowflake, Databricks, and pre-built solutions designed to accelerate enterprise transformation.' );

/** Keep homepage SEO metadata aligned across WordPress and common SEO plugins. */
function infometry_ct_home_meta_title( $title ) {
	return infometry_ct_should_use_home_template() ? INFOMETRY_CT_HOME_META_TITLE : $title;
}
add_filter( 'pre_get_document_title', 'infometry_ct_home_meta_title', 99 );
add_filter( 'wpseo_title', 'infometry_ct_home_meta_title', 99 );
add_filter( 'wpseo_opengraph_title', 'infometry_ct_home_meta_title', 99 );
add_filter( 'wpseo_twitter_title', 'infometry_ct_home_meta_title', 99 );
add_filter( 'rank_math/frontend/title', 'infometry_ct_home_meta_title', 99 );
add_filter( 'aioseo_title', 'infometry_ct_home_meta_title', 99 );

function infometry_ct_home_meta_description( $description ) {
	return infometry_ct_should_use_home_template() ? INFOMETRY_CT_HOME_META_DESCRIPTION : $description;
}
add_filter( 'wpseo_metadesc', 'infometry_ct_home_meta_description', 99 );
add_filter( 'wpseo_opengraph_desc', 'infometry_ct_home_meta_description', 99 );
add_filter( 'wpseo_twitter_description', 'infometry_ct_home_meta_description', 99 );
add_filter( 'rank_math/frontend/description', 'infometry_ct_home_meta_description', 99 );
add_filter( 'aioseo_description', 'infometry_ct_home_meta_description', 99 );

/** Emit a core meta description only when no supported SEO plugin owns it. */
function infometry_ct_home_meta_description_fallback() {
	if ( ! infometry_ct_should_use_home_template() ) {
		return;
	}

	$seo_plugin_active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'SEOPress\Core\Hooks' );
	if ( $seo_plugin_active ) {
		return;
	}

	printf( '<meta name="description" content="%s" />\n', esc_attr( INFOMETRY_CT_HOME_META_DESCRIPTION ) );
}
add_action( 'wp_head', 'infometry_ct_home_meta_description_fallback', 1 );

/** Return the exact FAQ copy rendered on the Conversa page. */
function infometry_ct_get_conversa_faqs() {
	return array(
		array( 'question' => 'What is INFOFISCUS Conversa?', 'answer' => 'INFOFISCUS Conversa is an Enterprise Decision Intelligence platform that helps business teams ask complex questions, investigate what changed and why, identify key drivers, and turn governed enterprise data into trusted, decision-ready insights.' ),
		array( 'question' => 'Can Conversa investigate complex business questions?', 'answer' => 'Yes. Conversa is designed for multi-step investigation, including comparisons, driver analysis, root-cause investigation, follow-up questions, risks, opportunities, and management-level synthesis.' ),
		array( 'question' => 'Can Conversa work across multiple enterprise data platforms?', 'answer' => 'Yes. Conversa is designed for heterogeneous enterprise data environments and supports cross-platform business questions rather than requiring organizations to standardize on a single data platform.' ),
		array( 'question' => 'Does Conversa use business context and semantic intelligence?', 'answer' => 'Yes. Conversa uses governed business semantics to understand metrics, terminology, relationships, and business logic so that answers remain aligned with enterprise definitions.' ),
		array( 'question' => 'Is Conversa secure?', 'answer' => 'Conversa is designed for enterprise security and governance, including role-based access, single sign-on, encryption, audit trails, and governed access to enterprise data.' ),
		array( 'question' => 'Can Conversa work with enterprise documents?', 'answer' => 'Yes. Conversa can help users search and investigate information across enterprise documents such as PDFs, contracts, manuals, SOPs, and reports alongside structured enterprise information.' ),
		array( 'question' => 'Does Conversa replace dashboards?', 'answer' => 'No. Dashboards remain valuable for recurring monitoring and standardized reporting. Conversa complements them by helping teams investigate new questions, understand changes, and explore business issues that predefined reports may not cover.' ),
		array( 'question' => 'Who can use Conversa?', 'answer' => 'Conversa is designed for executives, finance and FP&A teams, business leaders, data and analytics teams, sales and operations teams, and other functions that need faster access to governed enterprise intelligence.' ),
		array( 'question' => 'How can we evaluate Conversa?', 'answer' => 'Organizations can start with a 4–6 week Conversa Value Sprint focused on one business domain and 10–20 high-value questions, with predefined success metrics and an executive readout.' ),
	);
}

/**
 * Expose both plugin templates in the WordPress page-template selector.
 *
 * @param array $templates Available page templates.
 * @return array
 */
function infometry_ct_register_page_template( $templates ) {
	$templates[ INFOMETRY_CT_HOME_TEMPLATE ]     = __( 'Home Design Test', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_CONVERSA_TEMPLATE ] = __( 'INFOFISCUS Conversa Product', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_INFORMATICA_TEMPLATE ] = __( 'Informatica Connectors Product', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_GOOGLE_CONNECTORS_TEMPLATE ] = __( 'Google Cloud Connectors Product', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_GOOGLE_DRIVE_TEMPLATE ] = __( 'Google Drive Connector Product', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_GOOGLE_SHEETS_TEMPLATE ] = __( 'Google Sheets Connector Product', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_GOOGLE_ADS_TEMPLATE ] = __( 'Google Ads Connector Product', 'infometry-custom-templates' );
	foreach ( infometry_ct_product_pages() as $product_page ) {
		$templates[ $product_page['template'] ] = $product_page['label'];
	}
	$templates[ INFOMETRY_CT_SNOWFLAKE_NATIVE_APPS_TEMPLATE ] = __( 'Snowflake Native Apps Product', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_ASANA_FDP_TEMPLATE ] = __( 'Asana FDP Snowflake Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_INSURANCE_SNOWFLAKE_TEMPLATE ] = __( 'Insurance Snowflake Modernization Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_SUNRISE_CASE_STUDY_TEMPLATE ] = __( 'Sunrise Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_DEMATIC_CASE_STUDY_TEMPLATE ] = __( 'Dematic Supply Chain Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_CONNS_TEMPLATE ] = __( 'Conn&#8217;s HomePlus Snowflake Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_EXPEDIA_TEMPLATE ] = __( 'Expedia Hadoop Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_BELK_TEMPLATE ] = __( 'Belk MuleSoft Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_TELLUS_TEMPLATE ] = __( 'Tellus Mobile Analytics Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_CODEXIS_TEMPLATE ] = __( 'Codexis Enterprise Data Warehouse Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_NAVIS_TEMPLATE ] = __( 'Navis Post-Contract Project Delivery Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_DEMATIC_PM_TEMPLATE ] = __( 'Dematic Project Schedule Milestone Reporting Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_CONVERSA_SLACK_PR_TEMPLATE ] = __( 'Conversa Slack Integration Press Release', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_DEMATIC_FINANCE_TEMPLATE ] = __( 'Dematic Global Finance Case Study', 'infometry-custom-templates' );
	$templates[ INFOMETRY_CT_CONVERSA_LANDING_TEMPLATE ] = __( 'INFOFISCUS Conversa Ads Landing Page', 'infometry-custom-templates' );

	return $templates;
}
add_filter( 'theme_page_templates', 'infometry_ct_register_page_template' );

/**
 * Resolve the original page ID for normal, preview, revision, and autosave requests.
 *
 * @return int
 */
function infometry_ct_get_current_page_id() {
	$page_id = get_queried_object_id();

	if ( is_preview() && isset( $_GET['preview_id'] ) ) {
		$preview_id = absint( wp_unslash( $_GET['preview_id'] ) );
		if ( $preview_id ) {
			$page_id = $preview_id;
		}
	}

	if ( ! $page_id && isset( $GLOBALS['post']->ID ) ) {
		$page_id = absint( $GLOBALS['post']->ID );
	}

	$revision_parent = $page_id ? wp_is_post_revision( $page_id ) : false;
	if ( $revision_parent ) {
		$page_id = (int) $revision_parent;
	}

	$autosave_parent = $page_id ? wp_is_post_autosave( $page_id ) : false;
	if ( $autosave_parent ) {
		$page_id = (int) $autosave_parent;
	}

	return (int) $page_id;
}

/**
 * Check whether a page has selected a particular plugin template.
 *
 * @param string $template_slug Template slug.
 * @return bool
 */
function infometry_ct_should_use_template( $template_slug ) {
	$page_id = infometry_ct_get_current_page_id();

	if ( ! $page_id || 'page' !== get_post_type( $page_id ) ) {
		return false;
	}

	return $template_slug === get_page_template_slug( $page_id );
}

/**
 * Decide whether the homepage template is active.
 *
 * @return bool
 */
function infometry_ct_should_use_home_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_HOME_TEMPLATE );
}

/**
 * Decide whether the Conversa product template is active.
 *
 * @return bool
 */
function infometry_ct_should_use_conversa_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_CONVERSA_TEMPLATE );
}

/**
 * Decide whether the Informatica Connectors template is active.
 * The staging slug fallback makes the new design immediately testable without
 * changing the production site or requiring a database template assignment.
 */
function infometry_ct_should_use_informatica_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_INFORMATICA_TEMPLATE )
		|| ( infometry_ct_is_cloudways_staging_host() && is_page( 'informatica-connectors' ) )
		|| infometry_ct_is_live_informatica_route();
}

/** Match only the production Informatica Connectors URL. */
function infometry_ct_is_live_informatica_route() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) : '';
	$host = preg_replace( '/:\d+$/', '', $host );
	if ( ! in_array( $host, array( 'infometry.net', 'www.infometry.net' ), true ) || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/product/informatica-connectors' === untrailingslashit( $path );
}

/**
 * Decide whether the Google Cloud Connectors template is active.
 * The slug fallback is intentionally restricted to the Cloudways staging host.
 */
function infometry_ct_should_use_google_connectors_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_GOOGLE_CONNECTORS_TEMPLATE )
		|| ( infometry_ct_is_cloudways_staging_host() && is_page( 'google-cloud-connectors' ) );
}

/** Use the Snowflake Native Apps redesign only when selected or on its staging route. */
function infometry_ct_should_use_snowflake_native_apps_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_SNOWFLAKE_NATIVE_APPS_TEMPLATE )
		|| ( infometry_ct_is_cloudways_staging_host() && is_page( 'snowflake-native-apps' ) );
}

/** Decide whether the Insurance Snowflake case-study template is active. */
function infometry_ct_should_use_insurance_snowflake_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_INSURANCE_SNOWFLAKE_TEMPLATE );
}

/** Use the redesigned Sunrise case study when selected or on its staging URL. */
function infometry_ct_should_use_sunrise_case_study_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_SUNRISE_CASE_STUDY_TEMPLATE )
		|| infometry_ct_is_staging_sunrise_case_study_route();
}

/** Match the requested business intelligence case-study path only on staging. */
function infometry_ct_is_staging_sunrise_case_study_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/business-intelligence-data-discovery' === untrailingslashit( $path );
}

/** Use the Dematic supply chain case study when selected or on its staging URL. */
function infometry_ct_should_use_dematic_case_study_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_DEMATIC_CASE_STUDY_TEMPLATE )
		|| infometry_ct_is_staging_dematic_case_study_route();
}

/** Match the Dematic case-study path only on staging. */
function infometry_ct_is_staging_dematic_case_study_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/case-studies/creating-end-to-end-supply-chain-and-project-delivery-visibility' === untrailingslashit( $path );
}

/** Decide whether the Google Drive Connector product template is active. */
function infometry_ct_should_use_google_drive_template() {
	$page_id = infometry_ct_get_current_page_id();
	$slug = $page_id ? get_post_field( 'post_name', $page_id ) : '';

	return infometry_ct_should_use_template( INFOMETRY_CT_GOOGLE_DRIVE_TEMPLATE )
		|| ( infometry_ct_is_cloudways_staging_host() && is_singular() && 'google-drive-connector' === $slug )
		|| infometry_ct_is_staging_google_drive_route();
}

/** Match only the Google Drive product URL on the Cloudways staging host. */
function infometry_ct_is_staging_google_drive_route() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) : '';
	$host = preg_replace( '/:\d+$/', '', $host );
	if ( 'wordpress-1633295-6612805.cloudwaysapps.com' !== $host || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/product/google-drive-connector' === untrailingslashit( $path );
}

/** Serve the exact staging URL even if WordPress resolves it to another page. */
function infometry_ct_render_staging_google_drive_route() {
	if ( ! infometry_ct_is_staging_google_drive_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_GOOGLE_DRIVE_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_staging_google_drive_route', 99 );

/** Decide whether the Google Sheets Connector product template is active (selected, or its page on staging). */
function infometry_ct_should_use_google_sheets_template() {
	$page_id = infometry_ct_get_current_page_id();
	$slug    = $page_id ? get_post_field( 'post_name', $page_id ) : '';

	return infometry_ct_should_use_template( INFOMETRY_CT_GOOGLE_SHEETS_TEMPLATE )
		|| ( infometry_ct_is_cloudways_staging_host() && is_singular() && 'google-sheets-connector' === $slug );
}

/** Decide whether the Google Ads Connector product template is active (selected, or its page/URL on staging). */
function infometry_ct_should_use_google_ads_template() {
	$page_id = infometry_ct_get_current_page_id();
	$slug    = $page_id ? get_post_field( 'post_name', $page_id ) : '';

	if ( infometry_ct_should_use_template( INFOMETRY_CT_GOOGLE_ADS_TEMPLATE ) ) {
		return true;
	}
	if ( ! infometry_ct_is_cloudways_staging_host() ) {
		return false;
	}
	if ( is_singular() && 'google-ads-connector' === $slug ) {
		return true;
	}
	$path = empty( $_SERVER['REQUEST_URI'] ) ? '' : wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/product/google-ads-connector' === untrailingslashit( (string) $path );
}

/**
 * The redesigned product page active for this request (its slug key in infometry_ct_product_pages()),
 * or '' — when its template is selected, or on staging for its page or URL.
 */
function infometry_ct_current_product_page() {
	$pages   = infometry_ct_product_pages();
	$page_id = infometry_ct_get_current_page_id();
	$slug    = $page_id ? get_post_field( 'post_name', $page_id ) : '';

	foreach ( $pages as $key => $product_page ) {
		if ( infometry_ct_should_use_template( $product_page['template'] ) ) {
			return $key;
		}
	}
	if ( ! infometry_ct_is_cloudways_staging_host() ) {
		return '';
	}
	if ( is_singular() && isset( $pages[ $slug ] ) ) {
		return $slug;
	}
	$path = empty( $_SERVER['REQUEST_URI'] ) ? '' : untrailingslashit( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) );
	foreach ( array_keys( $pages ) as $key ) {
		if ( '/product/' . $key === $path ) {
			return $key;
		}
	}
	return '';
}

/** Use the redesigned Asana FDP case study when selected or on its staging URL. */
function infometry_ct_should_use_asana_fdp_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_ASANA_FDP_TEMPLATE )
		|| infometry_ct_is_staging_asana_fdp_route();
}

/** Match the existing Asana FDP case-study path only on Cloudways staging. */
function infometry_ct_is_staging_asana_fdp_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/financial-data-platform-fdp-modernization-on-snowflake' === untrailingslashit( $path );
}

/** Serve the redesigned case study at the exact staging URL. */
function infometry_ct_render_staging_asana_fdp_route() {
	if ( ! infometry_ct_is_staging_asana_fdp_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_ASANA_FDP_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_staging_asana_fdp_route', 99 );

/** Serve the Sunrise redesign at the exact requested Cloudways URL. */
function infometry_ct_render_staging_sunrise_case_study_route() {
	if ( ! infometry_ct_is_staging_sunrise_case_study_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_SUNRISE_CASE_STUDY_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_staging_sunrise_case_study_route', 99 );

/** Serve the Dematic case study at its exact staging URL. */
function infometry_ct_render_staging_dematic_case_study_route() {
	if ( ! infometry_ct_is_staging_dematic_case_study_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_DEMATIC_CASE_STUDY_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_staging_dematic_case_study_route', 99 );

/** Use the Conn's HomePlus case study when selected or on its URL. */
function infometry_ct_should_use_conns_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_CONNS_TEMPLATE )
		|| infometry_ct_is_conns_route();
}

/** Match the Conn's HomePlus case-study path only on staging. */
function infometry_ct_is_conns_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/snowflake-enterprise-data-warehouses-setup-and-credit-data-mart-for-conns-homeplus' === untrailingslashit( $path );
}

/** Serve the Conn's HomePlus case study at its exact URL. */
function infometry_ct_render_conns_route() {
	if ( ! infometry_ct_is_conns_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CONNS_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_conns_route', 99 );

/** Use the Expedia Hadoop case study when selected or on its URL. */
function infometry_ct_should_use_expedia_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_EXPEDIA_TEMPLATE )
		|| infometry_ct_is_expedia_route();
}

/** Match the Expedia Hadoop case-study path only on staging. */
function infometry_ct_is_expedia_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/modernizing-expedias-enterprise-data-platform-with-hadoop-do-you-like-this-personality' === untrailingslashit( $path );
}

/** Serve the Expedia Hadoop case study at its exact URL. */
function infometry_ct_render_expedia_route() {
	if ( ! infometry_ct_is_expedia_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_EXPEDIA_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_expedia_route', 99 );

/** Use the Belk MuleSoft case study when selected or on its URL. */
function infometry_ct_should_use_belk_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_BELK_TEMPLATE )
		|| infometry_ct_is_belk_route();
}

/** Match the Belk MuleSoft case-study path only on staging. */
function infometry_ct_is_belk_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/ecommerce-platform-modernization' === untrailingslashit( $path );
}

/** Serve the Belk MuleSoft case study at its exact URL. */
function infometry_ct_render_belk_route() {
	if ( ! infometry_ct_is_belk_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_BELK_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_belk_route', 99 );

/** Use the Tellus mobile analytics case study when selected or on its URL. */
function infometry_ct_should_use_tellus_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_TELLUS_TEMPLATE )
		|| infometry_ct_is_tellus_route();
}

/** Match the Tellus mobile analytics case-study path only on staging. */
function infometry_ct_is_tellus_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/mobile-analytics-for-service-provider' === untrailingslashit( $path );
}

/** Serve the Tellus mobile analytics case study at its exact URL. */
function infometry_ct_render_tellus_route() {
	if ( ! infometry_ct_is_tellus_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_TELLUS_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_tellus_route', 99 );

/** Use the Codexis enterprise data warehouse case study when selected or on its URL. */
function infometry_ct_should_use_codexis_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_CODEXIS_TEMPLATE )
		|| infometry_ct_is_codexis_route();
}

/** Match the Codexis enterprise data warehouse case-study path only on staging. */
function infometry_ct_is_codexis_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/enterprise-data-warehouse' === untrailingslashit( $path );
}

/** Serve the Codexis enterprise data warehouse case study at its exact URL. */
function infometry_ct_render_codexis_route() {
	if ( ! infometry_ct_is_codexis_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CODEXIS_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_codexis_route', 99 );

/** Use the Navis post-contract project delivery case study when selected or on its URL. */
function infometry_ct_should_use_navis_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_NAVIS_TEMPLATE )
		|| infometry_ct_is_navis_route();
}

/** Match the Navis post-contract project delivery case-study path only on staging. */
function infometry_ct_is_navis_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/pcip-post-contract-implementation-performance' === untrailingslashit( $path );
}

/** Serve the Navis post-contract project delivery case study at its exact URL. */
function infometry_ct_render_navis_route() {
	if ( ! infometry_ct_is_navis_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_NAVIS_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_navis_route', 99 );

/** Use the Dematic project schedule milestone reporting case study when selected or on its URL. */
function infometry_ct_should_use_dematic_pm_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_DEMATIC_PM_TEMPLATE )
		|| infometry_ct_is_dematic_pm_route();
}

/** Match the Dematic project schedule milestone reporting case-study path only on staging. */
function infometry_ct_is_dematic_pm_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return in_array(
		untrailingslashit( $path ),
		array(
			'/infometry-case-studies/project-web-accesspwa-project-schedule',
			'/resources/infometry-case-studies/project-web-accesspwa-project-schedule',
		),
		true
	);
}

/** Serve the Dematic project schedule milestone reporting case study at its exact URL. */
function infometry_ct_render_dematic_pm_route() {
	if ( ! infometry_ct_is_dematic_pm_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_DEMATIC_PM_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_dematic_pm_route', 99 );

/** Use the Conversa Slack integration press release when selected or on its URL. */
function infometry_ct_should_use_conversa_slack_pr_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_CONVERSA_SLACK_PR_TEMPLATE )
		|| infometry_ct_is_conversa_slack_pr_route();
}

/** Match the Conversa Slack integration press-release path only on staging. */
function infometry_ct_is_conversa_slack_pr_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/press-releases/infometry-introduces-slack-integration-for-infofiscus-conversa' === untrailingslashit( $path );
}

/** Serve the Conversa Slack integration press release at its exact URL. */
function infometry_ct_render_conversa_slack_pr_route() {
	if ( ! infometry_ct_is_conversa_slack_pr_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CONVERSA_SLACK_PR_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_conversa_slack_pr_route', 99 );

/** Use the Conversa ads landing page (no site menu) when selected or on its URL. */
function infometry_ct_should_use_conversa_landing_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_CONVERSA_LANDING_TEMPLATE )
		|| infometry_ct_is_conversa_landing_route();
}

/** Match the Conversa ads landing-page path only on staging. */
function infometry_ct_is_conversa_landing_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/infofiscus-conversa-landing-page' === untrailingslashit( $path );
}

/**
 * Serve the Conversa ads landing page. The template prints its own document
 * (no theme header, menu or footer), so it is rendered here both for the URL
 * route and for a page that selected the template.
 */
function infometry_ct_render_conversa_landing() {
	if ( ! infometry_ct_should_use_conversa_landing_template() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CONVERSA_LANDING_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_conversa_landing', 99 );

/** Title and description for the Conversa ads landing page. */
function infometry_ct_conversa_landing_title( $title ) {
	return infometry_ct_should_use_conversa_landing_template() ? 'INFOFISCUS Conversa: Trusted Decision Intelligence Platform | Infometry' : $title;
}
add_filter( 'pre_get_document_title', 'infometry_ct_conversa_landing_title', 99 );
add_filter( 'wpseo_title', 'infometry_ct_conversa_landing_title', 99 );
add_filter( 'wpseo_opengraph_title', 'infometry_ct_conversa_landing_title', 99 );

/** Meta description for the Conversa ads landing page. */
function infometry_ct_conversa_landing_description( $description ) {
	return infometry_ct_should_use_conversa_landing_template() ? 'Ask business questions in plain English. INFOFISCUS Conversa investigates your governed enterprise data, finds the key drivers and hands your leaders decision-ready answers.' : $description;
}
add_filter( 'wpseo_metadesc', 'infometry_ct_conversa_landing_description', 99 );
add_filter( 'wpseo_opengraph_desc', 'infometry_ct_conversa_landing_description', 99 );

/** Use the Dematic global finance case study when selected or on its URL. */
function infometry_ct_should_use_dematic_finance_template() {
	return infometry_ct_should_use_template( INFOMETRY_CT_DEMATIC_FINANCE_TEMPLATE )
		|| infometry_ct_is_dematic_finance_route();
}

/** Match the Dematic global finance case-study path only on staging. */
function infometry_ct_is_dematic_finance_route() {
	if ( ! infometry_ct_is_cloudways_staging_host() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return '/resources/infometry-case-studies/creating-unified-global-finance-reporting-across-32-companies' === untrailingslashit( $path );
}

/** Serve the Dematic global finance case study at its exact URL. */
function infometry_ct_render_dematic_finance_route() {
	if ( ! infometry_ct_is_dematic_finance_route() ) {
		return;
	}

	$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_DEMATIC_FINANCE_TEMPLATE;
	if ( ! is_readable( $plugin_template ) ) {
		return;
	}

	status_header( 200 );
	include $plugin_template;
	exit;
}
add_action( 'template_redirect', 'infometry_ct_render_dematic_finance_route', 99 );

/**
 * Load the selected template from this plugin without modifying BeTheme.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function infometry_ct_load_page_template( $template ) {
	if ( infometry_ct_should_use_home_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_HOME_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_conversa_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CONVERSA_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_informatica_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_INFORMATICA_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_google_connectors_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_GOOGLE_CONNECTORS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_google_drive_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_GOOGLE_DRIVE_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_google_sheets_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_GOOGLE_SHEETS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_google_ads_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_GOOGLE_ADS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	$product_page = infometry_ct_current_product_page();
	if ( $product_page ) {
		$pages           = infometry_ct_product_pages();
		$plugin_template = INFOMETRY_CT_PATH . $pages[ $product_page ]['template'];
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_snowflake_native_apps_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_SNOWFLAKE_NATIVE_APPS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_asana_fdp_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_ASANA_FDP_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_insurance_snowflake_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_INSURANCE_SNOWFLAKE_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_sunrise_case_study_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_SUNRISE_CASE_STUDY_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_dematic_case_study_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_DEMATIC_CASE_STUDY_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_conns_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CONNS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_expedia_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_EXPEDIA_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_belk_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_BELK_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_tellus_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_TELLUS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_codexis_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CODEXIS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_navis_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_NAVIS_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_dematic_pm_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_DEMATIC_PM_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_conversa_slack_pr_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_CONVERSA_SLACK_PR_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	if ( infometry_ct_should_use_dematic_finance_template() ) {
		$plugin_template = INFOMETRY_CT_PATH . INFOMETRY_CT_DEMATIC_FINANCE_TEMPLATE;
		if ( is_readable( $plugin_template ) ) {
			return $plugin_template;
		}
	}

	return $template;
}
add_filter( 'page_template', 'infometry_ct_load_page_template', PHP_INT_MAX );
add_filter( 'template_include', 'infometry_ct_load_page_template', PHP_INT_MAX );

/**
 * Add page-specific body classes for safely scoped styling.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function infometry_ct_body_classes( $classes ) {
	if ( infometry_ct_should_use_home_template() ) {
		$classes[] = 'infometry-home-test-page';
	}

	if ( infometry_ct_should_use_conversa_template() ) {
		$classes[] = 'infometry-conversa-product-page';
	}

	if ( infometry_ct_should_use_informatica_template() ) {
		$classes[] = 'infometry-informatica-product-page';
	}

	if ( infometry_ct_should_use_google_connectors_template() ) {
		$classes[] = 'infometry-google-connectors-page';
	}

	if ( infometry_ct_should_use_google_drive_template() ) {
		$classes[] = 'infometry-google-drive-page';
	}

	if ( infometry_ct_should_use_google_sheets_template() ) {
		$classes[] = 'infometry-google-sheets-page';
	}

	if ( infometry_ct_should_use_google_ads_template() ) {
		$classes[] = 'infometry-google-ads-page';
	}

	$product_page = infometry_ct_current_product_page();
	if ( $product_page ) {
		$pages     = infometry_ct_product_pages();
		$classes[] = $pages[ $product_page ]['body'];
	}

	if ( infometry_ct_should_use_snowflake_native_apps_template() ) {
		$classes[] = 'infometry-snowflake-native-apps-page';
	}

	if ( infometry_ct_should_use_asana_fdp_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-asana-fdp-page';
	}

	if ( infometry_ct_should_use_insurance_snowflake_template() ) {
		$classes[] = 'infometry-insurance-snowflake-page';
	}

	if ( infometry_ct_should_use_sunrise_case_study_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-sunrise-case-study-page';
	}

	if ( infometry_ct_should_use_dematic_case_study_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-dematic-case-study-page';
	}

	if ( infometry_ct_should_use_conns_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-conns-case-study-page';
	}

	if ( infometry_ct_should_use_expedia_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-expedia-case-study-page';
	}

	if ( infometry_ct_should_use_belk_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-belk-case-study-page';
	}

	if ( infometry_ct_should_use_tellus_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-tellus-case-study-page';
	}

	if ( infometry_ct_should_use_codexis_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-codexis-case-study-page';
	}

	if ( infometry_ct_should_use_navis_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-navis-case-study-page';
	}

	if ( infometry_ct_should_use_dematic_pm_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-dematic-pm-case-study-page';
	}

	if ( infometry_ct_should_use_conversa_slack_pr_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-spr-press-release-page';
	}

	if ( infometry_ct_should_use_dematic_finance_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-dematic-finance-case-study-page';
	}

	if ( infometry_ct_should_use_conversa_landing_template() ) {
		$classes = array_values( array_diff( $classes, array( 'header-transparent', 'template-slider' ) ) );
		$classes[] = 'infometry-conversa-landing-page';
	}

	return array_unique( $classes );
}
add_filter( 'body_class', 'infometry_ct_body_classes' );

/**
 * Add Conversa entities to Yoast's graph without duplicating existing nodes.
 *
 * @param array  $graph   Yoast schema graph.
 * @param object $context Yoast meta-tags context.
 * @return array
 */
function infometry_ct_add_conversa_schema( $graph, $context ) {
	if ( ! infometry_ct_should_use_conversa_template() ) {
		return $graph;
	}

	$canonical       = ! empty( $context->canonical ) ? (string) $context->canonical : (string) get_permalink();
	$canonical       = trailingslashit( $canonical );
	$software_id     = $canonical . '#softwareapplication';
	$faq_id          = $canonical . '#faq';
	$organization_id = trailingslashit( home_url( '/' ) ) . '#organization';
	$existing_types  = array();
	$existing_ids    = array();

	foreach ( $graph as $piece ) {
		if ( ! is_array( $piece ) ) {
			continue;
		}

		if ( isset( $piece['@id'] ) ) {
			$existing_ids[] = (string) $piece['@id'];
		}

		if ( isset( $piece['@type'] ) ) {
			$existing_types = array_merge( $existing_types, (array) $piece['@type'] );
		}
	}

	if ( ! in_array( $software_id, $existing_ids, true ) && ! in_array( 'SoftwareApplication', $existing_types, true ) ) {
		$graph[] = array(
			'@type'               => 'SoftwareApplication',
			'@id'                 => $software_id,
			'name'                => 'INFOFISCUS Conversa',
			'url'                 => $canonical,
			'description'         => 'AI-powered conversational analytics platform that lets teams query enterprise data in plain English. Turn questions into SQL and get instant insights without searching through dashboards.',
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Windows, macOS',
			'image'               => INFOMETRY_CT_URL . 'assets/images/infofiscus-conversa-logo.png',
			'publisher'           => array( '@id' => $organization_id ),
			'mainEntityOfPage'    => array( '@id' => $canonical ),
		);
	}

	if ( ! in_array( $faq_id, $existing_ids, true ) && ! in_array( 'FAQPage', $existing_types, true ) ) {
		$faq_entities = array();
		foreach ( infometry_ct_get_conversa_faqs() as $faq ) {
			$faq_entities[] = array(
				'@type'          => 'Question',
				'name'           => $faq['question'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $faq['answer'],
				),
			);
		}

		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $faq_id,
			'url'        => $canonical . '#icp-faq',
			'isPartOf'   => array( '@id' => $canonical ),
			'mainEntity' => $faq_entities,
		);
	}

	return $graph;
}
add_filter( 'wpseo_schema_graph', 'infometry_ct_add_conversa_schema', 20, 2 );

/**
 * Set production-safe labels on the existing WPForms name field.
 *
 * @param array $properties Rendered field properties.
 * @param array $field      WPForms field data.
 * @param array $form_data  WPForms form data.
 * @return array
 */
function infometry_ct_conversa_name_field_properties( $properties, $field, $form_data ) {
	if (
		! in_array( absint( $form_data['id'] ), array( INFOMETRY_CT_CONVERSA_FORM_ID, INFOMETRY_CT_GOOGLE_FORM_ID ), true )
		|| 0 !== absint( $field['id'] )
	) {
		return $properties;
	}

	if ( isset( $properties['inputs']['first']['sublabel']['value'] ) ) {
		$properties['inputs']['first']['sublabel']['value'] = __( 'First Name', 'infometry-custom-templates' );
	}

	if ( isset( $properties['inputs']['last']['sublabel']['value'] ) ) {
		$properties['inputs']['last']['sublabel']['value'] = __( 'Last Name', 'infometry-custom-templates' );
	}

	return $properties;
}
add_filter( 'wpforms_field_properties_name', 'infometry_ct_conversa_name_field_properties', 10, 3 );

/**
 * Keep the Conversa form on-page after a successful AJAX submission.
 *
 * @param array $form_data Processed WPForms form data.
 * @return array
 */
function infometry_ct_conversa_ajax_confirmation( $form_data ) {
	if ( INFOMETRY_CT_CONVERSA_FORM_ID !== absint( $form_data['id'] ) ) {
		return $form_data;
	}

	$form_data['settings']['ajax_submit'] = '1';

	if ( ! empty( $form_data['settings']['confirmations'] ) && is_array( $form_data['settings']['confirmations'] ) ) {
		foreach ( $form_data['settings']['confirmations'] as &$confirmation ) {
			$confirmation['type']    = 'message';
			$confirmation['message'] = esc_html__( 'Thank you. Your interactive demo is opening in a new tab.', 'infometry-custom-templates' );
		}
		unset( $confirmation );
	}

	return $form_data;
}
add_filter( 'wpforms_frontend_form_data', 'infometry_ct_conversa_ajax_confirmation' );
add_filter( 'wpforms_process_before_form_data', 'infometry_ct_conversa_ajax_confirmation' );

/**
 * Add the custom scheduling fields inside the existing WPForms form.
 *
 * @param array   $form_data Processed WPForms form data.
 * @param WP_Post $form      WPForms form post.
 */
function infometry_ct_render_conversa_form_fields( $form_data, $form ) {
	$form_id          = absint( $form_data['id'] );
	$is_conversa_form = INFOMETRY_CT_CONVERSA_FORM_ID === $form_id
		&& ( infometry_ct_should_use_conversa_template() || infometry_ct_should_use_informatica_template() );
	$is_google_form   = INFOMETRY_CT_GOOGLE_FORM_ID === $form_id && infometry_ct_should_use_google_connectors_template();

	if ( ! $is_conversa_form && ! $is_google_form ) {
		return;
	}

	$field_group = $is_google_form ? 'infometry_google' : 'infometry_conversa';
	?>
	<div class="icp-demo-form-head">
		<strong><?php esc_html_e( 'Request your personalized demo', 'infometry-custom-templates' ); ?></strong>
		<p><?php esc_html_e( 'Share your details and our analytics team will connect with you.', 'infometry-custom-templates' ); ?></p>
	</div>
	<div class="icp-form-row icp-demo-preferences">
		<label>
			<?php esc_html_e( 'Demo Date', 'infometry-custom-templates' ); ?>
			<input type="hidden" name="<?php echo esc_attr( $field_group ); ?>[preferred_demo_date]" data-icp-demo-date value="">
			<input type="text" data-icp-demo-date-display readonly required>
		</label>
		<label>
			<?php esc_html_e( 'Demo Time', 'infometry-custom-templates' ); ?> <span>*</span>
			<input type="time" name="<?php echo esc_attr( $field_group ); ?>[preferred_demo_time]" data-icp-demo-time required>
		</label>
		<label>
			<?php esc_html_e( 'Time Zone', 'infometry-custom-templates' ); ?> <span>*</span>
			<select name="<?php echo esc_attr( $field_group ); ?>[preferred_demo_timezone]" data-icp-demo-timezone required>
				<option value="America/New_York"><?php esc_html_e( 'Eastern Time (ET)', 'infometry-custom-templates' ); ?></option>
				<option value="America/Chicago"><?php esc_html_e( 'Central Time (CT)', 'infometry-custom-templates' ); ?></option>
				<option value="America/Denver"><?php esc_html_e( 'Mountain Time (MT)', 'infometry-custom-templates' ); ?></option>
				<option value="America/Phoenix"><?php esc_html_e( 'Arizona Time (MST)', 'infometry-custom-templates' ); ?></option>
				<option value="America/Los_Angeles"><?php esc_html_e( 'Pacific Time (PT)', 'infometry-custom-templates' ); ?></option>
				<option value="America/Anchorage"><?php esc_html_e( 'Alaska Time (AKT)', 'infometry-custom-templates' ); ?></option>
				<option value="Pacific/Honolulu"><?php esc_html_e( 'Hawaii Time (HT)', 'infometry-custom-templates' ); ?></option>
			</select>
		</label>
	</div>
	<?php if ( ! $is_google_form ) : ?>
		<label class="icp-demo-company">
			<?php esc_html_e( 'Company', 'infometry-custom-templates' ); ?>
			<input type="text" name="<?php echo esc_attr( $field_group ); ?>[company]" autocomplete="organization">
		</label>
	<?php endif; ?>
	<?php
}
add_action( 'wpforms_frontend_output', 'infometry_ct_render_conversa_form_fields', 10, 2 );

/**
 * Include the custom schedule fields in the existing WPForms notification.
 *
 * WPForms Lite sends notifications but does not store entries, so appending
 * these values to the normal notification keeps every submitted field together.
 *
 * @param array $email           Notification attributes.
 * @param array $fields          Processed WPForms fields.
 * @param array $entry           Raw entry data.
 * @param array $form_data       Processed form data.
 * @param int   $notification_id Notification ID.
 * @return array
 */
function infometry_ct_add_conversa_fields_to_notification( $email, $fields, $entry, $form_data, $notification_id ) {
	$form_id = absint( $form_data['id'] );
	if ( INFOMETRY_CT_CONVERSA_FORM_ID !== $form_id && INFOMETRY_CT_GOOGLE_FORM_ID !== $form_id ) {
		return $email;
	}

	$field_group = INFOMETRY_CT_GOOGLE_FORM_ID === $form_id ? 'infometry_google' : 'infometry_conversa';
	$details = isset( $_POST[ $field_group ] ) && is_array( $_POST[ $field_group ] )
		? wp_unslash( $_POST[ $field_group ] )
		: array();

	$date    = isset( $details['preferred_demo_date'] ) ? sanitize_text_field( $details['preferred_demo_date'] ) : '';
	$time    = isset( $details['preferred_demo_time'] ) ? sanitize_text_field( $details['preferred_demo_time'] ) : '';
	$timezone = isset( $details['preferred_demo_timezone'] ) ? sanitize_text_field( $details['preferred_demo_timezone'] ) : '';
	$company = isset( $details['company'] ) ? sanitize_text_field( $details['company'] ) : '';

	$extra = '<h3>' . esc_html__( 'Demo preferences', 'infometry-custom-templates' ) . '</h3>';
	$extra .= '<p><strong>' . esc_html__( 'Preferred Demo Date:', 'infometry-custom-templates' ) . '</strong> ' . esc_html( $date ?: 'Not provided' ) . '<br>';
	$extra .= '<strong>' . esc_html__( 'Preferred Demo Time:', 'infometry-custom-templates' ) . '</strong> ' . esc_html( $time ?: 'Not provided' ) . '<br>';
	$extra .= '<strong>' . esc_html__( 'US Time Zone:', 'infometry-custom-templates' ) . '</strong> ' . esc_html( $timezone ?: 'Not provided' ) . '<br>';
	$extra .= '<strong>' . esc_html__( 'Company:', 'infometry-custom-templates' ) . '</strong> ' . esc_html( $company ?: 'Not provided' ) . '</p>';

	$email['message'] .= $extra;

	return $email;
}
add_filter( 'wpforms_entry_email_atts', 'infometry_ct_add_conversa_fields_to_notification', 10, 5 );

/**
 * Identify Cloudways' temporary application hostname.
 *
 * The production reCAPTCHA key is valid on infometry.net but Google rejects it
 * on the temporary cloudwaysapps.com hostname used for staging previews.
 *
 * @return bool
 */
function infometry_ct_is_cloudways_staging_host() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) : '';
	$host = preg_replace( '/:\d+$/', '', $host );

	return $host && (
		'cloudwaysapps.com' === $host
		|| '.cloudwaysapps.com' === substr( $host, -18 )
	);
}

/**
 * Do not initialize the production reCAPTCHA key on the Cloudways preview.
 *
 * @param bool $disabled Whether CAPTCHA assets are disabled.
 * @return bool
 */
function infometry_ct_disable_staging_recaptcha( $disabled ) {
	if ( infometry_ct_is_cloudways_staging_host() && ( infometry_ct_should_use_conversa_template() || infometry_ct_should_use_informatica_template() || infometry_ct_should_use_google_connectors_template() ) ) {
		return true;
	}

	return $disabled;
}
add_filter( 'wpforms_frontend_recaptcha_disable', 'infometry_ct_disable_staging_recaptcha' );

/**
 * Match frontend CAPTCHA behavior during WPForms processing on staging.
 *
 * @param bool  $bypass    Whether CAPTCHA verification is bypassed.
 * @param array $entry     Raw entry data.
 * @param array $form_data Processed form data.
 * @return bool
 */
function infometry_ct_bypass_staging_recaptcha( $bypass, $entry, $form_data ) {
	if (
		infometry_ct_is_cloudways_staging_host()
		&& in_array( absint( $form_data['id'] ), array( INFOMETRY_CT_CONVERSA_FORM_ID, INFOMETRY_CT_GOOGLE_FORM_ID ), true )
	) {
		return true;
	}

	return $bypass;
}
add_filter( 'wpforms_process_bypass_captcha', 'infometry_ct_bypass_staging_recaptcha', 10, 3 );

/**
 * Print critical Conversa overrides before cached/minified assets load.
 */
function infometry_ct_print_conversa_critical_css() {
	if ( ! infometry_ct_should_use_conversa_template() ) {
		return;
	}
	?>
	<style id="infometry-conversa-critical-css">
		body.infometry-conversa-product-page #Footer,
		body.infometry-conversa-product-page #Footer_wrapper,
		body.infometry-conversa-product-page .mfn-footer,
		body.infometry-conversa-product-page footer#Footer,
		body.infometry-conversa-product-page #mfn-rev-slider,
		body.infometry-conversa-product-page .mfn-rev-slider,
		body.infometry-conversa-product-page rs-module-wrap,
		body.infometry-conversa-product-page .forcefullwidth_wrapper_tp_banner,
		body.infometry-conversa-product-page .rev_slider_wrapper,
		body.infometry-conversa-product-page [id^="rev_slider_"][id$="_wrapper"],
		body.infometry-conversa-product-page [id^="rev_slider_"][id$="_forcefullwidth"] {
			display: none !important;
			height: 0 !important;
			min-height: 0 !important;
			padding: 0 !important;
			margin: 0 !important;
			overflow: hidden !important;
		}
		body.infometry-conversa-product-page .infometry-conversa-product .icp-product-footer {
			display: block !important;
			height: auto !important;
			min-height: 0 !important;
			overflow: hidden;
		}
		body.infometry-conversa-product-page .infometry-conversa-product .icp-shell {
			width: min(100% - 64px, 1400px);
		}
		body.infometry-conversa-product-page .infometry-conversa-product .icp-hero-grid {
			grid-template-columns: minmax(520px, .82fr) minmax(660px, 1.18fr);
			gap: 72px;
			padding-top: 126px;
		}
		body.infometry-conversa-product-page .infometry-conversa-product .icp-hero h1 {
			max-width: 640px;
		}
		@media (max-width: 1280px) {
			body.infometry-conversa-product-page .infometry-conversa-product .icp-hero-grid {
				grid-template-columns: 1fr;
			}
		}
		@media (max-width: 860px) {
			body.infometry-conversa-product-page .infometry-conversa-product .icp-shell {
				width: min(100% - 32px, 1180px);
			}
			body.infometry-conversa-product-page .infometry-conversa-product .icp-hero-grid {
				gap: 34px;
				padding-top: 118px;
			}
		}
	</style>
	<?php
}
add_action( 'wp_head', 'infometry_ct_print_conversa_critical_css', 1 );

/**
 * Enqueue isolated assets only for the currently selected plugin template.
 */
function infometry_ct_enqueue_assets() {
	$use_home     = infometry_ct_should_use_home_template();
	$use_conversa = infometry_ct_should_use_conversa_template();
	$use_informatica = infometry_ct_should_use_informatica_template();
	$use_google_connectors = infometry_ct_should_use_google_connectors_template();
	$use_google_drive = infometry_ct_should_use_google_drive_template();
	$use_google_sheets = infometry_ct_should_use_google_sheets_template();
	$use_google_ads = infometry_ct_should_use_google_ads_template();
	$use_product_page = infometry_ct_current_product_page();
	$use_snowflake_native_apps = infometry_ct_should_use_snowflake_native_apps_template();
	$use_asana_fdp = infometry_ct_should_use_asana_fdp_template();
	$use_insurance_snowflake = infometry_ct_should_use_insurance_snowflake_template();
	$use_sunrise_case_study = infometry_ct_should_use_sunrise_case_study_template();
	$use_dematic_case_study = infometry_ct_should_use_dematic_case_study_template();
	$use_conns    = infometry_ct_should_use_conns_template();
	$use_expedia  = infometry_ct_should_use_expedia_template();
	$use_belk     = infometry_ct_should_use_belk_template();
	$use_tellus   = infometry_ct_should_use_tellus_template();
	$use_codexis  = infometry_ct_should_use_codexis_template();
	$use_navis    = infometry_ct_should_use_navis_template();
	$use_dematic_pm = infometry_ct_should_use_dematic_pm_template();
	$use_conversa_slack_pr = infometry_ct_should_use_conversa_slack_pr_template();
	$use_conversa_landing  = infometry_ct_should_use_conversa_landing_template();
	$use_dematic_finance    = infometry_ct_should_use_dematic_finance_template();

	if ( ! $use_home && ! $use_conversa && ! $use_informatica && ! $use_google_connectors && ! $use_google_drive && ! $use_google_sheets && ! $use_google_ads && ! $use_product_page && ! $use_snowflake_native_apps && ! $use_asana_fdp && ! $use_insurance_snowflake && ! $use_sunrise_case_study && ! $use_dematic_case_study && ! $use_dematic_finance && ! $use_conns && ! $use_expedia && ! $use_belk && ! $use_tellus && ! $use_codexis && ! $use_navis && ! $use_dematic_pm && ! $use_conversa_slack_pr && ! $use_conversa_landing ) {
		return;
	}

	if ( $use_home ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/home-design-test.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/home-design-test.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;

		wp_enqueue_style(
			'infometry-home-design-test',
			INFOMETRY_CT_URL . 'assets/css/home-design-test.css',
			array(),
			$css_version
		);

		wp_enqueue_script(
			'infometry-home-design-test',
			INFOMETRY_CT_URL . 'assets/js/home-design-test.js',
			array(),
			$js_version,
			true
		);
	}

	if ( $use_conversa ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/infofiscus-conversa.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/infofiscus-conversa.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;

		wp_enqueue_style(
			'infometry-infofiscus-conversa',
			INFOMETRY_CT_URL . 'assets/css/infofiscus-conversa.css',
			array(),
			$css_version
		);

		wp_enqueue_script(
			'infometry-infofiscus-conversa',
			INFOMETRY_CT_URL . 'assets/js/infofiscus-conversa.js',
			array(),
			$js_version,
			true
		);
	}

	if ( $use_informatica ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/informatica-connectors.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/informatica-connectors.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;

		wp_enqueue_style(
			'infometry-informatica-connectors',
			INFOMETRY_CT_URL . 'assets/css/informatica-connectors.css',
			array(),
			$css_version
		);

		wp_enqueue_script(
			'infometry-informatica-connectors',
			INFOMETRY_CT_URL . 'assets/js/informatica-connectors.js',
			array(),
			$js_version,
			true
		);
	}

	if ( $use_google_connectors ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/google-cloud-connectors.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/google-cloud-connectors.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;

		wp_enqueue_style( 'infometry-google-cloud-connectors', INFOMETRY_CT_URL . 'assets/css/google-cloud-connectors.css', array(), $css_version );
		wp_enqueue_script( 'infometry-google-cloud-connectors', INFOMETRY_CT_URL . 'assets/js/google-cloud-connectors.js', array(), $js_version, true );
	}

	// Sheets, Drive and Ads share one connector design system.
	if ( $use_google_sheets || $use_google_drive || $use_google_ads || $use_product_page ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/google-sheets-connector.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/google-sheets-connector.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style( 'infometry-google-sheets-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;700;800&display=swap', array(), null );
		wp_enqueue_style( 'infometry-google-sheets-connector', INFOMETRY_CT_URL . 'assets/css/google-sheets-connector.css', array(), $css_version );
		wp_enqueue_script( 'infometry-google-sheets-connector', INFOMETRY_CT_URL . 'assets/js/google-sheets-connector.js', array(), $js_version, true );
	}

	// The Google Sheets page hero plays the IDMC mapping workflow (its own CSS and JS, Sheets page only).
	if ( $use_google_sheets ) {
		foreach ( array( 'css' => 'assets/css/google-sheets-hero.css', 'js' => 'assets/js/google-sheets-hero.js' ) as $kind => $rel ) {
			$path = INFOMETRY_CT_PATH . $rel;
			$ver  = is_readable( $path ) ? (string) filemtime( $path ) : INFOMETRY_CT_VERSION;
			if ( 'css' === $kind ) {
				wp_enqueue_style( 'infometry-google-sheets-hero', INFOMETRY_CT_URL . $rel, array( 'infometry-google-sheets-connector' ), $ver );
			} else {
				wp_enqueue_script( 'infometry-google-sheets-hero', INFOMETRY_CT_URL . $rel, array(), $ver, true );
			}
		}
	}

	// The Google Drive page hero plays the IDMC workflow in Google Drive's look (its own CSS and JS, Drive page only).
	if ( $use_google_drive ) {
		foreach ( array( 'css' => 'assets/css/google-drive-hero.css', 'js' => 'assets/js/google-drive-hero.js' ) as $kind => $rel ) {
			$path = INFOMETRY_CT_PATH . $rel;
			$ver  = is_readable( $path ) ? (string) filemtime( $path ) : INFOMETRY_CT_VERSION;
			if ( 'css' === $kind ) {
				wp_enqueue_style( 'infometry-google-drive-hero', INFOMETRY_CT_URL . $rel, array( 'infometry-google-sheets-connector' ), $ver );
			} else {
				wp_enqueue_script( 'infometry-google-drive-hero', INFOMETRY_CT_URL . $rel, array(), $ver, true );
			}
		}
	}

	// The Drive page adds its own layout and animations on top of the shared connector base; the Ads page reuses them.
	if ( $use_google_drive || $use_google_ads || $use_product_page ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/google-drive-connector.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/google-drive-connector.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style( 'infometry-google-drive-connector', INFOMETRY_CT_URL . 'assets/css/google-drive-connector.css', array( 'infometry-google-sheets-connector' ), $css_version );
		wp_enqueue_script( 'infometry-google-drive-connector', INFOMETRY_CT_URL . 'assets/js/google-drive-connector.js', array( 'infometry-google-sheets-connector' ), $js_version, true );
	}

	if ( $use_google_ads ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/google-ads-connector.css';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style( 'infometry-google-ads-connector', INFOMETRY_CT_URL . 'assets/css/google-ads-connector.css', array( 'infometry-google-drive-connector' ), $css_version );
	}

	// Each redesigned product page loads only its own stylesheet on top of the connector base.
	if ( $use_product_page ) {
		$pages       = infometry_ct_product_pages();
		$css_name    = $pages[ $use_product_page ]['css'];
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/' . $css_name . '.css';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style( 'infometry-' . $css_name, INFOMETRY_CT_URL . 'assets/css/' . $css_name . '.css', array( 'infometry-google-drive-connector' ), $css_version );

		// Its own animations, when the page has a script (assets/js/<css>.js).
		$js_path = INFOMETRY_CT_PATH . 'assets/js/' . $css_name . '.js';
		if ( is_readable( $js_path ) ) {
			wp_enqueue_script( 'infometry-' . $css_name, INFOMETRY_CT_URL . 'assets/js/' . $css_name . '.js', array( 'infometry-google-sheets-connector' ), (string) filemtime( $js_path ), true );
		}
	}

	if ( $use_snowflake_native_apps ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/snowflake-native-apps.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/snowflake-native-apps.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;

		wp_enqueue_style( 'infometry-snowflake-native-apps', INFOMETRY_CT_URL . 'assets/css/snowflake-native-apps.css', array(), $css_version );
		wp_enqueue_script( 'infometry-snowflake-native-apps', INFOMETRY_CT_URL . 'assets/js/snowflake-native-apps.js', array(), $js_version, true );
	}

	if ( $use_asana_fdp ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/asana-fdp-v2-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_ASANA_FDP_ASSET_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-asana-fdp-fonts',
			'https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-asana-fdp-case-study', INFOMETRY_CT_URL . 'assets/css/asana-fdp-v2-case-study.css', array( 'infometry-asana-fdp-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-asana-fdp-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_insurance_snowflake ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/insurance-snowflake-case-study.css';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-insurance-snowflake-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-insurance-snowflake-case-study', INFOMETRY_CT_URL . 'assets/css/insurance-snowflake-case-study.css', array( 'infometry-insurance-snowflake-fonts' ), $css_version );
	}

	if ( $use_sunrise_case_study ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/sunrise-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/sunrise-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-sunrise-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-sunrise-case-study', INFOMETRY_CT_URL . 'assets/css/sunrise-case-study.css', array( 'infometry-sunrise-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-sunrise-case-study', INFOMETRY_CT_URL . 'assets/js/sunrise-case-study.js', array(), $js_version, true );
	}

	if ( $use_dematic_case_study ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/dematic-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-dematic-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-dematic-case-study', INFOMETRY_CT_URL . 'assets/css/dematic-case-study.css', array( 'infometry-dematic-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-dematic-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_conns ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/conns-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-conns-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-conns-case-study', INFOMETRY_CT_URL . 'assets/css/conns-case-study.css', array( 'infometry-conns-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-conns-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_expedia ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/expedia-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-expedia-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-expedia-case-study', INFOMETRY_CT_URL . 'assets/css/expedia-case-study.css', array( 'infometry-expedia-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-expedia-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_belk ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/belk-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-belk-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-belk-case-study', INFOMETRY_CT_URL . 'assets/css/belk-case-study.css', array( 'infometry-belk-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-belk-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_tellus ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/tellus-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-tellus-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-tellus-case-study', INFOMETRY_CT_URL . 'assets/css/tellus-case-study.css', array( 'infometry-tellus-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-tellus-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_codexis ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/codexis-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-codexis-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-codexis-case-study', INFOMETRY_CT_URL . 'assets/css/codexis-case-study.css', array( 'infometry-codexis-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-codexis-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_navis ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/navis-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-navis-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-navis-case-study', INFOMETRY_CT_URL . 'assets/css/navis-case-study.css', array( 'infometry-navis-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-navis-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_dematic_pm ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/dematic-pm-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-dematic-pm-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-dematic-pm-case-study', INFOMETRY_CT_URL . 'assets/css/dematic-pm-case-study.css', array( 'infometry-dematic-pm-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-dematic-pm-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}

	if ( $use_conversa_slack_pr ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/conversa-slack-press-release.css';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-conversa-slack-pr-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-conversa-slack-pr', INFOMETRY_CT_URL . 'assets/css/conversa-slack-press-release.css', array( 'infometry-conversa-slack-pr-fonts' ), $css_version );
		$js_path    = INFOMETRY_CT_PATH . 'assets/js/conversa-slack-press-release.js';
		$js_version = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_script( 'infometry-conversa-slack-pr', INFOMETRY_CT_URL . 'assets/js/conversa-slack-press-release.js', array(), $js_version, true );
	}

	if ( $use_conversa_landing ) {
		// The hero reuses the Conversa product tour, so the Conversa CSS/JS load first.
		$ver = static function ( $file ) {
			$path = INFOMETRY_CT_PATH . $file;
			return is_readable( $path ) ? (string) filemtime( $path ) : INFOMETRY_CT_VERSION;
		};
		wp_enqueue_style(
			'infometry-conversa-landing-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-infofiscus-conversa', INFOMETRY_CT_URL . 'assets/css/infofiscus-conversa.css', array(), $ver( 'assets/css/infofiscus-conversa.css' ) );
		wp_enqueue_style( 'infometry-conversa-landing', INFOMETRY_CT_URL . 'assets/css/conversa-landing.css', array( 'infometry-conversa-landing-fonts', 'infometry-infofiscus-conversa' ), $ver( 'assets/css/conversa-landing.css' ) );
		wp_enqueue_script( 'infometry-infofiscus-conversa', INFOMETRY_CT_URL . 'assets/js/infofiscus-conversa.js', array(), $ver( 'assets/js/infofiscus-conversa.js' ), true );
		wp_enqueue_script( 'infometry-conversa-landing', INFOMETRY_CT_URL . 'assets/js/conversa-landing.js', array(), $ver( 'assets/js/conversa-landing.js' ), true );
	}

	if ( $use_dematic_finance ) {
		$css_path    = INFOMETRY_CT_PATH . 'assets/css/dematic-global-finance-case-study.css';
		$js_path     = INFOMETRY_CT_PATH . 'assets/js/dematic-case-study.js';
		$css_version = is_readable( $css_path ) ? (string) filemtime( $css_path ) : INFOMETRY_CT_VERSION;
		$js_version  = is_readable( $js_path ) ? (string) filemtime( $js_path ) : INFOMETRY_CT_VERSION;
		wp_enqueue_style(
			'infometry-dematic-finance-fonts',
			'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Roboto:wght@500;600;700;800;900&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'infometry-dematic-finance-case-study', INFOMETRY_CT_URL . 'assets/css/dematic-global-finance-case-study.css', array( 'infometry-dematic-finance-fonts' ), $css_version );
		wp_enqueue_script( 'infometry-dematic-finance-case-study', INFOMETRY_CT_URL . 'assets/js/dematic-case-study.js', array(), $js_version, true );
	}
}
add_action( 'wp_enqueue_scripts', 'infometry_ct_enqueue_assets', 20 );

/**
 * The Conversa ads landing page prints its own standalone document (no theme
 * header, menu, footer, Elementor widgets or tables), so the theme and plugin
 * front-end assets that WordPress enqueues globally are dead weight here. Drop
 * them on this template only, to cut unused CSS/JS and speed up the paid page.
 * Runs late (priority 100) so everything is registered before we dequeue it.
 */
function infometry_ct_trim_conversa_landing_assets() {
	if ( ! infometry_ct_should_use_conversa_landing_template() ) {
		return;
	}

	$drop_styles = array(
		'wp-block-library',
		'wp-block-library-theme',
		'global-styles',
		'classic-theme-styles',
		'wp-job-manager-job-listings',
		'tablepress-default',
		'mfn-be',
		'mfn-animations',
		'mfn-font-awesome',
		'mfn-responsive',
		'ekit-widget-common',
		'ekit-nav-menu',
		'ekit-header-search',
		'ekit-header-offcanvas',
		'ekit-header-info',
		'elementor-frontend',
		'elementor-icons',
		'elementor-common',
		'swiper',
	);

	// Dashicons is only dead weight for logged-out visitors; the logged-in admin
	// bar needs it, so keep it whenever the admin bar is shown.
	if ( ! is_admin_bar_showing() ) {
		$drop_styles[] = 'dashicons';
	}

	$drop_scripts = array(
		'jquery-migrate',
		'essential-blocks-blocks-localize',
		'jquery-ui-core',
		'jquery-ui-tabs',
		'mfn-debouncedresize',
		'mfn-magnificpopup',
		'mfn-menu',
		'mfn-visible',
		'mfn-animations',
		'mfn-stickysidebar',
		'mfn-enllax',
		'mfn-parallax',
		'mfn-scripts',
		'elementor-webpack-runtime',
		'elementor-frontend-modules',
		'elementor-frontend',
		'ekit-core',
		'ekit-nav-menu',
		'ekit-menu',
		'ekit-header-search',
		'ekit-header-offcanvas',
		'magnific-popup',
	);

	foreach ( $drop_styles as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
	foreach ( $drop_scripts as $handle ) {
		wp_dequeue_script( $handle );
		wp_deregister_script( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'infometry_ct_trim_conversa_landing_assets', 100 );

/** Add early Google Fonts connections only on pages that use plugin templates. */
function infometry_ct_font_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	if (
		! infometry_ct_should_use_home_template()
		&& ! infometry_ct_should_use_conversa_template()
		&& ! infometry_ct_should_use_informatica_template()
		&& ! infometry_ct_should_use_google_connectors_template()
		&& ! infometry_ct_should_use_google_drive_template()
		&& ! infometry_ct_should_use_google_sheets_template()
		&& ! infometry_ct_should_use_google_ads_template()
		&& ! infometry_ct_current_product_page()
		&& ! infometry_ct_should_use_snowflake_native_apps_template()
		&& ! infometry_ct_should_use_asana_fdp_template()
		&& ! infometry_ct_should_use_insurance_snowflake_template()
		&& ! infometry_ct_should_use_sunrise_case_study_template()
		&& ! infometry_ct_should_use_dematic_case_study_template()
		&& ! infometry_ct_should_use_conns_template()
		&& ! infometry_ct_should_use_expedia_template()
		&& ! infometry_ct_should_use_belk_template()
		&& ! infometry_ct_should_use_tellus_template()
		&& ! infometry_ct_should_use_codexis_template()
		&& ! infometry_ct_should_use_navis_template()
		&& ! infometry_ct_should_use_dematic_pm_template()
		&& ! infometry_ct_should_use_conversa_slack_pr_template()
		&& ! infometry_ct_should_use_dematic_finance_template()
		&& ! infometry_ct_should_use_conversa_landing_template()
	) {
		return $urls;
	}

	$urls[] = 'https://fonts.googleapis.com';
	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);

	return $urls;
}
add_filter( 'wp_resource_hints', 'infometry_ct_font_resource_hints', 10, 2 );
