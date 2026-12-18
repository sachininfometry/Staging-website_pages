<?php
/**
 * Template Name: Adaptive Insights Connector Product
 * Template Post Type: page, product
 *
 * Own design for the Adaptive Insights Connector for Informatica Cloud: an Adaptive Planning sheet that fills
 * with ERP actuals through IDMC, plan-versus-actual variance and scenario forecasting. Shares only the connector
 * base (shell, buttons, FAQ, form, footer) and assets/css/global-connectors.css with the HubSpot page.
 * Every heading and line of copy from the original page is kept.
 *
 * @package Infometry_Custom_Templates
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$marketplace_url = 'https://marketplace.informatica.com/listings/cloud/connectors/Infometry_Adaptive_Insights_Connector.html';
$guide_url       = 'https://drive.google.com/file/d/1hlX-XmMu3v771MWTmSa4UNwv9Ic_ZT8F/view?usp=sharing';
$g2_url          = 'https://www.g2.com/products/adaptive-insights-connector-for-informatica-idmc/reviews/adaptive-insights-connector-for-informatica-idmc-review-8405040';
$video_id        = 's4XR9qQS8Bg';
$idmc            = 'informatica-product-mark.png';
$ad              = 'connectors/adaptive-symbol.png';
$e               = 'google-sheets/eco-';

$pg = array(
	'faq'     => array(
		'intro' => 'Reading and writing, features, updates and certification: what teams ask before they connect Adaptive Insights to Informatica IDMC.',
		'help'  => 'Support is available 24/7 with local time-zone coverage.',
		'facts' => array( array( 'igs-key', 'License', 'Prod & Non-Prod · per OrgID' ), array( 'igs-chat', 'Support', '24/7 · 24-48 hour turnaround' ), array( 'igs-sync', 'Updates', 'Automatic and free with IICS releases' ), array( 'igs-shield', 'Security', 'Verified by Informatica · holds no data' ) ),
		'items' => array(
			array( 'Can we use Adaptive Insights Connector to Read and Write data into Adaptive Insights?', 'Yes, You can use Adaptive Insights Connector to Read and Write data into Adaptive Insights.' ),
			array( 'What are the features of Adaptive Insight Connector?', '<ul><li>1 – Ability to extract metadata</li><li>2 – Export Actual and Plan data from Adaptive Planning Sheets</li><li>3 – Ability to create metadata</li><li>4 – Ability to Erase the Actuals from Standard and Cube Sheet</li></ul>' ),
			array( 'How Updates on the new features are released to the customer?', 'Infometry Connector team continue to add new features and support newer API releases for each product Infometry release cycles are synched with the Informatica Cloud platform and customers will get the updates automatically along with IICS release updates. All our new releases are auto-updated at the customer end and are free of charge.' ),
			array( 'Whom to contact for Implementation and License?', 'You can contact Infometry at <a href="mailto:info@infometry.net">info@infometry.net</a>' ),
			array( 'Is Adaptive Insight Connector Certified by Informatica?', 'Yes, Infometry Adaptive Insight Connector 100% Certified by Informatica and also listed on <a href="' . $marketplace_url . '" target="_blank" rel="noopener">Informatica marketplace</a>.' ),
		),
	),
	'related' => array(
		array( '/product/hubspot-connector/', 'svg:gc-sprocket', 'HubSpot Connectors', 'HubSpot Connector can be used to provide connectivity between HubSpot and from a variety of external sources like Snowflake, NetSuite etc.' ),
		array( '/product/google-drive-connector/', 'google-connectors/google-drive.png', 'Google Drive Connector', 'Google Drive Connector can be used to provide connectivity to Google Drive to and from a variety of external sources.' ),
	),
	'cta'     => array(
		'id'        => 'freetrial',
		'anchor2'   => 'freetrialform',
		'kicker'    => 'Free trial',
		'h2'        => 'Free Trial',
		'p'         => 'Start your 30-day trial of Infometry’s Adaptive Insights Connector for Informatica Cloud (IDMC) and move planning and actuals data between Adaptive Insights and Salesforce, NetSuite, Intacct and other systems.',
		'checks'    => array( '100% Informatica Certified', 'Unlimited endpoints', 'Connectors hold no data', '24/7 local time-zone support' ),
		'next'      => array( array( 'Submit your request', 'Takes under a minute.' ), array( 'We activate your trial', 'A 30-day trial license for your IDMC org.' ), array( 'Start planning', 'Use Adaptive Insights in your mappings and tasks.' ) ),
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

$ad_ticks = array(
	'Read data from flat files, applications, or databases',
	'Streamline data and processes across multiple information systems',
	'Extract data from Adaptive Sheets — Modular, Standard, and Cube Sheets',
	'Accelerate growth by enabling quick decision-making insights',
	'Ingest data from multiple sources into Adaptive Insights',
	'Enable real-time planning with Agentic AI-powered orchestration',
);
$ad_features = array(
	array( 'gc-hybrid', 'Integrate with Hybrid Systems', 'Works seamlessly with hybrid, on-premises, and cloud-based apps to unify financial modeling and reporting across the business.' ),
	array( 'gc-cube', 'Visualize Your Business', 'Build multidimensional models to simulate business futures, run advanced project collaboration, and generate deep financial and operational reports.' ),
	array( 'gc-transfer', 'Transfer Data Easily', 'Simplify the transfer, manipulation, and synchronization of data across ERP, CRM, and financial systems.' ),
	array( 'gc-pulse', 'Get Real-Time Insights', 'Access real-time organizational insights with easy-to-implement, adaptable connectors for Informatica Cloud.' ),
	array( 'igs-bolt', 'Agentic AI Advantage', 'Unlock AI-driven forecasting, scenario modeling, and anomaly detection to empower financial leaders with actionable intelligence.' ),
);
$ad_steps = array(
	'Enable it from IDMC (formerly IICS) and contact us for activating the license.',
	'Go to <a href="' . $marketplace_url . '" target="_blank" rel="noopener">Informatica Marketplace</a>, search for Infometry’s Connector, and click Start Free Trial to send us a request.',
	'IDMC customers can also reach out to us or Informatica directly for license activation.',
	'Licensing options: Trial license (valid for 30 days) &amp; Paid subscription license',
);
/* Hero planning sheet: account, plan by quarter, actual by quarter (in $K). Actuals fill in as they sync. */
$ad_rows = array(
	array( 'Revenue', array( 1200, 1260, 1340, 1410 ), array( 1235, 1248, 1372, 1436 ) ),
	array( 'COGS', array( 480, 500, 530, 555 ), array( 470, 512, 526, 561 ) ),
	array( 'Gross margin', array( 720, 760, 810, 855 ), array( 765, 736, 846, 875 ) ),
	array( 'Operating expenses', array( 410, 420, 445, 460 ), array( 402, 431, 440, 452 ) ),
	array( 'Net income', array( 310, 340, 365, 395 ), array( 363, 305, 406, 423 ) ),
);
?>
<main class="igs-page pg-page gc-page ad-page" id="igs-main">
	<?php include INFOMETRY_CT_PATH . 'templates/partials/connector-sprite.php'; ?>
	<?php include INFOMETRY_CT_PATH . 'templates/partials/global-connectors-sprite.php'; ?>

	<!-- Hero: copy left; right, ERP actuals flowing through IDMC into an Adaptive Planning sheet -->
	<section class="igs-hero gc-hero ad-hero" aria-labelledby="ad-title">
		<div class="igs-shell igs-hero-grid gc-hero-grid">
			<div class="igs-hero-copy">
				<span class="igs-badge"><i></i>100% Informatica Certified · IDMC (formerly IICS)</span>
				<h1 id="ad-title">Infometry's Adaptive Insights Connector for <em>Informatica Cloud</em></h1>
				<p>Infometry’s Adaptive Insights Connector for Informatica Cloud (IDMC) enables seamless integration between Adaptive Insights and leading ERP systems like Salesforce, NetSuite, and Intacct. It streamlines data flow and automates processes, enhancing operational efficiency by simplifying administrative tasks, financial reporting, and planning workflows.</p>
				<div class="igs-actions">
					<a class="igs-btn igs-btn-primary x-btn" href="#freetrial">Free Trial <svg><use href="#igs-arrow"/></svg></a>
					<a class="igs-btn igs-btn-ghost" href="<?php echo esc_url( $guide_url ); ?>" target="_blank" rel="noopener"><svg><use href="#igs-down"/></svg> Download User Guide</a>
				</div>
				<div class="igs-proof">
					<a href="<?php echo esc_url( $marketplace_url ); ?>" target="_blank" rel="noopener"><span class="igs-proof-icon"><?php $pgi( $idmc ); ?></span><span><b>Informatica Marketplace</b><small>Certified listing</small></span><svg><use href="#igs-out"/></svg></a>
					<a href="<?php echo esc_url( $g2_url ); ?>" target="_blank" rel="noopener"><span class="igs-proof-icon is-g2"><svg><use href="#igs-star"/></svg></span><span><b>G2 Product Review</b><small>See customer feedback</small></span><svg><use href="#igs-out"/></svg></a>
				</div>
			</div>

			<div class="gc-win ad-plan" data-ad-plan aria-label="Animated example: Salesforce, NetSuite and Intacct data flows through Informatica IDMC into an Adaptive Insights planning sheet, where quarterly actuals fill in next to the plan and a forecast updates">
				<header class="gc-win-head" aria-hidden="true">
					<span class="ad-mark"><?php $pgi( $ad ); ?></span>
					<b>Adaptive Planning</b>
					<span class="ad-tabs" data-ad-tabs><i class="is-on"><svg><use href="#gc-sheet"/></svg>Standard</i><i><svg><use href="#gc-modular"/></svg>Modular</i><i><svg><use href="#gc-cube"/></svg>Cube</i></span>
					<span class="gc-live"><i></i>Live</span>
				</header>
				<div class="ad-body" aria-hidden="true">
					<div class="ad-feed">
						<span class="ad-src"><span><?php $pgi( $e . 'salesforce.png' ); ?></span><b>Salesforce</b></span>
						<span class="ad-src"><span><?php $pgi( $e . 'netsuite.png' ); ?></span><b>NetSuite</b></span>
						<span class="ad-src"><span class="ad-txt">i</span><b>Intacct</b></span>
						<span class="ad-feed-pipes"><i></i><i></i><i></i></span>
						<span class="ad-idmc"><span><?php $pgi( $idmc ); ?></span><b>IDMC</b></span>
					</div>
					<div class="ad-sheet">
						<div class="ad-sheet-bar"><span class="x-mono">FY Plan vs Actuals</span><small>$K</small></div>
						<table class="ad-grid">
							<thead><tr><th>Account</th><?php foreach ( array( 'Q1', 'Q2', 'Q3', 'Q4' ) as $q ) : ?><th><?php echo esc_html( $q ); ?></th><?php endforeach; ?></tr></thead>
							<tbody>
								<?php foreach ( $ad_rows as $row ) : ?>
									<tr>
										<th><?php echo esc_html( $row[0] ); ?></th>
										<?php foreach ( $row[1] as $qi => $plan ) : ?>
											<?php $act = $row[2][ $qi ]; $up = ( 'COGS' === $row[0] || 'Operating expenses' === $row[0] ) ? $act <= $plan : $act >= $plan; ?>
											<td data-ad-cell data-plan="<?php echo (int) $plan; ?>" data-act="<?php echo (int) $act; ?>" class="<?php echo $up ? 'is-up' : 'is-down'; ?>"><b><?php echo esc_html( number_format( $act ) ); ?></b><small><?php echo esc_html( number_format( $plan ) ); ?></small></td>
										<?php endforeach; ?>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
				<div class="ad-fc" aria-hidden="true">
					<svg viewBox="0 0 400 90" preserveAspectRatio="none">
						<path class="ad-fc-band" d="M200 52 L250 40 L300 30 L350 22 L400 14 L400 50 L350 52 L300 56 L250 58 L200 52 Z"/>
						<path class="ad-fc-act" d="M0 74 L50 68 L100 62 L150 60 L200 52" pathLength="100"/>
						<path class="ad-fc-fc" d="M200 52 L250 48 L300 42 L350 37 L400 31"/>
						<circle class="ad-fc-dot" cx="200" cy="52" r="5"/>
					</svg>
					<span><b>Forecast</b><small>Actuals · Plan · AI forecast band</small></span>
				</div>
				<footer class="gc-win-foot" aria-hidden="true">
					<span><svg><use href="#igs-down"/></svg>Actuals loaded <b data-gc-count="18640">18,640</b></span>
					<span><svg><use href="#gc-up"/></svg>Plan synced <b data-gc-count="4320">4,320</b></span>
					<span class="gc-pill">Read &amp; write</span>
				</footer>
			</div>
		</div>
	</section>

	<!-- The connector: read/write, the NetSuite use case and the capability list -->
	<section class="x-sec gc-conn" aria-labelledby="ad-conn-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Native IDMC interface</span>
				<h2 id="ad-conn-title">Infometry Global <em>Adaptive Insights</em> Connector</h2>
				<p>The connector allows you to securely read data from and write data to Adaptive Insights, supporting synchronization tasks, mappings, and mapping tasks. Adaptive Insights objects can be used as both sources and targets, ensuring bidirectional data integration.</p>
			</div>
			<div class="gc-conn-grid">
				<article class="gc-case" data-igs-reveal>
					<span class="gc-case-ic" aria-hidden="true"><svg><use href="#igs-sync"/></svg></span>
					<h3>Example Use Case</h3>
					<p class="gc-case-lead">Integrating Adaptive Insights with NetSuite</p>
					<div class="gc-duo" aria-hidden="true">
						<span class="gc-duo-logo"><?php $pgi( $ad ); ?><b>Adaptive Insights</b></span>
						<span class="gc-duo-lanes"><i></i><i class="is-back"></i></span>
						<span class="gc-duo-logo"><?php $pgi( $e . 'netsuite.png' ); ?><b>NetSuite</b></span>
					</div>
					<p class="gc-case-text">Extract financial planning data from Adaptive Insights and synchronize it with NetSuite or other ERP systems for a smooth, bidirectional data exchange.</p>
					<a class="gc-case-link" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact us <svg><use href="#igs-arrow"/></svg></a>
				</article>
				<ul class="gc-ticks" data-igs-reveal>
					<?php foreach ( $ad_ticks as $ti => $tick ) : ?>
						<li><span class="x-mono"><?php echo esc_html( sprintf( '%02d', $ti + 1 ) ); ?></span><?php echo esc_html( $tick ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<p class="gc-ai" data-igs-reveal><svg><use href="#igs-bolt"/></svg><span>With Agentic AI-enabled automation, Infometry’s connector transforms Adaptive Insights integration into a smarter, self-optimizing pipeline — accelerating financial planning, adaptive forecasting, and predictive decision-making across enterprise systems.</span></p>
			<div class="gc-links" data-igs-reveal>
				<a href="#freetrial" class="is-main">Free Trial <svg><use href="#igs-arrow"/></svg></a>
				<a href="<?php echo esc_url( $guide_url ); ?>" target="_blank" rel="noopener"><svg><use href="#igs-down"/></svg>Download User Guide</a>
				<a href="<?php echo esc_url( $marketplace_url ); ?>" target="_blank" rel="noopener"><svg><use href="#igs-out"/></svg>Informatica Marketplace</a>
				<a href="<?php echo esc_url( $g2_url ); ?>" target="_blank" rel="noopener"><svg><use href="#igs-star"/></svg>G2 Product Review</a>
			</div>
		</div>
	</section>

	<!-- How to use: four steps on a planning timeline -->
	<section class="x-sec x-dark gc-how" aria-labelledby="ad-how-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Get started</span>
				<h2 id="ad-how-title">How Can You Use Our Connector</h2>
			</div>
			<ol class="gc-flow is-plan">
				<?php foreach ( $ad_steps as $si => $step ) : ?>
					<li data-igs-reveal>
						<span class="gc-flow-node x-mono"><?php echo esc_html( sprintf( '%02d', $si + 1 ) ); ?></span>
						<div><span class="gc-flow-tag"><svg><use href="#igs-calendar"/></svg>Period <?php echo esc_html( sprintf( '%02d', $si + 1 ) ); ?></span><p><?php $pg_html( $step ); ?></p></div>
					</li>
				<?php endforeach; ?>
			</ol>
			<div class="gc-how-cta" data-igs-reveal><a class="igs-btn igs-btn-primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact us <svg><use href="#igs-arrow"/></svg></a></div>
		</div>
	</section>

	<!-- Features: scenario forecast in the middle of the five capabilities -->
	<section class="x-sec x-soft gc-feat" aria-labelledby="ad-feat-title">
		<div class="igs-shell">
			<div class="igs-head" data-igs-reveal>
				<span class="igs-kicker">Features</span>
				<h2 id="ad-feat-title">Features of Adaptive Insights Connector</h2>
			</div>
			<div class="gc-feat-grid">
				<ul class="gc-cards is-five">
					<?php foreach ( $ad_features as $fi => $f ) : ?>
						<li class="<?php echo 4 === $fi ? 'is-ai' : ''; ?>" data-igs-reveal>
							<span><svg><use href="#<?php echo esc_attr( $f[0] ); ?>"/></svg></span>
							<h3><?php echo esc_html( $f[1] ); ?></h3>
							<p><?php echo esc_html( $f[2] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="ad-scen" data-ad-scen data-igs-reveal aria-hidden="true">
					<header><b>Scenario modeling</b><span class="ad-scen-tabs" data-ad-scen-tabs><i class="is-on">Base</i><i>Best</i><i>Worst</i></span></header>
					<svg viewBox="0 0 320 180" preserveAspectRatio="none">
						<g class="ad-scen-grid"><path d="M0 45H320M0 90H320M0 135H320"/></g>
						<path class="ad-scen-act" d="M0 150 L40 140 L80 132 L120 118 L160 110" pathLength="100"/>
						<path class="ad-scen-line is-best" d="M160 110 L200 88 L240 70 L280 52 L320 34" pathLength="100"/>
						<path class="ad-scen-line is-base" d="M160 110 L200 100 L240 90 L280 80 L320 70" pathLength="100"/>
						<path class="ad-scen-line is-worst" d="M160 110 L200 112 L240 116 L280 118 L320 122" pathLength="100"/>
						<path class="ad-scen-now" d="M160 10V170"/>
					</svg>
					<ul class="ad-scen-legend"><li class="is-act">Actuals</li><li class="is-best">Best case</li><li class="is-base">Base plan</li><li class="is-worst">Worst case</li></ul>
					<div class="ad-scen-kpis">
						<span><small>Revenue forecast</small><b data-ad-kpi>$5.42M</b></span>
						<span><small>Variance to plan</small><b class="is-up" data-ad-var>+2.4%</b></span>
						<span class="is-ai"><svg><use href="#igs-bolt"/></svg><small>Anomaly check</small><b>Clear</b></span>
					</div>
				</div>
			</div>
			<div class="gc-banner" data-igs-reveal>
				<span><svg><use href="#igs-bolt"/></svg></span>
				<span>Infometry’s Adaptive Insights Connector for Informatica Cloud ensures faster, more reliable, and intelligent financial data integration, helping businesses plan smarter, adapt faster, and decide better.</span>
				<a class="igs-btn igs-btn-primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact us <svg><use href="#igs-arrow"/></svg></a>
			</div>
		</div>
	</section>

	<!-- Tutorial video -->
	<section class="x-sec gc-video" aria-labelledby="ad-video-title">
		<div class="igs-shell gc-video-grid">
			<div class="gc-video-copy" data-igs-reveal>
				<span class="igs-kicker">See it in action</span>
				<h2 id="ad-video-title">Learn about Adaptive Insight Connector</h2>
				<a class="igs-btn igs-btn-primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact us <svg><use href="#igs-arrow"/></svg></a>
			</div>
			<a class="gc-player" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $video_id ); ?>" target="_blank" rel="noopener" data-igs-video="<?php echo esc_attr( $video_id ); ?>" data-igs-reveal>
				<span class="gc-player-scene" aria-hidden="true">
					<span class="gc-player-tile"><?php $pgi( $ad ); ?></span>
					<span class="gc-player-pipe"><i></i></span>
					<span class="gc-player-tile"><?php $pgi( $idmc ); ?></span>
				</span>
				<span class="gc-player-play" aria-hidden="true"><svg><use href="#igs-play"/></svg></span>
				<span class="gc-player-cap"><em>Tutorial</em><b>Infometry’s Adaptive Insights Connector for Informatica Cloud</b></span>
			</a>
		</div>
		<div class="igs-modal" data-igs-modal hidden>
			<div class="igs-modal-box" role="dialog" aria-modal="true" aria-label="Tutorial video">
				<button type="button" class="igs-modal-close" data-igs-close aria-label="Close video"><svg><use href="#igs-plus"/></svg></button>
				<div class="igs-modal-frame" data-igs-frame></div>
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
						<div class="pg-faq-a"><?php $pg_html( false === strpos( $faq[1], '<p>' ) && false === strpos( $faq[1], '<ul>' ) ? '<p>' . $faq[1] . '</p>' : $faq[1] ); ?></div>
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
						<span class="<?php echo 0 === strpos( $card[1], 'svg:' ) ? 'is-hs' : ''; ?>"><?php $pgi( $card[1] ); ?></span>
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
