<?php
/**
 * Seo Marketing Checklist
 *
 * Plugin Name:       Seo Marketing Checklist
 * Plugin URI:        https://wireaccess.net/contact-us
 * Description:       Seo Marketing Checklist includes AI SEO toolkit with editable discovery documents and a sitemap generator. 
 * Version:           2.7
 * Author:            lightimagemedia
 * Author URI:        https://wireaccess.net
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       seo-marketing-checklist
 * Domain Path:       /languages
 * Requires at least: 5.4
 * Requires PHP: 7.4
 *  
 * This is free software; you can redistribute it and/or modify it under the terms of the GNU license.
 */



# Exit if accessed directly
if (!defined("ABSPATH"))
{
	exit;
}


define("SEOMARKETINGCHECKLIST_EXEC",true);
define("SEOMARKETINGCHECKLIST_PATH",dirname(__FILE__));
define("SEOMARKETINGCHECKLIST_DIR",basename(SEOMARKETINGCHECKLIST_PATH));
define("SEOMARKETINGCHECKLIST_URL",plugins_url("/",__FILE__));
define("SEOMARKETINGCHECKLIST_VERSION","2.7");  

/**
 * Debug Mode
 **/

define("SEOMARKETINGCHECKLIST_DEBUG",false);  //change false for distribution

/**
 * Editable AI discovery
 * documents, live setup checklist, sitemap generator, and social tags.
 **/
require_once SEOMARKETINGCHECKLIST_PATH . '/includes/ai-seo-toolkit.php';
AI_SEO_Plugin::init();

/**
 * On activation, redirect the user to the plugin settings page (AI SEO
 * Toolkit tab is the default) so they land directly on the checklist.
 */
register_activation_hook( __FILE__, 'seomarketingchecklist_plugin_activate' );
function seomarketingchecklist_plugin_activate() {
	add_option( 'seomarketingchecklist_do_activation_redirect', 1 );
}

add_action( 'admin_init', 'seomarketingchecklist_maybe_redirect' );
function seomarketingchecklist_maybe_redirect() {
	if ( ! get_option( 'seomarketingchecklist_do_activation_redirect' ) ) {
		return;
	}
	delete_option( 'seomarketingchecklist_do_activation_redirect' );
	if ( isset( $_GET['activate-multi'] ) || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_safe_redirect( admin_url( 'admin.php?page=seomarketingchecklist_settings' ) );
	exit;
}


/**
 * Base Class Plugin
 * @author lightimagemedia
 *
 * @access public
 * @version 2.7
 * @package Seo Marketing Checklist
 *
 **/


class seomarketingchecklist_seo_marketing_checklist
{

	/**
	 * Instance of a class
	 * @access public
	 * @return void
	 **/

	


	/**
	 * Insert javascripts for back-end
	 * 
	 * @link http://codex.wordpress.org/Function_Reference/wp_enqueue_script
	 * @param object $hooks
	 * @access public
	 * @return void
	 **/
	public function seomarketingchecklist_admin_enqueue_scripts($hooks)
	{
		if (function_exists("get_current_screen")) {
			$screen = get_current_screen();
		}else{
			$screen = $hooks;
		}
	}


	
}


new seomarketingchecklist_seo_marketing_checklist();



class seomarketingchecklist_adminoptions {
	private $seomarketingchecklist_settings_options;

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'seomarketingchecklist_settings_add_plugin_page' ) );
		add_action( 'admin_init', array( $this, 'seomarketingchecklist_settings_page_init' ) );
	}

    
    public function seomarketingchecklist_settings_add_plugin_page() {
		add_menu_page(
			'SEO Checklist', // page_title
			'SEO Checklist', // menu_title
			'manage_options', // capability
			'seomarketingchecklist_settings', // menu_slug
			array( $this, 'seomarketingchecklist_settings_create_admin_page' ), // function
			'dashicons-editor-table', // icon_url
			80 // position
		);
	}
	public function seomarketingchecklist_settings_create_admin_page() {
		$this->seomarketingchecklist_settings_options = get_option( 'seomarketingchecklist_settings_option_name' ); 
?>


<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
/* Style the tab */
.tab {
  overflow: hidden;
  border: 1px solid #ccc;
  background-color: #cccccc;
	margin-right: 30px;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #fff;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #b6b6b6;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 0px solid #ccc;
  border-top: none;
}

	/* Scope table styles to the checklist tables so other tabs (AI SEO Toolkit)
	   keep WordPress's normal admin table styling. */
	table#t01 {
  width:100%;
	font-size:20px;
	font-weight:bold;
}
table#t01, table#t01 th, table#t01 td {
  border: 1px solid black;
  border-collapse: collapse;
}
table#t01 th, table#t01 td {
  padding: 15px;
  text-align: left;
}
table#t01 tr:nth-child(even) {
  background-color: #eee;
}
table#t01 tr:nth-child(odd) {
 background-color: #fff;
}
table#t01 th {
  background-color: #a9a9a9;
  color: white;
}

/* Marketing checklist tab */
.smc-checklist {
	max-width: 860px;
	background: #fff;
	border: 1px solid #dcdcde;
	border-radius: 8px;
	padding: 20px 28px 24px;
	margin: 0 0 16px;
}
.smc-title {
	margin: 0 0 6px;
	font-size: 22px;
	font-weight: 600;
	color: #1d2327;
}
.smc-intro {
	margin: 0 0 18px;
	color: #50575e;
	font-size: 14px;
}
.smc-section {
	margin: 22px 0 8px;
	font-size: 15px;
	font-weight: 600;
	color: #1d2327;
	border-bottom: 1px solid #f0f0f1;
	padding-bottom: 6px;
}
.smc-list {
	margin: 0;
	padding: 0;
	list-style: none;
}
.smc-list li {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	padding: 6px 0;
	font-size: 14px;
	line-height: 1.5;
	color: #2c3338;
}
.smc-list li input[type="checkbox"] {
	margin: 3px 0 0;
	width: 18px;
	height: 18px;
	flex: 0 0 auto;
	accent-color: #2271b1;
}
.smc-list li a {
	text-decoration: none;
	font-weight: 600;
}
.smc-list li a:hover {
	text-decoration: underline;
}
.smc-list li.smc-done a,
.smc-list li.smc-done {
	color: #787c82;
	text-decoration: line-through;
	opacity: 0.65;
}
.smc-progress {
	font-size: 13px;
	font-weight: 600;
	color: #00a32a;
	margin: 14px 0 0;
}
	
	
</style>
</head>
<body>

	<br><br>
	
	<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('SEO Marketing Checklist', 'seo-marketing-checklist') ?></h1> 
	
	<br><br>

	<div class="<?php echo esc_attr('tab') ?>">
		

	<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('AiSeoToolkit') ?>')" id="defaultOpen">AI SEO Toolkit</button>

	<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('Checklist') ?>')">Checklist</button>

	<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('Accessibility') ?>')">Accessibility</button>
  
			<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('Help') ?>')" id="defaultOpen">Plugin Installation</button>
		
		
	<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('About') ?>')">About Wire Access Distribution Services</button>
		
	</div>
	
	
	
	<div id="AiSeoToolkit" class="<?php echo esc_attr('tabcontent') ?>">
		<?php AI_SEO_Plugin::settings_page(); ?>
	</div>

	<div id="Accessibility" class="<?php echo esc_attr('tabcontent') ?>">
		<br>
		<div class="smc-checklist">
			<h2 class="smc-title"><?php esc_html_e( 'Website Accessibility Checklist', 'seo-marketing-checklist' ); ?></h2>
			<p class="smc-intro"><?php esc_html_e( 'Accessibility (a11y) means making your site usable by everyone — including people who browse with screen readers, keyboard only, magnification, or who are colour blind. Accessible sites also rank better and are easier for everyone to use. Work through each section; your progress is saved in your browser.', 'seo-marketing-checklist' ); ?></p>

			<h3 class="smc-section"><?php esc_html_e( 'Start here', 'seo-marketing-checklist' ); ?></h3>
			<ul class="smc-list">
				<li><input type="checkbox" class="smc-check"> <strong><?php esc_html_e( 'Run an automated scan', 'seo-marketing-checklist' ); ?></strong> — <?php esc_html_e( 'scan your homepage and a few key pages with a free tool like WAVE or Lighthouse. It finds the most common issues in minutes and gives you a starting list.', 'seo-marketing-checklist' ); ?> <a href="https://wave.webaim.org/" target="_blank" rel="noopener noreferrer">WAVE</a> · <a href="https://developer.chrome.com/docs/lighthouse/overview/" target="_blank" rel="noopener noreferrer">Lighthouse</a></li>
				<li><input type="checkbox" class="smc-check"> <strong>Learn the WCAG basics</strong> &mdash; WCAG is the international accessibility standard. Skim the quick reference to learn what "accessible" means in practice; aim for level AA.
				<a href="https://www.w3.org/WAI/standards-guidelines/wcag/" target="_blank" rel="noopener noreferrer">WCAG quick reference</a></li>
			</ul>

			<h3 class="smc-section">Check your images</h3>
			<ul class="smc-list">
				<li><input type="checkbox" class="smc-check"> <strong>Alt text on meaningful images</strong> &mdash; describe what the image shows in a short phrase, so screen-reader users get the same information. Decorative images should have empty alt text (alt="").
				<a href="https://www.w3.org/WAI/tutorials/images/" target="_blank" rel="noopener noreferrer">W3C images tutorial</a></li>
				<li><input type="checkbox" class="smc-check"> <strong>No text baked into images</strong> &mdash; real text scales, translates, and can be read aloud; text inside a picture cannot.</li>
			</ul>

			<h3 class="smc-section">Colour and contrast</h3>
			<ul class="smc-list">
				<li><input type="checkbox" class="smc-check"> <strong>Readable contrast</strong> &mdash; body text should stand out clearly from its background (aim for 4.5:1). Test any colour pair in seconds.
				<a href="https://webaim.org/resources/contrastchecker/" target="_blank" rel="noopener noreferrer">Contrast checker</a></li>
				<li><input type="checkbox" class="smc-check"> <strong>Never colour alone</strong> &mdash; don't use colour as the only signal (e.g. red for errors). Add an icon or text label so colour-blind users get the message too.</li>
			</ul>

			<h3 class="smc-section">Keyboard and focus</h3>
			<ul class="smc-list">
				<li><input type="checkbox" class="smc-check"> <strong>Everything works by keyboard</strong> &mdash; unplug the mouse and tab through a page: menus, forms, buttons, links must all be reachable and usable. Watch for focus that disappears into a menu.
				<a href="https://webaim.org/techniques/keyboard/" target="_blank" rel="noopener noreferrer">Keyboard accessibility guide</a></li>
				<li><input type="checkbox" class="smc-check"> <strong>Visible focus outline</strong> &mdash; never remove the focus ring in your theme CSS without replacing it with something equally visible.</li>
				<li><input type="checkbox" class="smc-check"> <strong>Sensible tab order</strong> &mdash; the order controls move through should match the visual reading order.</li>
			</ul>

			<h3 class="smc-section">Forms and links</h3>
			<ul class="smc-list">
				<li><input type="checkbox" class="smc-check"> <strong>Label every field</strong> &mdash; every input needs a visible label ("Email", not just a placeholder that disappears when typing starts).</li>
				<li><input type="checkbox" class="smc-check"> <strong>Descriptive link text</strong> &mdash; say where a link goes ("read the pricing guide") instead of "click here". Screen-reader users often browse a list of links out of context.</li>
				<li><input type="checkbox" class="smc-check"> <strong>Clear error messages</strong> &mdash; when a form fails validation, say what went wrong and how to fix it, next to the field.</li>
			</ul>

			<h3 class="smc-section">Structure and media</h3>
			<ul class="smc-list">
				<li><input type="checkbox" class="smc-check"> <strong>One H1, logical headings</strong> &mdash; pages should have a single H1 and headings that nest without skipping levels. Headings are a screen reader's table of contents.</li>
				<li><input type="checkbox" class="smc-check"> <strong>Captions on videos</strong> &mdash; provide captions for spoken content and transcripts where practical.</li>
				<li><input type="checkbox" class="smc-check"> <strong>Set the page language</strong> &mdash; the html lang attribute lets screen readers pick the right voice. WordPress sets this automatically.</li>
				<li><input type="checkbox" class="smc-check"> <strong>Meaningful page titles</strong> &mdash; each page needs a unique, descriptive title that makes sense out of context.</li>
			</ul>

			<h3 class="smc-section">Resources</h3>
			<ul class="smc-list">
				<li><input type="checkbox" class="smc-check"> <a href="https://webaim.org/" target="_blank" rel="noopener noreferrer">WebAIM</a> &mdash; articles, articles evaluation tool and the WAVE scanner</li>
				<li><input type="checkbox" class="smc-check"> <a href="https://www.w3.org/WAI/" target="_blank" rel="noopener noreferrer">W3C Web Accessibility Initiative (WAI)</a> &mdash; the official standards and tutorials</li>
				<li><input type="checkbox" class="smc-check"> <a href="https://www.a11yproject.com/" target="_blank" rel="noopener noreferrer">The A11Y Project</a> &mdash; practical, plain-language tips</li>
				<li><input type="checkbox" class="smc-check"> <a href="https://developer.mozilla.org/en-US/docs/Learn/Accessibility" target="_blank" rel="noopener noreferrer">MDN accessibility guide</a> &mdash; developer-friendly introduction</li>
				<li><input type="checkbox" class="smc-check"> <a href="https://wordpress.org/documentation/article/accessibility/" target="_blank" rel="noopener noreferrer">WordPress accessibility documentation</a></li>
			</ul>
		</div><!-- /smc-checklist -->
	</div><!-- /Accessibility tab -->

	<div id="Checklist" class="<?php echo esc_attr('tabcontent'); ?>">
		<br>
		<div class="smc-checklist">
			<h2 class="smc-title">SEO Marketing Checklist</h2>
		<p class="smc-intro">Work through each section to promote and market your site. Tick items off as you complete them - your progress is saved in your browser.</p>
		<h3 class="smc-section">Keyword Monitoring Tools</h3>
		<ul class="smc-list">
		<li><input type="checkbox" class="smc-check"> <a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer">Google Search Console</a> &mdash; track keyword rankings and indexing</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://www.bing.com/toolbox/webmaster/" target="_blank" rel="noopener noreferrer">Bing Webmaster Tools</a> &mdash; monitor Bing indexing and keywords</li>
		</ul>
		<h3 class="smc-section">Backlink Checking Tools</h3>
		<ul class="smc-list">
		<li><input type="checkbox" class="smc-check"> <a href="https://openlinkprofiler.org" target="_blank" rel="noopener noreferrer">Openlinkprofiler.org</a> &mdash; free backlink overview</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://ahrefs.com/backlink-checker" target="_blank" rel="noopener noreferrer">Ahrefs Backlink Checker</a> &mdash; review backlinks pointing to your site</li>
		</ul>
		<h3 class="smc-section">Social Bookmarking and Automated Posting</h3>
		<ul class="smc-list">
		<li><input type="checkbox" class="smc-check"> <a href="https://onlywire.com" target="_blank" rel="noopener noreferrer">Onlywire</a> &mdash; automated multi-network posting</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://buffer.com" target="_blank" rel="noopener noreferrer">Buffer</a> &mdash; schedule and publish social posts</li>
		</ul>
		<h3 class="smc-section">Business Listings & Local Map Citations</h3>
		<ul class="smc-list">
		<li><input type="checkbox" class="smc-check"> <a href="https://business.google.com/create" target="_blank" rel="noopener noreferrer">Google Business Profile</a> &mdash; essential local listing</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://appleid.apple.com/account" target="_blank" rel="noopener noreferrer">Apple Maps</a> &mdash; Apple business listing</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://yellowpages.com" target="_blank" rel="noopener noreferrer">Yellow Pages</a> &mdash; business directory listing</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://superpages.com" target="_blank" rel="noopener noreferrer">Super Pages</a> &mdash; business directory listing</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://yelp.com" target="_blank" rel="noopener noreferrer">Yelp</a> &mdash; customer reviews and local listing</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://mapquest.com" target="_blank" rel="noopener noreferrer">Mapquest</a> &mdash; local map citation</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://angieslist.com" target="_blank" rel="noopener noreferrer">Angieslist</a> &mdash; customer reviews for service businesses</li>
		</ul>
		<h3 class="smc-section">Press Release Distribution Sites</h3>
		<ul class="smc-list">
		<li><input type="checkbox" class="smc-check"> <a href="https://pressreleasereviews.com" target="_blank" rel="noopener noreferrer">pressreleasereviews.com</a> &mdash; free & paid distribution</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://marketpressrelease.com" target="_blank" rel="noopener noreferrer">Marketpressrelease.com</a> &mdash; free & paid distribution</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://prlog.org" target="_blank" rel="noopener noreferrer">Prlog.org</a> &mdash; free & paid distribution</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://www.briefingwire.com" target="_blank" rel="noopener noreferrer">Briefingwire.com</a> &mdash; paid distribution</li>
		</ul>
		<h3 class="smc-section">Social Bookmarking Sites</h3>
		<ul class="smc-list">
		<li><input type="checkbox" class="smc-check"> <a href="https://plurk.com" target="_blank" rel="noopener noreferrer">Plurk</a> &mdash; social bookmarking</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://slashdot.com" target="_blank" rel="noopener noreferrer">Slashdot</a> &mdash; tech news bookmarking</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://instapaper.com" target="_blank" rel="noopener noreferrer">Instapaper</a> &mdash; save and share articles</li>
		</ul>
		<h3 class="smc-section">Site Health & Performance</h3>
		<ul class="smc-list">
		<li><input type="checkbox" class="smc-check"> <a href="https://analytics.google.com" target="_blank" rel="noopener noreferrer">Google Analytics</a> &mdash; understand visitor traffic</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://pagespeed.web.dev" target="_blank" rel="noopener noreferrer">PageSpeed Insights</a> &mdash; check and improve page speed</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://validator.w3.org" target="_blank" rel="noopener noreferrer">W3C Validator</a> &mdash; check pages for HTML errors</li>
		<li><input type="checkbox" class="smc-check"> <a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener noreferrer">Rich Results Test</a> &mdash; validate structured data</li>
		</ul>
		</div><!-- /smc-checklist -->
	</div><!-- /Checklist tab -->
	
	<div id="Help" class="<?php echo esc_attr('tabcontent') ?>">
		
		
		
		
	
	<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Installation', 'seo-marketing-checklist') ?></h1> 
		
    
	<p style="<?php echo esc_attr('color:#4d4d4d; font-size: 17px;') ?>"><strong>Option 1.</strong> Upload, install and then activate the plugin through the wordpress dashboard <br><br>
	<strong>Option 2.</strong> Extract and upload the zip files contents directly to the directory /wp-content/plugins/seo-marketing-checklist and then go to the installed plugins page in your WordPress dashboard and activate the plugin.<br><br>
		
</p>
	
	</div>
	
	
<div id="About" class="<?php echo esc_attr('tabcontent') ?>">
		
 <h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('About', 'seo-marketing-checklist') ?></h1> 
<p style="<?php echo esc_attr('color:#4d4d4d; font-size: 17px;') ?>">
	
<strong>Press release distribution services</strong>
	<br>
Find the best press release distribution services available online. Distribute your press release top news outlets. Submit a press release to AP News, Yahoo Finance, USA Today, Business Insider or Digital Journal.
<br><br>
<strong>Graphic design services</strong>
	<br>
Hire a graphic designer to create an Ad graphic for your next press release. High quality banner ad design services available online. Multiple color and text variations for split testing and optimizing conversions - Ad Design Services - Conversion optimization services
<br><br>
	<strong>Copy writing services</strong>
	<br>
Increase views of your press release with unique and well written content.
Copy Writing Services - Online press release writing services
<br><br>

<img width="70%" src="<?php echo esc_url(SEOMARKETINGCHECKLIST_URL); ?>assets/wire-access.png">
	</p>
	
	
</div>

<script>
	
function openTabs(evt, tabsName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(tabsName).style.display = "block";
  evt.currentTarget.className += " active";
}
document.getElementById("defaultOpen").click();
	var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    /* Toggle between adding and removing the "active" class,
    to highlight the button that controls the panel */
    this.classList.toggle("active");

    /* Toggle between hiding and showing the active panel */
    var panel = this.nextElementSibling;
    if (panel.style.display === "block") {
      panel.style.display = "none";
    } else {
      panel.style.display = "block";
    }
  });
}

// Marketing checklist: save progress in the browser (localStorage) and show
// a running completion count.
(function () {
	var storageKey = 'smcChecklistProgress';
	var checks = document.querySelectorAll('.smc-check');
	if (!checks.length) { return; }
	var saved = {};
	try { saved = JSON.parse(window.localStorage.getItem(storageKey) || '{}'); } catch (e) { saved = {}; }
	function indexKey(box) {
		var list = box.closest('ul');
		var listIndex = Array.prototype.indexOf.call(document.querySelectorAll('.smc-list'), list);
		var itemIndex = Array.prototype.indexOf.call(list.querySelectorAll('.smc-check'), box);
		return listIndex + '-' + itemIndex;
	}
	function updateProgress() {
		var boxes = document.querySelectorAll('.smc-check');
		var done = 0;
		boxes.forEach(function (b) { if (b.checked) { done++; } });
		var bar = document.getElementById('smc-progress-count');
		if (bar) { bar.textContent = done + ' of ' + boxes.length + ' completed'; }
	}
	checks.forEach(function (box) {
		var key = indexKey(box);
		if (saved[key]) {
			box.checked = true;
			var li = box.closest('li');
			if (li) { li.classList.add('smc-done'); }
		}
		box.addEventListener('change', function () {
			var li = box.closest('li');
			if (li) { li.classList.toggle('smc-done', box.checked); }
			var state = {};
			document.querySelectorAll('.smc-check').forEach(function (b) {
				state[indexKey(b)] = b.checked;
			});
			try { window.localStorage.setItem(storageKey, JSON.stringify(state)); } catch (e) {}
			updateProgress();
		});
	});
	var counter = document.createElement('p');
	counter.className = 'smc-progress';
	counter.id = 'smc-progress-count';
	var wrap = document.querySelector('.smc-checklist');
	if (wrap) { wrap.appendChild(counter); }
	updateProgress();
})();
</script>
   
</body>
</html> 


<?php }

	public function seomarketingchecklist_settings_page_init() {
		register_setting(
			'seomarketingchecklist_settings_option_group', // option_group
			'seomarketingchecklist_settings_option_name', // option_name
			array( $this, 'seomarketingchecklist_settings_sanitize' ) // sanitize_callback
		);

		add_settings_section(
			'seomarketingchecklist_settings_setting_section', // id
			'Settings', // title
			array( $this, 'seomarketingchecklist_settings_section_info' ), // callback
			'seomarketingchecklist_settings-admin' // page
		);

		add_settings_field(
			'textinputs_0', // id
			'textinputs', // title
			array( $this, 'textinputs_0_callback' ), // callback
			'seomarketingchecklist_settings-admin', // page
			'seomarketingchecklist_settings_setting_section' // section
		);
	}

	public function seomarketingchecklist_settings_sanitize($input) {
		$sanitary_values = array();
		if ( isset( $input['textinputs_0'] ) ) {
			$sanitary_values['textinputs_0'] = sanitize_text_field( $input['textinputs_0'] );
		}

		return $sanitary_values;
	}

	public function seomarketingchecklist_settings_section_info() {
		
	}

	public function textinputs_0_callback() {
		printf(
			'<input class="regular-text" type="text" name="seomarketingchecklist_settings_option_name[textinputs_0]" id="textinputs_0" value="%s">',
			isset( $this->seomarketingchecklist_settings_options['textinputs_0'] ) ? esc_attr( $this->seomarketingchecklist_settings_options['textinputs_0']) : ''
		);
	}

}
if ( is_admin() )
	$seomarketingchecklist_settings = new seomarketingchecklist_adminoptions();
