<?php
/**
 * Template Name: HubSpot Connector Product
 * Template Post Type: page, product
 *
 * Own design for the HubSpot Connector for Informatica: a live CRM deal pipeline syncing through IDMC to
 * Snowflake, an animated lead-score record and the supported-objects matrix. Shares only the connector base
 * (shell, buttons, FAQ, form, footer) and assets/css/global-connectors.css with the Adaptive Insights page.
 * Every heading and line of copy from the original page is kept.
 *
 * @package Infometry_Custom_Templates
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$marketplace_url = 'https://marketplace.informatica.com/listings/cloud/connectors/infometry-hubspot-connector.html';
$guide_url       = 'https://drive.google.com/file/d/18rP5Rt-uDtruhDLYW4K8w7-tvkmxDPyN/view?usp=sharing';
$video_id        = 'J933K8_tV5I';
$idmc            = 'informatica-product-mark.png';
$sf              = 'google-sheets/eco-snowflake.png';
$e               = 'google-sheets/eco-';

$pg = array(
	'faq'     => array(
		'intro' => 'Licensing, updates, support and security: what teams ask before they connect HubSpot to Informatica IDMC.',
		'help'  => 'Support is available 24/7 with local time-zone coverage.',
		'facts' => array( array( 'igs-key', 'License', 'Prod & Non-Prod · per OrgID' ), array( 'igs-chat', 'Support', '24/7 · 24-48 hour turnaround' ), array( 'igs-sync', 'Updates', 'Automatic and free with IICS releases' ), array( 'igs-shield', 'Security', 'Verified by Informatica · holds no data' ) ),
		'items' => array(
			array( 'What are the types of Licenses you offer?', 'We have two licensing Model, Prod and Non-Prod. Infometry connector annual subscription license is charged for a given OrgID. Customers will get un-limited usage of the connectors within an OrgID.' ),
			array( 'How Updates on the new features are released to the customer?', 'Infometry Connector team continue to add new features and support newer API releases for each product Infometry release cycles are synched with the Informatica Cloud platform and customers will get the updates automatically along with IICS release updates. All our new releases are auto-updated at the customer end and are free of charge.' ),
			array( 'Whom to contact for Implementation and License?', 'You can contact Infometry at <a href="mailto:info@infometry.net">info@infometry.net</a>' ),
			array( 'Is Infometry’s HubSpot Connector Certified by Informatica?', 'Yes, All our connector are 100% Certified by Informatica and also listed on <a href="' . $marketplace_url . '" target="_blank" rel="noopener">Informatica marketplace</a>.' ),
			array( 'How does your Customer Support work?', 'Our Support is available 24/7 and we provide local time-zone support to all our customers globally.' ),
			array( 'How Infometry charge for the connector?', 'All our connectors are charged based on the number of Prod and Non-Prod licenses subscribed by the customer and it’s completely independent of the number/size of the data/rows processed.' ),
			array( 'How soon business users can onboard and start using the connector?', 'In most cases, it is immediate.' ),
			array( 'What is the validity of the Infometry Connector license?', 'All our licenses are charged annually. And valid for 1 year' ),
			array( 'How Infometry offers Technical Support?', 'It’s available 24/7 with a turnaround time of 24-48 hours. You can contact Infometry at <a href="mailto:info@infometry.net">info@infometry.net</a>' ),
			array( 'How secure is my data?', 'All our Connectors and their updates are verified by Informatica before reaching out to the customer. Also, our connectors are activated by informatica and work in your IICS environment. Connectors do not hold any data. Our connector ensures highly secured data transfers.' ),
		),
	),
	'related' => array(
		array( '/product/adaptive-insight-connector/', 'connectors/adaptive-symbol.png', 'Adaptive Insights Connectors', 'Adaptive Insights Connector provides seamless connectivity between Adaptive Insights and various ERP systems like Salesforce, NetSuite, and Intacct.' ),
		array( '/product/google-sheets-connector/', 'google-connectors/google-sheets.png', 'Google Sheets Connector', 'Google Sheet Connector, built with Informatica’s native interface, supports all API operations, including read, write, update, delete, range, and search.' ),
	),
	'cta'     => array(
		'id'        => 'freetrial',
		'anchor2'   => 'freetrialform',
		'kicker'    => 'Free trial',
		'h2'        => 'Free Trial',
		'p'         => 'Start your 30-day trial of Infometry’s HubSpot Connector for Informatica Cloud (IDMC) and sync Contacts, Deals and Companies with Snowflake, NetSuite and other enterprise applications.',
		'checks'    => array( '100% Informatica Certified', 'Unlimited endpoints', 'Connectors hold no data', '24/7 local time-zone support' ),
		'next'      => array( array( 'Submit your request', 'Takes under a minute.' ), array( 'We activate your trial', 'A 30-day trial license for your IDMC org.' ), array( 'Start syncing', 'Use HubSpot objects in your mappings and tasks.' ) ),
		'form_id'   => 351429,
		'form_head' => 'Request Free Trial',
	),
);

require_once INFOMETRY_CT_PATH . 'templates/partials/connector-kit.php';

$img = INFOMETRY_CT_URL . 'assets/images/';
$pg_allowed = array(
	'a'      => array( 'href' => array(), 'target' => array(), 'rel' => array() ),
	'em'     => array(),
	'strong' => array(),
	'b'      => array(),
	'br'     => array(),
	'small'  => array(),
	'p'      => array(),
	'ul'     => array(),
	'li'     => array(),
	'h4'     => array(),
);
/** Print trusted page copy that may hold links or emphasis. */
$pg_html = function ( $html ) use ( $pg_allowed ) {
	echo wp_kses( $html, $pg_allowed );
};
/** Print a logo or icon from a spec: an image path under assets/images, or 'svg:<sprite id>'. */
$pgi = function ( $spec, $alt = '', $svg_class = '' ) use ( $img ) {
	if ( 0 === strpos( $spec, 'svg:' ) ) {
		printf( '<svg%s><use href="#%s"/></svg>', $svg_class ? ' class="' . esc_attr( $svg_class ) . '"' : '', esc_attr( substr( $spec, 4 ) ) );
	} else {
		infometry_ct_igs_img( $img . $spec, $alt );
	}
};
$pg_faq_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		function ( $faq ) {
			return array(
				'@type'          => 'Question',
				'name'           => $faq[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( '<', ' <', $faq[1] ) ) ) ) ),
			);
		},
		$pg['faq']['items']
	),
);
/** Free trial section with its WPForms form. */
$pg_cta = function ( $c ) use ( $pg_html ) {
	$tid = $c['id'] . '-title';
	?>
	<section class="igs-cta" id="<?php echo esc_attr( $c['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $tid ); ?>">
		<?php if ( ! empty( $c['anchor2'] ) ) : ?><span id="<?php echo esc_attr( $c['anchor2'] ); ?>" class="pg-anchor"></span><?php endif; ?>
		<div class="igs-shell igs-cta-grid">
			<div class="igs-cta-copy">
				<span class="igs-kicker"><?php echo esc_html( $c['kicker'] ); ?></span>
				<h2 id="<?php echo esc_attr( $tid ); ?>"><?php $pg_html( $c['h2'] ); ?></h2>
				<p><?php $pg_html( $c['p'] ); ?></p>
				<ul class="igs-cta-checks">
					<?php foreach ( $c['checks'] as $check ) : ?><li><svg><use href="#igs-check"/></svg><?php echo esc_html( $check ); ?></li><?php endforeach; ?>
				</ul>
				<div class="igs-cta-next">
					<b>What happens next</b>
					<ol>
						<?php foreach ( $c['next'] as $n => $next ) : ?><li><span><?php echo (int) $n + 1; ?></span><p><strong><?php echo esc_html( $next[0] ); ?></strong><?php echo esc_html( $next[1] ); ?></p></li><?php endforeach; ?>
					</ol>
				</div>
			</div>
			<div class="igs-form">
				<h3><?php echo esc_html( $c['form_head'] ); ?></h3>
				<?php if ( shortcode_exists( 'wpforms' ) ) : ?>
					<?php echo do_shortcode( sprintf( '[wpforms id="%d" title="false" description="false"]', absint( $c['form_id'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<p>The request form is temporarily unavailable. Email us at <a href="mailto:info@infometry.net">info@infometry.net</a>.</p>
					<a class="igs-btn igs-btn-primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us <svg><use href="#igs-arrow"/></svg></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
};

$hs_ticks = array(
	'HubSpot Integration with Cloud Apps and Data Warehouses',
	'Supports Contacts, Deals, and Companies',
	'Easy mapping of tasks for data import or export',
	'Integrates with multiple applications and environments',
	'Automates CRM data workflows using Informatica Cloud',
	'Unlimited usage – no restrictions on endpoints',
);
$hs_features = array(
	array( 'igs-sync', 'Bi-Directional Data Integration', 'Read data from and write data to HubSpot. Use HubSpot objects as sources and targets in mappings and mapping tasks.' ),
	array( 'gc-users', 'Supports All Major CRM Objects', 'Access and manage data for Contacts, Deals, Companies, and other standard CRM objects with all associated properties.' ),
	array( 'igs-nodes', 'Simplified Mapping & Automation', 'Easily map source and target systems for ETL, synchronization, and automation workflows.' ),
	array( 'igs-bolt', 'Agentic AI Advantage', 'Enable smart lead scoring, automated pipeline tracking, anomaly detection in CRM data, and predictive campaign optimization.' ),
);
$hs_objects = array(
	array( 'Contacts', 'gc-user' ),
	array( 'Deal', 'gc-deal' ),
	array( 'Company', 'gc-building' ),
	array( 'Products', 'gc-box' ),
	array( 'Line_Items', 'gc-list' ),
	array( 'Tickets', 'gc-ticket' ),
);
$hs_ops   = array( 'Read', 'Write', 'Insert', 'Update', 'Delete' );
$hs_steps = array(
	array( 'Trigger', 'Enable it from IDMC (formerly IICS) and contact us for activating the license.' ),
	array( 'Action', 'Go to <a href="' . $marketplace_url . '" target="_blank" rel="noopener">Informatica Marketplace</a>, search for Infometry’s Connector, and click Start Free Trial.' ),
	array( 'Branch', 'Choose between two license models: Trial license (valid for 30 days) &amp; Paid subscription license' ),
	array( 'Action', 'Users can also contact Informatica directly for license activation.' ),
);
$hs_deals = array(
	array( array( 'Northwind', '$24,000' ), array( 'Globex', '$18,500' ), array( 'Initech', '$9,800' ) ),
	array( array( 'Umbrella', '$42,000' ), array( 'Stark Ind.', '$31,200' ) ),
	array( array( 'Wayne Ent.', '$56,000' ), array( 'Acme Co.', '$12,400' ) ),
);
?>
<main class="igs-page pg-page gc-page hs-page" id="igs-main">
	<?php include INFOMETRY_CT_PATH . 'templates/partials/connector-sprite.php'; ?>
	<?php include INFOMETRY_CT_PATH . 'templates/partials/global-connectors-sprite.php'; ?>

	<!-- Hero: copy left; right, a live HubSpot CRM pipeline syncing both ways through IDMC to Snowflake -->
	<section class="igs-hero gc-hero hs-hero" aria-labelledby="hs-title">
		<div class="igs-shell igs-hero-grid gc-hero-grid">
			<div class="igs-hero-copy">
				<span class="igs-badge"><i></i>100% Informatica Certified · IDMC (formerly IICS)</span>
				<h1 id="hs-title">Infometry’s HubSpot Connector for <em>Informatica</em></h1>
				<p>Infometry’s HubSpot Connector for Informatica Cloud (IDMC) enables seamless integration between HubSpot and external sources like Snowflake, NetSuite, and other enterprise applications. It helps organizations streamline data flows, automate processes, and enhance operational efficiency by simplifying CRM management, training assignments, and administrative tasks.</p>
				<div class="igs-actions">
					<a class="igs-btn igs-btn-primary x-btn" href="#freetrial">Free Trial <svg><use href="#igs-arrow"/></svg></a>
					<a class="igs-btn igs-btn-ghost" href="<?php echo esc_url( $guide_url ); ?>" target="_blank" rel="noopener"><svg><use href="#igs-down"/></svg> Download User Guide</a>
				</div>
				<div class="igs-proof">
					<a href="<?php echo esc_url( $marketplace_url ); ?>" target="_blank" rel="noopener"><span class="igs-proof-icon"><?php $pgi( $idmc ); ?></span><span><b>Informatica Marketplace</b><small>Certified listing</small></span><svg><use href="#igs-out"/></svg></a>
				</div>
			</div>

			<div class="gc-win hs-crm" data-hs-crm aria-label="Animated example: deals move through a HubSpot CRM pipeline while Infometry’s HubSpot Connector for Informatica IDMC reads and writes Contacts, Deals and Companies between HubSpot and Snowflake">
				<header class="gc-win-head" aria-hidden="true">
					<span class="hs-mark"><svg><use href="#gc-sprocket"/></svg></span>
					<b>HubSpot CRM</b>
					<span class="hs-tabs" data-hs-tabs><i class="is-on">Contacts</i><i>Deals</i><i>Companies</i><i>Tickets</i></span>
					<span class="gc-live"><i></i>Syncing</span>
				</header>
				<div class="hs-board" aria-hidden="true">
					<?php foreach ( array( 'Appointment scheduled', 'Qualified to buy', 'Closed won' ) as $ci => $col ) : ?>
						<div class="hs-col<?php echo 2 === $ci ? ' is-won' : ''; ?>" data-hs-col>
							<small><?php echo esc_html( $col ); ?></small>
							<?php foreach ( $hs_deals[ $ci ] as $deal ) : ?>
								<span class="hs-deal"><b><?php echo esc_html( $deal[0] ); ?></b><em><?php echo esc_html( $deal[1] ); ?></em></span>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="gc-sync" aria-hidden="true">
					<span class="gc-node"><span class="hs-mark"><svg><use href="#gc-sprocket"/></svg></span><b>HubSpot</b></span>
					<span class="gc-pipe"><i></i><u></u><u class="is-back"></u></span>
					<span class="gc-node is-idmc"><span><?php $pgi( $idmc ); ?></span><b>Informatica IDMC</b></span>
					<span class="gc-pipe"><i></i><u></u><u class="is-back"></u></span>
					<span class="gc-node"><span><?php $pgi( $sf ); ?></span><b>Snowflake</b></span>
				</div>
				<footer class="gc-win-foot" aria-hidden="true">
					<span><svg><use href="#igs-down"/></svg>Read <b data-gc-count="12480">12,480</b></span>
					<span><svg><use href="#gc-up"/></svg>Written <b data-gc-count="8215">8,215</b></span>
					<span class="gc-pill">Bi-directional</span>
				</footer>
			</div>
		</div>
	</section>

	<!-- The connector: HubSpot in one line, the Snowflake use case and the capability list -->
	<section class="x-sec gc-conn" aria-labelledby="hs-conn-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Native IDMC interface</span>
				<h2 id="hs-conn-title">Informatica <em>HubSpot</em> Connector</h2>
				<p>HubSpot is a powerful inbound marketing and sales platform that combines CRM, marketing, sales, CMS, and service automation to boost website traffic, generate leads, and accelerate business growth.</p>
			</div>
			<div class="gc-conn-grid">
				<article class="gc-case" data-igs-reveal>
					<span class="gc-case-ic" aria-hidden="true"><svg><use href="#igs-sync"/></svg></span>
					<h3>Example Use Case</h3>
					<p class="gc-case-lead">Snowflake ↔ HubSpot Integration:</p>
					<div class="gc-duo" aria-hidden="true">
						<span class="gc-duo-logo"><?php $pgi( $sf ); ?><b>Snowflake</b></span>
						<span class="gc-duo-lanes"><i></i><i class="is-back"></i></span>
						<span class="gc-duo-logo"><span class="hs-mark is-lg"><svg><use href="#gc-sprocket"/></svg></span><b>HubSpot</b></span>
					</div>
					<ul class="gc-case-list">
						<li><svg><use href="#igs-arrow"/></svg>Read data from Snowflake and write into HubSpot.</li>
						<li><svg><use href="#igs-arrow"/></svg>Read data from HubSpot and write into Snowflake.</li>
						<li><svg><use href="#igs-sync"/></svg>Ensure bidirectional sync for accurate customer insights, campaign analytics, and reporting.</li>
					</ul>
				</article>
				<ul class="gc-ticks" data-igs-reveal>
					<?php foreach ( $hs_ticks as $ti => $tick ) : ?>
						<li><span class="x-mono"><?php echo esc_html( sprintf( '%02d', $ti + 1 ) ); ?></span><?php echo esc_html( $tick ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<p class="gc-ai" data-igs-reveal><svg><use href="#igs-bolt"/></svg><span>With Agentic AI-powered orchestration, Infometry’s HubSpot Connector enables businesses to automate CRM intelligence, optimize campaign workflows, and generate predictive customer insights.</span></p>
			<div class="gc-links" data-igs-reveal>
				<a href="#freetrial" class="is-main">Free Trial <svg><use href="#igs-arrow"/></svg></a>
				<a href="<?php echo esc_url( $guide_url ); ?>" target="_blank" rel="noopener"><svg><use href="#igs-down"/></svg>Download User Guide</a>
				<a href="<?php echo esc_url( $marketplace_url ); ?>" target="_blank" rel="noopener"><svg><use href="#igs-out"/></svg>Informatica Marketplace</a>
			</div>
		</div>
	</section>

	<!-- How to use: a HubSpot-style workflow, trigger to actions -->
	<section class="x-sec x-dark gc-how" aria-labelledby="hs-how-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Get started</span>
				<h2 id="hs-how-title">How Can You Use Our Connector</h2>
			</div>
			<ol class="gc-flow">
				<?php foreach ( $hs_steps as $si => $step ) : ?>
					<li data-igs-reveal>
						<span class="gc-flow-node x-mono"><?php echo esc_html( sprintf( '%02d', $si + 1 ) ); ?></span>
						<div><span class="gc-flow-tag"><svg><use href="#<?php echo 0 === $si ? 'igs-bolt' : ( 2 === $si ? 'gc-branch' : 'igs-check' ); ?>"/></svg><?php echo esc_html( $step[0] ); ?></span><p><?php $pg_html( $step[1] ); ?></p></div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<!-- Features: four capabilities and a contact record whose lead score builds up -->
	<section class="x-sec x-soft gc-feat" aria-labelledby="hs-feat-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Features</span>
				<h2 id="hs-feat-title">Features of HubSpot Connector</h2>
			</div>
			<div class="gc-feat-grid">
				<ul class="gc-cards">
					<?php foreach ( $hs_features as $fi => $f ) : ?>
						<li class="<?php echo 3 === $fi ? 'is-ai' : ''; ?>" data-igs-reveal>
							<span><svg><use href="#<?php echo esc_attr( $f[0] ); ?>"/></svg></span>
							<h3><?php echo esc_html( $f[1] ); ?></h3>
							<p><?php echo esc_html( $f[2] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="hs-record" data-hs-record data-igs-reveal aria-hidden="true">
					<header>
						<span class="hs-avatar">JD</span>
						<div><b>Jordan Davis</b><small>VP Marketing · Northwind</small></div>
						<span class="hs-mark"><svg><use href="#gc-sprocket"/></svg></span>
					</header>
					<div class="hs-score">
						<svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="50"/><circle class="is-val" cx="60" cy="60" r="50" pathLength="100"/></svg>
						<span><b data-hs-score>87</b><small>Lead score</small></span>
					</div>
					<div class="hs-stages" data-hs-stages><i>Lead</i><i>MQL</i><i>SQL</i><i>Customer</i></div>
					<dl class="hs-props">
						<div><dt>Lifecycle stage</dt><dd data-hs-stage>SQL</dd></div>
						<div><dt>Deal</dt><dd>Northwind · $24,000</dd></div>
						<div><dt>Company</dt><dd>Northwind</dd></div>
					</dl>
					<footer><span><svg><use href="#igs-check"/></svg>Synced to Snowflake</span><span class="gc-pill is-ai"><svg><use href="#igs-bolt"/></svg>AI scored</span></footer>
				</div>
			</div>
			<p class="gc-banner" data-igs-reveal><span><svg><use href="#igs-bolt"/></svg></span><span>Infometry’s HubSpot Connector for Informatica Cloud is more than just an integration tool — it’s a CRM intelligence enabler, helping businesses sell smarter, market faster, and engage customers with AI-driven insights.</span></p>
		</div>
	</section>

	<!-- Supported objects and task operations -->
	<section class="x-sec gc-objects" aria-labelledby="hs-obj-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Objects &amp; operations</span>
				<h2 id="hs-obj-title">HubSpot supported objects and task operations</h2>
				<p>The following table lists the standard objects and operations supported by HubSpot Connector in Data Integration tasks:</p>
			</div>
			<div class="gc-matrix" data-igs-reveal>
				<table>
					<thead>
						<tr><th scope="col">Objects</th><?php foreach ( $hs_ops as $op ) : ?><th scope="col"><?php echo esc_html( $op ); ?></th><?php endforeach; ?></tr>
					</thead>
					<tbody>
						<?php foreach ( $hs_objects as $oi => $obj ) : ?>
							<tr style="--d:<?php echo (int) ( $oi * 600 ); ?>ms">
								<th scope="row"><span><svg><use href="#<?php echo esc_attr( $obj[1] ); ?>"/></svg></span><?php echo esc_html( $obj[0] ); ?></th>
								<?php foreach ( $hs_ops as $op ) : ?><td><span class="gc-yes"><svg aria-hidden="true"><use href="#igs-check"/></svg>Yes</span></td><?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<!-- Tutorial video -->
	<section class="x-sec x-soft gc-video" aria-labelledby="hs-video-title">
		<div class="igs-shell gc-video-grid">
			<div class="gc-video-copy" data-igs-reveal>
				<span class="igs-kicker">See it in action</span>
				<h2 id="hs-video-title">Learn about Infometry's HubSpot Connector</h2>
				<a class="igs-btn igs-btn-primary" href="#freetrial">Free Trial <svg><use href="#igs-arrow"/></svg></a>
			</div>
			<a class="gc-player" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $video_id ); ?>" target="_blank" rel="noopener" data-igs-video="<?php echo esc_attr( $video_id ); ?>" data-igs-reveal>
				<span class="gc-player-scene" aria-hidden="true">
					<span class="gc-player-tile"><span class="hs-mark is-lg"><svg><use href="#gc-sprocket"/></svg></span></span>
					<span class="gc-player-pipe"><i></i></span>
					<span class="gc-player-tile"><?php $pgi( $idmc ); ?></span>
				</span>
				<span class="gc-player-play" aria-hidden="true"><svg><use href="#igs-play"/></svg></span>
				<span class="gc-player-cap"><em>Tutorial</em><b>Infometry’s HubSpot Connector for Informatica</b></span>
			</a>
		</div>
		<div class="igs-modal" data-igs-modal hidden>
			<div class="igs-modal-box" role="dialog" aria-modal="true" aria-label="Tutorial video">
				<button type="button" class="igs-modal-close" data-igs-close aria-label="Close video"><svg><use href="#igs-plus"/></svg></button>
				<div class="igs-modal-frame" data-igs-frame></div>
			</div>
		</div>
	</section>

	<!-- Use cases: the two directions between Snowflake and HubSpot -->
	<section class="x-sec gc-uses" aria-labelledby="hs-uses-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Use cases</span>
				<h2 id="hs-uses-title">Popular Use Cases</h2>
				<p>Data Integration between Snowflake and HubSpot.</p>
			</div>
			<div class="gc-dirs">
				<article class="gc-dir" data-igs-reveal>
					<div class="gc-dir-map" aria-hidden="true"><span><?php $pgi( $sf ); ?></span><i></i><span><span class="hs-mark"><svg><use href="#gc-sprocket"/></svg></span></span></div>
					<small class="x-mono">snowflake → hubspot</small>
					<p>Reading data from Snowflake and writing data into HubSpot.</p>
				</article>
				<article class="gc-dir is-back" data-igs-reveal>
					<div class="gc-dir-map" aria-hidden="true"><span><span class="hs-mark"><svg><use href="#gc-sprocket"/></svg></span></span><i></i><span><?php $pgi( $sf ); ?></span></div>
					<small class="x-mono">hubspot → snowflake</small>
					<p>Reading data from HubSpot and Writing data into Snowflake.</p>
				</article>
			</div>
			<div class="gc-close" data-igs-reveal>
				<p>Contacts, Deals, Companies, Products, Line_Items and Tickets move both ways between HubSpot and Snowflake from Informatica IDMC.</p>
				<a class="igs-btn igs-btn-primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact us <svg><use href="#igs-arrow"/></svg></a>
			</div>
		</div>
	</section>

	<!-- FAQ -->
	<section class="igs-section igs-faq" aria-labelledby="pg-faq-title">
		<div class="igs-shell igs-faq-shell">
			<div class="igs-faq-side" data-igs-reveal>
				<span class="igs-kicker">FAQ</span>
				<h2 id="pg-faq-title">Frequently Asked Questions</h2>
				<p><?php echo esc_html( $pg['faq']['intro'] ); ?></p>
				<div class="igs-faq-help">
					<span><svg><use href="#igs-chat"/></svg></span>
					<b>Still have questions?</b>
					<small><?php echo esc_html( $pg['faq']['help'] ); ?></small>
					<a href="mailto:info@infometry.net">info@infometry.net</a>
					<ul class="igs-faq-facts">
						<?php foreach ( $pg['faq']['facts'] as $fact ) : ?><li><span><svg><use href="#<?php echo esc_attr( $fact[0] ); ?>"/></svg></span><div><small><?php echo esc_html( $fact[1] ); ?></small><b><?php echo esc_html( $fact[2] ); ?></b></div></li><?php endforeach; ?>
					</ul>
					<a class="igs-btn igs-btn-primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us <svg><use href="#igs-arrow"/></svg></a>
				</div>
			</div>
			<div class="igs-faq-list">
				<?php foreach ( $pg['faq']['items'] as $fi => $faq ) : ?>
					<details<?php echo 0 === $fi ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $faq[0] ); ?><span aria-hidden="true"><svg><use href="#igs-plus"/></svg></span></summary>
						<div class="pg-faq-a"><?php $pg_html( false === strpos( $faq[1], '<p>' ) ? '<p>' . $faq[1] . '</p>' : $faq[1] ); ?></div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
		<script type="application/ld+json"><?php echo wp_json_encode( $pg_faq_schema ); ?></script>
	</section>

	<!-- Other products -->
	<section class="igs-section igs-related gc-related" aria-labelledby="pg-related-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Explore more</span>
				<h2 id="pg-related-title">Other Products</h2>
			</div>
			<div class="igs-related-grid">
				<?php foreach ( $pg['related'] as $card ) : ?>
					<a class="igs-related-card" href="<?php echo esc_url( home_url( $card[0] ) ); ?>" data-igs-reveal>
						<span><?php $pgi( $card[1] ); ?></span>
						<div><h3><?php echo esc_html( $card[2] ); ?></h3><p><?php echo esc_html( $card[3] ); ?></p><em>Read more <svg><use href="#igs-arrow"/></svg></em></div>
						<i class="gc-rel-go" aria-hidden="true"><svg><use href="#igs-arrow"/></svg></i>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php $pg_cta( $pg['cta'] ); ?>

	<?php include INFOMETRY_CT_PATH . 'templates/partials/global-connectors-footer.php'; ?>
</main>
<?php get_footer(); ?>
