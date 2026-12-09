<?php
/**
 * Mega menu: a modern dropdown design for the theme's main menu.
 *
 * Nothing about how the menu is managed changes. Items, order, nesting and links still come from
 * Appearance → Menus (the menu in the theme's main location). This file only reads that menu and
 * prints a richer dropdown for each top-level item; assets/js/mega-menu.js attaches the dropdowns
 * to the theme header on desktop (1240px and up, where the theme shows its desktop menu) and hides
 * the theme's plain sub-menus there. Mobile keeps the theme menu. If the script does not run, the
 * theme menu works exactly as before.
 *
 * Per item, the dropdown uses:
 *  - the menu item's Description field (Appearance → Menus → Screen Options → Description) as its
 *    short line; when it is empty a built-in line for known pages is used, else nothing;
 *  - an icon or logo picked from the link (product logos for known pages, otherwise a line icon).
 *
 * Enabled on the Cloudways staging host and on www.infometry.net; filter `infometry_ct_megamenu_enabled` to change that.
 *
 * @package Infometry_Custom_Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Whether the mega menu runs on this request. */
function infometry_ct_megamenu_enabled() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( preg_replace( '/:\d+$/', '', sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) ) : '';
	$on   = in_array( $host, array( 'infometry.net', 'www.infometry.net' ), true )
		|| ( function_exists( 'infometry_ct_is_cloudways_staging_host' ) && infometry_ct_is_cloudways_staging_host() );
	return (bool) apply_filters( 'infometry_ct_megamenu_enabled', $on && ! is_admin() );
}

/** The nav menu the theme shows in its main location, as a tree of items. */
function infometry_ct_megamenu_tree() {
	$locations = get_nav_menu_locations();
	$menu_id   = 0;
	foreach ( array( 'main-menu', 'primary', 'main' ) as $loc ) {
		if ( ! empty( $locations[ $loc ] ) ) {
			$menu_id = (int) $locations[ $loc ];
			break;
		}
	}
	if ( ! $menu_id ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! $items ) {
		return array();
	}
	$by_parent = array();
	foreach ( $items as $item ) {
		$by_parent[ (int) $item->menu_item_parent ][] = $item;
	}
	$build = function ( $parent ) use ( &$build, $by_parent ) {
		$out = array();
		foreach ( isset( $by_parent[ $parent ] ) ? $by_parent[ $parent ] : array() as $item ) {
			$out[] = array(
				'id'       => (int) $item->ID,
				'title'    => $item->title,
				'url'      => $item->url,
				'desc'     => trim( (string) $item->description ),
				'target'   => $item->target,
				'children' => $build( (int) $item->ID ),
			);
		}
		return $out;
	};
	return $build( 0 );
}

/** The path of a menu link, used to pick icons and default lines. */
function infometry_ct_megamenu_path( $url ) {
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	return '/' . trim( $path, '/' ) . '/';
}

/**
 * Icon for a menu link: an image under assets/images ("img:…") or a line icon from the
 * menu sprite ("ic:…"). Matched on the link path, then on words in the title.
 */
function infometry_ct_megamenu_icon( $url, $title ) {
	$path = infometry_ct_megamenu_path( $url );
	$map  = array(
		// Blog categories: a logo for every topic (brand logo, or a logo-style mark for general topics).
		'/category/blog/idmc-connector'      => 'img:informatica-product-mark.png',
		'/category/blog/powercenter'         => 'img:informatica-mark.png',
		'/category/blog/salesforce'          => 'img:google-sheets/eco-salesforce.png',
		'/category/blog/tableau'             => 'img:google-sheets/eco-tableau.svg',
		'/category/blog/power-bi'            => 'img:menu/power-bi.svg',
		'/category/blog/analytics-solutions' => 'img:menu/topic-analytics.svg',
		'/category/blog/cloud-data-integration' => 'img:menu/topic-integration.svg',
		'/category/blog/accelerators'        => 'img:menu/topic-accelerators.svg',
		'/category/blog/mdm'                 => 'img:menu/topic-mdm.svg',
		'infofiscus-conversa'          => 'img:infofiscus-conversa-mark.png',
		'informatica-connectors'       => 'img:informatica-product-mark.png',
		'google-cloud-connectors'      => 'ic:cloud',
		'google-drive-connector'       => 'img:google-connectors/google-drive.png',
		'google-sheets-connector'      => 'img:google-connectors/google-sheets.png',
		'google-ads-connector'         => 'img:google-connectors/google-ads.png',
		'google-pub-sub'               => 'img:google-connectors/google-pubsub.png',
		'google-bigtable-connector'    => 'img:google-connectors/google-bigtable.png',
		'global-cloud-connector'       => 'ic:globe',
		'adaptive-insight'             => 'img:google-sheets/eco-adaptive.png',
		'hubspot'                      => 'img:google-sheets/eco-hubspot.png',
		'snowflake-native-apps'        => 'img:snowflake-product-mark.png',
		'netsuite-to-snowflake'        => 'img:google-sheets/eco-netsuite.png',
		'marketo'                      => 'img:menu/marketo-mark.svg',
		'sales-analytics'              => 'ic:chart',
		'finance-analytics'            => 'ic:coin',
		'prebuilt-finance'             => 'ic:coin',
		'prebuilt-sales'               => 'ic:chart',
		'supply-chain'                 => 'ic:box',
		'pre-built-analytics'          => 'ic:layers',
		'accelerators'                 => 'ic:rocket',
		'metadata-discovery'           => 'ic:search',
		'testing-automation'           => 'ic:check',
		'ddl-automation'               => 'ic:code',
		'databricks'                   => 'img:databricks-mark.png',
		'snowflake'                    => 'img:snowflake-product-mark.png',
		'dbt-migration'                => 'img:dbt-mark.png',
		'pc-to-cloud'                  => 'img:informatica-product-mark.png',
		'goanywhere'                   => 'ic:send',
		'data-warehouse'               => 'ic:db',
		'cloud-data-orchestration'     => 'ic:sync',
		'data-quality'                 => 'ic:check',
		'metadata-management'          => 'ic:tag',
		'master-data'                  => 'ic:layers',
		'advanced-analytics'           => 'ic:chart',
		'oem-strategy'                 => 'ic:box',
		'enterprise-performance'       => 'ic:target',
		'data-strategy'                => 'ic:target',
		'business-intelligence'        => 'img:google-sheets/eco-tableau.svg',
		'mulesoft'                     => 'img:mulesoft-mark.png',
		'matillion'                    => 'img:matillion-mark.png',
		'/resources/blog/'             => 'ic:pen',
		'/category/'                   => 'ic:tag',
		'case-studies'                 => 'ic:star',
		'whitepapers'                  => 'ic:file',
		'gallery'                      => 'ic:image',
		'webinar'                      => 'ic:calendar',
		'press-releases'               => 'ic:megaphone',
		'hi-tech'                      => 'ic:chip',
		'retail'                       => 'ic:cart',
		'/finance/'                    => 'ic:coin',
		'manufacturing'                => 'ic:box',
		'solar'                        => 'ic:sun',
		'healthcare'                   => 'ic:heart',
		'customers-partners'           => 'ic:users',
		'careers'                      => 'ic:rocket',
		'life-at-infometry'            => 'ic:star',
		'infometry-cares'              => 'ic:heart',
		'testimonials'                 => 'ic:chat',
		'contact-us'                   => 'ic:chat',
	);
	$roots = array( '/product/' => 'ic:layers', '/company/' => 'ic:users', '/resources/' => 'ic:file' );
	if ( isset( $roots[ $path ] ) ) {
		return $roots[ $path ];
	}
	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $path, $needle ) ) {
			return $icon;
		}
	}
	$t = strtolower( $title );
	foreach ( array( 'data' => 'ic:db', 'analytic' => 'ic:chart', 'cloud' => 'ic:cloud', 'migration' => 'ic:sync' ) as $word => $icon ) {
		if ( false !== strpos( $t, $word ) ) {
			return $icon;
		}
	}
	return 'ic:arrow';
}

/** Built-in short line for well-known pages, used only when the menu item has no Description. */
function infometry_ct_megamenu_default_desc( $url ) {
	$path  = infometry_ct_megamenu_path( $url );
	if ( false !== strpos( $path, '/category/' ) ) {
		return '';
	}
	$roots = array(
		'/product/'   => 'Connectors, native apps and accelerators for your data stack.',
		'/resources/' => 'Blogs, case studies, whitepapers and events.',
		'/company/'   => 'The people and partners behind Infometry.',
	);
	if ( isset( $roots[ $path ] ) ) {
		return $roots[ $path ];
	}
	$lines = array(
		'infofiscus-conversa'                               => 'Trusted decision intelligence through natural language.',
		'/product/informatica-connectors/'                  => '100% Informatica Certified connectors for IDMC.',
		'google-cloud-connectors'                           => 'Drive, Sheets, Ads, Pub/Sub and BigTable for IDMC.',
		'google-drive-connector'                            => 'Automate file transfers with IDMC.',
		'google-sheets-connector'                           => 'Spreadsheets as a governed data source.',
		'google-ads-connector'                              => 'Campaign and ad spend reports in your warehouse.',
		'google-pub-sub'                                    => 'Publish and pull event messages.',
		'google-bigtable-connector'                         => 'Read, insert and delete wide-column data.',
		'global-cloud-connector'                            => 'Certified connectors for SaaS applications.',
		'snowflake-native-apps'                             => 'No-code native applications inside Snowflake.',
		'netsuite-to-snowflake'                             => 'Replicate NetSuite into Snowflake, API or ODBC.',
		'marketo-to-snowflake'                              => 'Sync Marketo objects into Snowflake.',
		'sales-analytics-native-app'                        => 'Pipeline, forecast, MQL and SQL insights.',
		'finance-analytics-native-app'                      => 'FP&A dashboards with Agentic AI.',
		'pre-built-analytics-apps'                          => 'Ready-made analytics for IDMC and Matillion.',
		'prebuilt-finance-analytics' => 'Finance KPIs and dashboards, ready to deploy.',
		'prebuilt-sales-marketing' => 'Pipeline, campaign and revenue analytics.',
		'prebuilt-supply-chain' => 'Inventory, orders and logistics insights.',
		'prebuilt-marketo' => 'Replicate Marketo data into your warehouse.',
		'metadata-discovery' => 'Scan and catalogue legacy ETL metadata.',
		'cloud-data-warehouse-testing' => 'Automate data validation for migrations.',
		'ddl-automation' => 'Generate Snowflake DDL automatically.',
		'adaptive-insight' => 'Planning data in and out of Adaptive.',
		'hubspot-connector' => 'CRM and marketing data for IDMC.',
		'snowflake-to-databricks' => 'Move workloads from Snowflake to Databricks.',
		'databricks-strategy' => 'Lakehouse roadmap and delivery.',
		'dbt-migration' => 'Modernize transformations with dbt.',
		'pc-to-cloud' => 'PowerCenter to IDMC, faster and safer.',
		'goanywhere' => 'Secure, automated file transfer.',
		'cloud-data-orchestration' => 'Schedule and monitor data pipelines.',
		'data-quality' => 'Clean, validate and enrich your data.',
		'metadata-management' => 'Lineage and governance across systems.',
		'master-data' => 'One trusted view of customers and products.',
		'oem-strategy' => 'Embed analytics in your product.',
		'advanced-analytics' => 'Forecasting, ML and deeper insight.',
		'enterprise-performance' => 'Planning, budgeting and consolidation.',
		'data-strategy' => 'Roadmaps and modern data architecture.',
		'business-intelligence' => 'Dashboards people actually use.',
		'mulesoft' => 'API-led integration with MuleSoft.',
		'matillion' => 'Cloud ELT pipelines with Matillion.',
		'/data-warehouse/' => 'Cloud data warehouses, built right.',
		'hi-tech' => 'Analytics for semiconductor and tech leaders.',
		'retail' => 'Customer, inventory and sales analytics.',
		'/finance/' => 'Close faster with trusted financial data.',
		'manufacturing' => 'Visibility across plants and supply chain.',
		'solar' => 'Data platforms for energy and solar.',
		'healthcare' => 'Secure, compliant healthcare analytics.',
		'life-at-infometry' => 'Our culture and team.',
		'infometry-cares' => 'Giving back to our communities.',
		'testimonials' => 'What our customers say.',
		'gallery' => 'Moments from events and teams.',
		'accelerators-for-data-warehouse'                   => 'Tools that speed up warehouse migration.',
		'databricks-solutions'                              => 'Strategy, implementation and migration.',
		'snowflake-solutions'                               => 'Modern data cloud consulting.',
		'/resources/blog/'                                  => 'Ideas and how-tos from our data team.',
		'case-studies'                                      => 'How enterprises use Infometry.',
		'whitepapers'                                       => 'In-depth guides and research.',
		'press-releases'                                    => 'Infometry news and announcements.',
		'webinar'                                           => 'Live sessions and recordings.',
		'customers-partners'                                => 'Who we work with.',
		'careers'                                           => 'Build the future of data with us.',
	);
	foreach ( $lines as $needle => $line ) {
		if ( false !== strpos( $path, $needle ) ) {
			return $line;
		}
	}
	return '';
}

/** One icon tile. */
function infometry_ct_megamenu_icon_html( $item ) {
	$icon = infometry_ct_megamenu_icon( $item['url'], $item['title'] );
	if ( 0 === strpos( $icon, 'img:' ) ) {
		$file = substr( $icon, 4 );
		// Every tile is blue, so use the white version of the logo when there is one.
		$white = 'menu/white/' . basename( $file );
		if ( is_readable( INFOMETRY_CT_PATH . 'assets/images/' . $white ) ) {
			return '<span class="imm-ic is-white"><img src="' . esc_url( INFOMETRY_CT_URL . 'assets/images/' . $white ) . '" alt="" loading="lazy" decoding="async"></span>';
		}
		return '<span class="imm-ic"><img src="' . esc_url( INFOMETRY_CT_URL . 'assets/images/' . $file ) . '" alt="" loading="lazy" decoding="async"></span>';
	}
	return '<span class="imm-ic is-line"><svg aria-hidden="true"><use href="#imm-' . esc_attr( substr( $icon, 3 ) ) . '"/></svg></span>';
}

/** Link attributes for an item. */
function infometry_ct_megamenu_attrs( $item ) {
	$attrs = ' href="' . esc_url( $item['url'] ) . '"';
	if ( '_blank' === $item['target'] ) {
		$attrs .= ' target="_blank" rel="noopener"';
	}
	return $attrs;
}

/** Description for an item: the menu's own, else a built-in one. */
function infometry_ct_megamenu_desc( $item ) {
	return '' !== $item['desc'] ? $item['desc'] : infometry_ct_megamenu_default_desc( $item['url'] );
}

/** A row link: icon, title, short line. */
function infometry_ct_megamenu_row( $item, $class = 'imm-row' ) {
	$desc = infometry_ct_megamenu_desc( $item );
	return '<a class="' . esc_attr( $class ) . '"' . infometry_ct_megamenu_attrs( $item ) . '>'
		. infometry_ct_megamenu_icon_html( $item )
		. '<span class="imm-tx"><b>' . esc_html( $item['title'] ) . '</b>' . ( $desc ? '<small>' . esc_html( $desc ) . '</small>' : '' ) . '</span><svg class="imm-go" aria-hidden="true"><use href="#imm-arrow"/></svg></a>';
}

/** A plain link with a small icon (used inside group columns). */
function infometry_ct_megamenu_link( $item ) {
	return infometry_ct_megamenu_row( $item, 'imm-link' );
}

/** Title-case a menu label typed in capitals (PRODUCTS → Products) for headings inside the panel. */
function infometry_ct_megamenu_label( $title ) {
	return ( strtoupper( $title ) === $title && strlen( $title ) > 3 ) ? ucwords( strtolower( $title ) ) : $title;
}

/**
 * Spotlight card shown beside a section: an animated visual, short points and a link.
 * Picked from the section link; sections without a match get a generic card.
 */
function infometry_ct_megamenu_spot( $item ) {
	$path  = infometry_ct_megamenu_path( $item['url'] );
	$img   = INFOMETRY_CT_URL . 'assets/images/';
	$cards = array(
		'infofiscus-conversa'     => array( 'chat', 'is-violet', 'Ask your data anything', array( 'Ask in natural language', 'Instant business insights', 'Enterprise-grade security', 'Actionable recommendations' ), 'Explore Conversa' ),
		'informatica-connectors'  => array( 'flow', 'is-blue', '100% Informatica Certified', array( 'Native IDMC connectors', 'No-code setup', 'Unlimited usage per OrgID' ), 'See all connectors' ),
		'google-cloud-connectors' => array( 'flow', 'is-blue', 'Google Cloud, inside IDMC', array( 'Drive, Sheets, Ads, Pub/Sub, BigTable', 'Batch and real-time' ), 'Explore Google connectors' ),
		'snowflake-native-apps'   => array( 'snow', 'is-sky', 'Runs inside Snowflake', array( 'No-code native apps', 'Near real-time sync', 'Data never leaves Snowflake' ), 'Explore native apps' ),
		'pre-built-analytics'     => array( 'bars', 'is-green', 'Analytics, ready on day one', array( 'Pre-built models and KPIs', 'For IDMC and Matillion', 'Finance, sales, supply chain' ), 'Explore pre-built apps' ),
		'accelerators'            => array( 'rocket', 'is-orange', 'Migrate faster', array( 'Metadata discovery', 'Automated testing', 'DDL generation' ), 'Explore accelerators' ),
		'databricks'              => array( 'lake', 'is-blue', 'Lakehouse, done right', array( 'Unified data governance', 'Unified query engine', 'Big data security' ), 'Explore Databricks' ),
		'snowflake-solutions'     => array( 'migrate', 'is-blue', 'Snowflake migration & intelligence', array( 'Automated, governed migration', 'Agentic AI use cases', 'Migration accelerators' ), 'Explore Snowflake' ),
		'dbt-migration'           => array( 'dag', 'is-blue', 'dbt, fast and reliable', array( 'CI/CD and testing', 'Built-in lineage', 'GitOps collaboration' ), 'Explore dbt migration' ),
		'pc-to-cloud'             => array( 'pc', 'is-blue', 'PowerCenter to IDMC', array( '5x cloud adaptability', '70% increase in ROI', '24×7 application support' ), 'Plan your migration' ),
		'goanywhere'              => array( 'mft', 'is-blue', 'Secure file transfers', array( 'Encrypted transfers', 'Workflow automation', 'Centralized control' ), 'Explore GoAnywhere' ),
		'/data-warehouse/'        => array( 'checks', 'is-blue', 'One trusted data platform', array( 'Warehouse and orchestration', 'Quality and enrichment', 'Metadata and MDM' ), 'Explore data management' ),
		'advanced-analytics'      => array( 'forecast', 'is-blue', 'Predictive intelligence', array( 'Forecasting and ML', 'OEM analytics strategy', 'EPM planning' ), 'Explore analytics' ),
		'data-strategy'           => array( 'blueprint', 'is-blue', 'Future-ready data strategy', array( 'Agile data strategy', 'Data catalog', 'Platform health checks' ), 'Explore data strategy' ),
		'business-intelligence'   => array( 'dash', 'is-blue', 'BI people actually use', array( '100+ successful BI projects', 'Self-service BI', '80% greater transparency' ), 'Explore BI' ),
		'mulesoft'                => array( 'api', 'is-blue', 'API-led connectivity', array( '200+ data integrations', '40% less dev time', 'B2B, EDI and ESB' ), 'Explore MuleSoft' ),
		'matillion'               => array( 'elt', 'is-blue', 'ELT at cloud speed', array( 'Matillion Data Loader', 'Matillion ETL', 'Single source of truth' ), 'Explore Matillion' ),
		'case-studies'            => array( 'case', 'is-blue', 'Real results, real customers', array( 'Financial data platform on Snowflake', 'Cloud integration with MuleSoft', 'Warehouse migration to Snowflake' ), 'Read case studies' ),
		'whitepapers'             => array( 'paper', 'is-blue', 'Deep-dive guides', array( 'Scalable lakehouse for finance', 'Modern transformation with dbt', 'dbt_utils package guide' ), 'Read whitepapers' ),
		'gallery'                 => array( 'video', 'is-blue', 'Webinars and product videos', array( 'Apache Iceberg and Delta Lake', 'Snowflake data sharing', 'AI agents on MuleSoft' ), 'Watch now' ),
		'webinar'                 => array( 'event', 'is-blue', 'Live webinars with our experts', array( 'AI-powered analytics and BI', 'What you will learn, step by step', 'Live Q&A with the team' ), 'Reserve your spot' ),
		'press-releases'          => array( 'news', 'is-blue', 'Infometry in the news', array( 'Product launches', 'Awards and recognition', 'Company announcements' ), 'Read press releases' ),
		'/resources/blog/'        => array( 'book', 'is-violet', 'Learn from our data team', array( 'How-tos and deep dives', 'Snowflake, IDMC, Databricks' ), 'Read the blog' ),
	);
	$c = null;
	foreach ( $cards as $needle => $card ) {
		if ( false !== strpos( $path, $needle ) ) {
			$c = $card;
			break;
		}
	}
	if ( ! $c ) {
		// Top-level panels without a link (Industry, Company) are matched by their label.
		$by_label = array(
			'industry' => array( 'ind', 'is-blue', 'Built for your industry', array( 'Hi-tech, retail and finance', 'Manufacturing and supply chain', 'Solar, energy and healthcare' ), 'Talk to an expert' ),
			'company'  => array( 'team', 'is-blue', 'The people behind Infometry', array( 'Customers and partners', 'Life@Infometry and careers', 'Infometry Cares' ), 'Talk to an expert' ),
		);
		$key = strtolower( trim( $item['title'] ) );
		if ( isset( $by_label[ $key ] ) ) {
			$c = $by_label[ $key ];
			if ( ! $item['url'] || '#' === $item['url'] ) {
				$item['url'] = home_url( '/contact-us/' );
			}
		}
	}
	if ( ! $c ) {
		$c = array( 'spark', 'is-blue', infometry_ct_megamenu_label( $item['title'] ), array(), 'Explore' );
		$d = infometry_ct_megamenu_desc( $item );
		if ( $d ) {
			$c[3] = array( $d );
		}
	}
	$im = function ( $f ) use ( $img ) {
		return '<img src="' . esc_url( $img . $f ) . '" alt="" loading="lazy">';
	};
	switch ( $c[0] ) {
		case 'chat':
			$viz = '<div class="imm-v-chat"><p class="is-q">Why is Q3 revenue below plan?</p><p class="is-a"><span class="imm-dots"><i></i><i></i><i></i></span><span class="imm-ans">NA demand down 8%, longer deal cycles.<em><i style="--h:70%"></i><i style="--h:52%"></i><i style="--h:38%"></i></em></span></p></div>';
			break;
		case 'flow':
			$viz = '<div class="imm-v-flow"><span class="is-src">' . $im( 'google-connectors/google-drive.png' ) . $im( 'google-connectors/google-sheets.png' ) . $im( 'google-connectors/google-ads.png' ) . '</span><em><b></b></em><span class="is-hub">' . $im( 'informatica-product-mark.png' ) . '</span><em><b></b></em><span>' . $im( 'google-sheets/eco-snowflake.png' ) . '</span><small>Source → IDMC → Target</small></div>';
			break;
		case 'snow':
			$viz = '<div class="imm-v-snow"><span class="imm-v-core">' . $im( 'snowflake-product-mark.png' ) . '</span><i style="--a:0deg">' . $im( 'google-sheets/eco-netsuite.png' ) . '</i><i style="--a:120deg">' . $im( 'google-sheets/eco-salesforce.png' ) . '</i><i style="--a:240deg">' . $im( 'google-sheets/eco-workday.png' ) . '</i></div>';
			break;
		case 'bars':
			$viz = '<div class="imm-v-bars"><i style="--h:38%"></i><i style="--h:56%"></i><i style="--h:44%"></i><i style="--h:72%"></i><i style="--h:64%"></i><i style="--h:90%"></i><b class="imm-kpi">+18% QoQ</b></div>';
			break;
		case 'rocket':
			$viz = '<div class="imm-v-rocket"><b>Migration progress</b><span><i></i></span><ul><li>Discover</li><li>Convert</li><li>Test</li><li>Go live</li></ul><small class="imm-rk-n"><s>Legacy ETL</s> → Snowflake</small></div>';
			break;
		case 'lake':
			$viz = '<div class="imm-v-lake"><b>' . $im( 'databricks-mark.png' ) . 'Lakehouse</b><p style="--d:0s"><span>Bronze</span><i></i></p><p style="--d:.7s"><span>Silver</span><i></i></p><p style="--d:1.4s"><span>Gold</span><i></i></p></div>';
			break;
		case 'migrate':
			$viz = '<div class="imm-v-flow is-mig"><span class="is-old"><svg aria-hidden="true"><use href="#imm-db"/></svg></span><em><b></b></em><span class="is-hub">' . $im( 'snowflake-product-mark.png' ) . '</span><em><b></b></em><span class="is-ai"><svg aria-hidden="true"><use href="#imm-chip"/></svg></span><small>Legacy → Snowflake → AI</small></div>';
			break;
		case 'dag':
			$viz = '<div class="imm-v-dag"><p><i>src</i><em></em><i>stg</i><em></em><i>int</i><em></em><i>mart</i></p><small>' . $im( 'dbt-mark.png' ) . 'dbt build · tests passed</small></div>';
			break;
		case 'pc':
			$viz = '<div class="imm-v-rocket"><b>PowerCenter → IDMC</b><span><i></i></span><ul><li>Assess</li><li>Plan</li><li>Migrate</li><li>Support</li></ul></div>';
			break;
		case 'elt':
			$viz = '<div class="imm-v-rocket"><b>Matillion ELT pipeline</b><span><i></i></span><ul><li>Extract</li><li>Load</li><li>Transform</li><li>Serve</li></ul></div>';
			break;
		case 'mft':
			$viz = '<div class="imm-v-mft"><span><svg aria-hidden="true"><use href="#imm-db"/></svg><small>Server</small></span><em><b><svg aria-hidden="true"><use href="#imm-file"/></svg></b></em><span><svg aria-hidden="true"><use href="#imm-cloud"/></svg><small>Partner</small></span><p>Encrypted · audited · automated</p></div>';
			break;
		case 'checks':
			$viz = '<ul class="imm-v-checks"><li>Data warehouse</li><li>Orchestration</li><li>Data quality</li><li>Master data</li></ul>';
			break;
		case 'forecast':
			$viz = '<div class="imm-v-fc"><svg viewBox="0 0 200 80" aria-hidden="true"><path class="is-band" d="M120 34 L200 8 L200 40 L120 46 Z"/><path class="is-act" d="M0 66 L30 58 L60 62 L90 44 L120 40"/><path class="is-fc" d="M120 40 L160 26 L200 20"/><circle cx="120" cy="40" r="4"/></svg><small>Actual</small><small class="is-r">Forecast</small></div>';
			break;
		case 'blueprint':
			$viz = '<div class="imm-v-bp"><span>Sources</span><em></em><span class="is-m">Platform</span><em></em><span>Insights</span></div>';
			break;
		case 'dash':
			$viz = '<div class="imm-v-dash"><p><b>KPI</b><i style="--w:72%"></i></p><p><b>KPI</b><i style="--w:54%"></i></p><span class="imm-donut"></span><div class="imm-v-bars is-mini"><i style="--h:40%"></i><i style="--h:70%"></i><i style="--h:55%"></i><i style="--h:90%"></i></div></div>';
			break;
		case 'api':
			$viz = '<div class="imm-v-api"><i class="imm-api-dot"></i><p>Experience APIs</p><p>Process APIs</p><p>System APIs</p></div>';
			break;
		case 'ind':
			$viz = '<div class="imm-v-ind">';
			foreach ( array( 'chip', 'cart', 'coin', 'box', 'sun', 'heart' ) as $n => $ic ) {
				$viz .= '<i style="--d:' . ( $n * 0.5 ) . 's"><svg aria-hidden="true"><use href="#imm-' . $ic . '"/></svg></i>';
			}
			$viz .= '</div>';
			break;
		case 'team':
			$viz = '<div class="imm-v-team"><p><i></i><i></i><i></i><i></i><b>+</b></p><small><svg aria-hidden="true"><use href="#imm-heart"/></svg>One team, many partners</small></div>';
			break;
		case 'case':
			$viz = '<div class="imm-v-tick"><b>Customer story</b><div><ul><li>FDP 2.0 on Snowflake</li><li>MuleSoft cloud integration</li><li>Warehouse → Snowflake</li><li>FDP 2.0 on Snowflake</li></ul></div><span class="imm-tick-res"><i></i>Modernized</span></div>';
			break;
		case 'paper':
			$viz = '<div class="imm-v-paper"><span class="is-back"></span><span><em>Whitepaper</em><i style="--w:90%"></i><i style="--w:70%"></i><i style="--w:82%"></i><i style="--w:55%"></i></span></div>';
			break;
		case 'video':
			$viz = '<div class="imm-v-video"><p><i></i><i></i><i></i><i></i><i></i><i></i></p><b><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></b></div>';
			break;
		case 'event':
			$viz = '<div class="imm-v-event"><span class="imm-cal"><em>Webinar</em><b><svg aria-hidden="true"><use href="#imm-calendar"/></svg></b></span><p><span class="imm-live"><i></i>Live</span><small>AI-powered analytics</small></p></div>';
			break;
		case 'news':
			$viz = '<div class="imm-v-tick is-news"><b><svg aria-hidden="true"><use href="#imm-megaphone"/></svg>Latest news</b><div><ul><li>Launches INFOFISCUS Conversa</li><li>Snowflake Native Apps suite</li><li>Promising Companies in India 2026</li><li>Launches INFOFISCUS Conversa</li></ul></div></div>';
			break;
		case 'book':
			$viz = '<div class="imm-v-book"><span></span><span></span><span></span></div>';
			break;
		default:
			$viz = '<div class="imm-v-spark"><svg aria-hidden="true"><use href="#imm-spark"/></svg></div>';
	}
	$html  = '<aside class="imm-spot ' . esc_attr( $c[1] ) . '"><div class="imm-spot-viz" aria-hidden="true">' . $viz . '</div>';
	$html .= '<b class="imm-spot-t">' . esc_html( $c[2] ) . '</b>';
	if ( $c[3] ) {
		$html .= '<ul class="imm-spot-pts">';
		foreach ( $c[3] as $pt ) {
			$html .= '<li>' . esc_html( $pt ) . '</li>';
		}
		$html .= '</ul>';
	}
	if ( $item['url'] && '#' !== $item['url'] ) {
		$html .= '<a class="imm-spot-btn"' . infometry_ct_megamenu_attrs( $item ) . '>' . esc_html( $c[4] ) . ' <svg aria-hidden="true"><use href="#imm-arrow"/></svg></a>';
	}
	return $html . '</aside>';
}


/** Feature tiles under a single-item section (e.g. INFOFISCUS Conversa), so the pane is not empty. */
function infometry_ct_megamenu_solo_feats( $item ) {
	$path = infometry_ct_megamenu_path( $item['url'] );
	// needle => [ stats [value, label], features [icon, title, text] ] — taken from each page's own content.
	$data = array(
		'infofiscus-conversa'   => array(
			array( array( 'Seconds', 'to an answer' ), array( 'No SQL', 'plain English' ), array( 'Governed', 'data only' ) ),
			array( array( 'chat', 'Ask in natural language', 'Plain-English questions, no SQL.', 'icp-workflow' ), array( 'chart', 'Instant business insights', 'Answers in seconds from governed data.', 'icp-capabilities' ), array( 'check', 'Enterprise-grade security', 'Role-based access and audit trails.', 'icp-comparison' ), array( 'target', 'Actionable recommendations', 'Next steps, not just numbers.', 'icp-use-cases' ) ),
		),
		'snowflake-solutions'   => array(
			array( array( 'End-to-end', 'migration' ), array( 'Agentic AI', 'use cases' ), array( 'Governed', 'models' ) ),
			array( array( 'rocket', 'Automated migration', 'Accelerators move code and data fast.' ), array( 'check', 'Governance built in', 'Lineage, policies and access from day one.' ), array( 'chip', 'Agentic AI use cases', 'AI agents on governed Snowflake data.' ), array( 'chart', 'Instant insights', 'Governed models for faster decisions.' ) ),
		),
		'dbt-migration'         => array(
			array( array( 'CI/CD', 'and testing' ), array( 'GitOps', 'collaboration' ), array( 'Lower', 'cloud cost' ) ),
			array( array( 'layers', 'Consolidated workflows', 'One modern transformation layer.' ), array( 'nodes', 'Built-in lineage', 'Governance and documentation included.' ), array( 'check', 'CI/CD and testing', 'Tests run on every change.' ), array( 'coin', 'Cost optimization', 'Cloud-native performance, less spend.' ) ),
		),
		'pc-to-cloud'           => array(
			array( array( '5x', 'cloud adaptability' ), array( '70%', 'increase in ROI' ), array( '24×7', 'support' ) ),
			array( array( 'search', 'Step 1 · Assess', 'Readiness check of your PowerCenter estate.' ), array( 'calendar', 'Step 2 · Plan', 'Scope, waves and timelines.' ), array( 'rocket', 'Step 3 · Migrate', 'Convert and validate in IDMC.' ), array( 'users', '24×7 application support', 'We stay with you after go-live.' ) ),
		),
		'goanywhere'            => array(
			array( array( 'Secure', 'file transfer' ), array( 'Automated', 'workflows' ), array( 'Central', 'control' ) ),
			array( array( 'check', 'Enhanced security', 'Encryption and full audit trails.' ), array( 'sync', 'Workflow automation', 'Schedule and trigger transfers.' ), array( 'layers', 'Centralized control', 'One console for every transfer.' ), array( 'cloud', 'Flexible deployment', 'On-premises, cloud or hybrid.' ) ),
		),
		'data-strategy'         => array(
			array( array( 'Agile', 'data strategy' ), array( 'Catalog', 'and governance' ), array( 'Health', 'checks' ) ),
			array( array( 'target', 'Agile data strategy', 'A roadmap tied to business goals.' ), array( 'db', 'Data warehouse development', 'Modern platforms, built right.' ), array( 'search', 'Data catalog', 'Find and trust every dataset.' ), array( 'check', 'Platform health checks', 'Spot risks before they cost you.' ) ),
		),
		'mulesoft'              => array(
			array( array( '200+', 'integrations' ), array( '40%', 'less dev time' ), array( '100%', 'project success' ) ),
			array( array( 'nodes', 'API strategy', 'Consulting for API-led design.' ), array( 'code', 'Implementation and development', 'Build and ship integrations fast.' ), array( 'layers', 'MuleSoft architecture', 'Reusable, scalable API layers.' ), array( 'send', 'B2B, EDI and ESB', 'Partner and legacy integration.' ) ),
		),
		'matillion'             => array(
			array( array( '82%', 'ease of integration' ), array( '88%', 'product capability' ), array( 'Faster', 'time to value' ) ),
			array( array( 'sync', 'Data integration', 'Load every source into the cloud.' ), array( 'code', 'Data transformation', 'ELT inside your cloud warehouse.' ), array( 'db', 'Matillion Data Loader', 'No-code loading at scale.' ), array( 'target', 'Data strategy', 'One single source of truth.' ) ),
		),
	);
	foreach ( $data as $needle => $d ) {
		if ( false === strpos( $path, $needle ) ) {
			continue;
		}
		$html = '<div class="imm-feats">';
		foreach ( $d[1] as $i => $f ) {
			// Each card opens its page; where the page has a matching section, it lands on that section.
			$href  = strtok( $item['url'], '#' ) . ( empty( $f[3] ) ? '' : '#' . $f[3] );
			$html .= '<a class="imm-feat" href="' . esc_url( $href ) . '" style="--i:' . (int) $i . '"><span class="imm-ic is-line"><svg aria-hidden="true"><use href="#imm-' . esc_attr( $f[0] ) . '"/></svg></span><b>' . esc_html( $f[1] ) . '</b><small>' . esc_html( $f[2] ) . '</small><i class="imm-feat-go" aria-hidden="true">→</i></a>';
		}
		return $html . '</div>';
	}
	return '';
}

/** Stats shown inside the solo banner (same data source as the features). */
function infometry_ct_megamenu_solo_stats( $item ) {
	$path  = infometry_ct_megamenu_path( $item['url'] );
	$stats = array(
		'infofiscus-conversa' => array( array( 'Seconds', 'to an answer' ), array( 'No SQL', 'plain English' ), array( 'Governed', 'data only' ) ),
		'snowflake-solutions' => array( array( 'End-to-end', 'migration' ), array( 'Agentic AI', 'use cases' ), array( 'Governed', 'models' ) ),
		'dbt-migration'       => array( array( 'CI/CD', 'and testing' ), array( 'GitOps', 'collaboration' ), array( 'Lower', 'cloud cost' ) ),
		'pc-to-cloud'         => array( array( '5x', 'cloud adaptability' ), array( '70%', 'increase in ROI' ), array( '24×7', 'support' ) ),
		'goanywhere'          => array( array( 'Secure', 'file transfer' ), array( 'Automated', 'workflows' ), array( 'Central', 'control' ) ),
		'data-strategy'       => array( array( 'Agile', 'data strategy' ), array( 'Catalog', 'and governance' ), array( 'Health', 'checks' ) ),
		'mulesoft'            => array( array( '200+', 'integrations' ), array( '40%', 'less dev time' ), array( '100%', 'project success' ) ),
		'matillion'           => array( array( '82%', 'ease of integration' ), array( '88%', 'product capability' ), array( 'Faster', 'time to value' ) ),
	);
	foreach ( $stats as $needle => $list ) {
		if ( false !== strpos( $path, $needle ) ) {
			$html = '<span class="imm-stats">';
			foreach ( $list as $st ) {
				$html .= '<span><b>' . esc_html( $st[0] ) . '</b><small>' . esc_html( $st[1] ) . '</small></span>';
			}
			return $html . '</span>';
		}
	}
	return '';
}

/** The dropdown for one top-level item. */
function infometry_ct_megamenu_panel( $top ) {
	$kids = $top['children'];
	$deep = false;
	foreach ( $kids as $kid ) {
		if ( $kid['children'] ) {
			$deep = true;
			break;
		}
	}
	$label = infometry_ct_megamenu_label( $top['title'] );
	ob_start();
	?>
	<div class="imm-panel<?php echo $deep ? ' is-tabs' : ' is-grid'; ?><?php echo count( $kids ) > 7 ? ' is-long' : ''; ?>" data-imm-panel="<?php echo (int) $top['id']; ?>" role="region" aria-label="<?php echo esc_attr( $label ); ?>" hidden>
		<div class="imm-main">
			<?php if ( $deep ) : ?>
				<div class="imm-nav" role="tablist" aria-label="<?php echo esc_attr( $label ); ?>">
					<?php foreach ( $kids as $k => $kid ) : ?>
						<a class="imm-tab<?php echo 0 === $k ? ' is-on' : ''; ?>"<?php echo infometry_ct_megamenu_attrs( $kid ); // phpcs:ignore ?> data-imm-tab="<?php echo (int) $kid['id']; ?>">
							<?php echo infometry_ct_megamenu_icon_html( $kid ); // phpcs:ignore ?>
							<span class="imm-tab-t"><?php echo esc_html( infometry_ct_megamenu_label( $kid['title'] ) ); ?></span>
							<?php if ( $kid['children'] ) : ?><svg class="imm-chev" aria-hidden="true"><use href="#imm-chev"/></svg><?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
				<div class="imm-panes">
					<?php foreach ( $kids as $k => $kid ) : ?>
						<?php
						$groups = array();
						$plain  = array();
						foreach ( $kid['children'] as $g ) {
							if ( $g['children'] ) {
								$groups[] = $g;
							} else {
								$plain[] = $g;
							}
						}
						$d = infometry_ct_megamenu_desc( $kid );
						?>
						<div class="imm-pane<?php echo 0 === $k ? ' is-on' : ''; ?>" data-imm-pane="<?php echo (int) $kid['id']; ?>">
							<div class="imm-pane-body">
							<header class="imm-pane-head">
								<div><a class="imm-pane-t"<?php echo infometry_ct_megamenu_attrs( $kid ); // phpcs:ignore ?>><?php echo esc_html( infometry_ct_megamenu_label( $kid['title'] ) ); ?></a><?php echo $d ? '<p>' . esc_html( $d ) . '</p>' : ''; ?></div>
								<a class="imm-all"<?php echo infometry_ct_megamenu_attrs( $kid ); // phpcs:ignore ?>>View all <svg aria-hidden="true"><use href="#imm-arrow"/></svg></a>
							</header>
							<?php if ( $groups ) : ?>
								<div class="imm-cols">
									<?php foreach ( $groups as $g ) : ?>
										<div class="imm-col">
											<a class="imm-col-h"<?php echo infometry_ct_megamenu_attrs( $g ); // phpcs:ignore ?>><?php echo esc_html( $g['title'] ); ?><svg aria-hidden="true"><use href="#imm-arrow"/></svg></a>
											<?php foreach ( $g['children'] as $c ) : ?>
												<?php echo infometry_ct_megamenu_link( $c ); // phpcs:ignore ?>
											<?php endforeach; ?>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if ( $plain ) : ?>
								<div class="imm-list<?php echo count( $plain ) > 6 ? ' is-3' : ''; ?>">
									<?php foreach ( $plain as $g ) : ?>
										<?php echo infometry_ct_megamenu_row( $g ); // phpcs:ignore ?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if ( ! $kid['children'] ) : ?>
								<a class="imm-solo"<?php echo infometry_ct_megamenu_attrs( $kid ); // phpcs:ignore ?>>
									<?php echo infometry_ct_megamenu_icon_html( $kid ); // phpcs:ignore ?>
									<span class="imm-solo-tx"><b><?php echo esc_html( infometry_ct_megamenu_label( $kid['title'] ) ); ?></b><small><?php echo esc_html( infometry_ct_megamenu_desc( $kid ) ); ?></small><em>Explore <?php echo esc_html( infometry_ct_megamenu_label( $kid['title'] ) ); ?> <svg aria-hidden="true"><use href="#imm-arrow"/></svg></em></span>
									<?php echo infometry_ct_megamenu_solo_stats( $kid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
								<?php echo infometry_ct_megamenu_solo_feats( $kid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
							</div>
							<?php echo infometry_ct_megamenu_spot( $kid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while built. ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="imm-flat">
					<div class="imm-list">
						<?php foreach ( $kids as $kid ) : ?>
							<?php echo infometry_ct_megamenu_row( $kid ); // phpcs:ignore ?>
						<?php endforeach; ?>
					</div>
					<?php echo infometry_ct_megamenu_spot( $top ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
		<footer class="imm-foot">
			<?php if ( $top['url'] && '#' !== $top['url'] ) : ?>
				<a class="imm-foot-all"<?php echo infometry_ct_megamenu_attrs( $top ); // phpcs:ignore ?>>View all <?php echo esc_html( $label ); ?> <svg aria-hidden="true"><use href="#imm-arrow"/></svg></a>
			<?php else : ?>
				<span class="imm-foot-note"><?php echo esc_html( $label ); ?> at Infometry</span>
			<?php endif; ?>
			<a class="imm-foot-cta" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><svg aria-hidden="true"><use href="#imm-chat"/></svg>Talk to an expert</a>
		</footer>
	</div>
	<?php
	return ob_get_clean();
}

/** Print the dropdowns and their icons once, at the end of the page. */
function infometry_ct_megamenu_print() {
	if ( ! infometry_ct_megamenu_enabled() ) {
		return;
	}
	$tree = infometry_ct_megamenu_tree();
	if ( ! $tree ) {
		return;
	}
	echo '<div id="imm-root" class="imm-root" hidden>';
	?>
	<svg class="imm-sprite" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">
		<symbol id="imm-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
		<symbol id="imm-chev" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
		<symbol id="imm-spark" viewBox="0 0 24 24"><path d="M12 2c.6 4.6 2.4 6.4 7 7-4.6.6-6.4 2.4-7 7-.6-4.6-2.4-6.4-7-7 4.6-.6 6.4-2.4 7-7Z"/><path d="M19 15c.3 2 1 2.7 3 3-2 .3-2.7 1-3 3-.3-2-1-2.7-3-3 2-.3 2.7-1 3-3Z"/></symbol>
		<symbol id="imm-cloud" viewBox="0 0 24 24"><path d="M7 18a5 5 0 1 1 1-9.9A6 6 0 0 1 19.5 10 4 4 0 0 1 18 18H7Z"/></symbol>
		<symbol id="imm-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.6 3.8 5.6 3.8 9s-1.2 6.4-3.8 9c-2.6-2.6-3.8-5.6-3.8-9S9.4 5.6 12 3Z"/></symbol>
		<symbol id="imm-funnel" viewBox="0 0 24 24"><path d="M3 4h18l-7 8.5V20l-4-2v-5.5L3 4Z"/></symbol>
		<symbol id="imm-chart" viewBox="0 0 24 24"><path d="M4 20V4M4 20h16M8 16v-4M12 16V8M16 16v-6"/></symbol>
		<symbol id="imm-coin" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M14.8 9.2c-.5-.9-1.6-1.4-2.8-1.4-1.7 0-2.8.9-2.8 2.1 0 2.9 5.8 1.5 5.8 4.3 0 1.2-1.2 2.1-3 2.1-1.3 0-2.5-.6-3-1.6M12 6v1.8M12 16.3V18"/></symbol>
		<symbol id="imm-box" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></symbol>
		<symbol id="imm-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/></symbol>
		<symbol id="imm-rocket" viewBox="0 0 24 24"><path d="M14 4c3-1 6-1 6-1s0 3-1 6l-6 6-5-5 6-6Z"/><path d="m8 10-4 .5L3 13l4 1M14 16l-.5 4-2.5 1-1-4"/><circle cx="15" cy="9" r="1.5"/></symbol>
		<symbol id="imm-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></symbol>
		<symbol id="imm-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></symbol>
		<symbol id="imm-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5"/></symbol>
		<symbol id="imm-send" viewBox="0 0 24 24"><path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z"/></symbol>
		<symbol id="imm-db" viewBox="0 0 24 24"><ellipse cx="12" cy="5.5" rx="7.5" ry="2.8"/><path d="M4.5 5.5v13c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8v-13M4.5 12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8"/></symbol>
		<symbol id="imm-sync" viewBox="0 0 24 24"><path d="M4 9h13l-3.5-3.5M20 15H7l3.5 3.5"/></symbol>
		<symbol id="imm-tag" viewBox="0 0 24 24"><path d="M3 12V4h8l10 10-8 8L3 12Z"/><circle cx="7.5" cy="8" r="1.3"/></symbol>
		<symbol id="imm-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/></symbol>
		<symbol id="imm-nodes" viewBox="0 0 24 24"><circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="12" cy="18" r="2.5"/><path d="M8 7.5 10.8 16M16 7.5 13.2 16M8.5 6h7"/></symbol>
		<symbol id="imm-pen" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/></symbol>
		<symbol id="imm-star" viewBox="0 0 24 24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/></symbol>
		<symbol id="imm-file" viewBox="0 0 24 24"><path d="M6 3h8l4 4v14H6V3Z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></symbol>
		<symbol id="imm-image" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2.5"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/></symbol>
		<symbol id="imm-calendar" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></symbol>
		<symbol id="imm-megaphone" viewBox="0 0 24 24"><path d="M3 10v4h4l8 5V5L7 10H3Z"/><path d="M18 9a4 4 0 0 1 0 6"/></symbol>
		<symbol id="imm-chip" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></symbol>
		<symbol id="imm-cart" viewBox="0 0 24 24"><path d="M3 4h2.5l2.2 11h10.8L21 7H6.4"/><circle cx="9" cy="19.5" r="1.5"/><circle cx="17" cy="19.5" r="1.5"/></symbol>
		<symbol id="imm-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
		<symbol id="imm-heart" viewBox="0 0 24 24"><path d="M12 20s-7.5-4.6-9-9.5C2 7 4.5 4 7.6 4c1.9 0 3.4 1 4.4 2.5C13 5 14.5 4 16.4 4 19.5 4 22 7 21 10.5 19.5 15.4 12 20 12 20Z"/></symbol>
		<symbol id="imm-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/></symbol>
		<symbol id="imm-chat" viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4V5Z"/><path d="M8 10h.01M12 10h.01M16 10h.01"/></symbol>
	</svg>
	<?php
	foreach ( $tree as $top ) {
		if ( $top['children'] ) {
			echo infometry_ct_megamenu_panel( $top ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped while built.
		}
	}
	echo '</div>';
}
add_action( 'wp_footer', 'infometry_ct_megamenu_print', 5 );

/** Load the mega menu design and script. */
function infometry_ct_megamenu_assets() {
	if ( ! infometry_ct_megamenu_enabled() ) {
		return;
	}
	foreach ( array( 'css' => 'assets/css/mega-menu.css', 'js' => 'assets/js/mega-menu.js' ) as $type => $rel ) {
		$path    = INFOMETRY_CT_PATH . $rel;
		$version = is_readable( $path ) ? (string) filemtime( $path ) : INFOMETRY_CT_VERSION;
		if ( 'css' === $type ) {
			wp_enqueue_style( 'infometry-mega-menu', INFOMETRY_CT_URL . $rel, array(), $version );
		} else {
			wp_enqueue_script( 'infometry-mega-menu', INFOMETRY_CT_URL . $rel, array(), $version, true );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'infometry_ct_megamenu_assets', 30 );
