<?php
/**
 * Seo Marketing Checklist
 *
 * Plugin Name:       Seo Marketing Checklist
 * Plugin URI:        https://pressreleasereviews.com/contact-us
 * Description:       Seo Marketing Checklist is a simple checklist you can use to easily advertise and promote your website.
 * Version:           2.2
 * Author:            lightimagemedia
 * Author URI:        https://pressreleasereviews.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       seo-marketing-checklist
 * Domain Path:       /languages
 * Requires at least: 5.4
 * Requires PHP: 5.2.4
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
define("SEOMARKETINGCHECKLIST_VERSION","2.2"); 

/**
 * Debug Mode
 **/

define("SEOMARKETINGCHECKLIST_DEBUG",false);  //change false for distribution


/**
 * Base Class Plugin
 * @author lightimagemedia
 *
 * @access public
 * @version 2.2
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
			'SEO Marketing Checklist', // page_title
			'SEO Marketing Checklist', // menu_title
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

	table {
  width:100%;
	font-size:20px;
	font-weight:bold;
}
table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
th, td {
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
	
	
</style>
</head>
<body>

	<br><br>
	
	<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('SEO Marketing Checklist', 'seo-marketing-checklist') ?></h1> 
	
	<br><br>

	<div class="<?php echo esc_attr('tab') ?>">
		

	<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('Checklist') ?>')" id="defaultOpen">Checklist</button>
  
			<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('Help') ?>')" id="defaultOpen">Plugin Installation</button>
		
		
	<button class="<?php echo esc_attr('tablinks') ?>" onclick="openTabs(<?php echo esc_attr('event') ?>, '<?php echo esc_attr('About') ?>')">About Press Release Reviews</button>
		
	</div>
	
	
	
	<div id="Checklist" class="<?php echo esc_attr('tabcontent') ?>">
	<br>



	
<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Keyword Monitoring Tools', 'seo-marketing-checklist') ?></h1> 

	<table id="t01">
		
	<br>	
  <tr>
    <th>URL</th>
    <th></th> 
    <th></th>
  </tr>
		
		
  <tr>
    <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://search.google.com/search-console" target="_blank">' . esc_html__( 'Google Search Console', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
    <td></td> 
    <td></td>
  </tr>
		
		
  <tr>
	  <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://www.bing.com/toolbox/webmaster/" target="_blank">' . esc_html__( 'Bing Webmaster Tools', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>
		
		
	
		
		
</table>
		
	
	
	
	
	<br>
		<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Backlink Checking Tools', 'seo-marketing-checklist') ?></h1> 

	<table id="t01">
		
	<br>	
  <tr>
    <th>URL</th>
    <th></th> 
    <th></th>
  </tr>
		
		
  <tr>
	  <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://openlinkprofiler.org" target="_blank">' . esc_html__( 'Openlinkprofiler.org', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>
		
		
  <tr>
	  <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://ahrefs.com/backlink-checker" target="_blank">' . esc_html__( 'Ahrefs.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>
		
		
	
		
		
</table>
	
	
	
	
	
	
	<br>
	<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Social Bookmarking and Automated Posting Tools', 'seo-marketing-checklist') ?></h1> 

	<table id="t01">
		
	<br>	
  <tr>
    <th>URL</th>
    <th></th> 
    <th></th>
  </tr>
		
		
  <tr>
	  <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Onlywire.com" target="_blank">' . esc_html__( 'Onlywire.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
    <td></td> 
    <td></td>
  </tr>
		
		
  <tr>
	  <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Buffer.com" target="_blank">' . esc_html__( 'Buffer.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>
		
		
	
		
		
</table>
	
	
	
	
		<br>
<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Business Listings and Local Map Citation Websites', 'seo-marketing-checklist') ?></h1> 
<br>

	<table id="t01">
		
		
  <tr>
    <th>URL</th>
    <th></th> 
    <th></th>
  </tr>
		
		
  <tr>
	   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://yellowpages.com" target="_blank">' . esc_html__( 'Yellow Pages', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>
		
		
  <tr>
	   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://superpages.com" target="_blank">' . esc_html__( 'Super Pages', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>
		
		  <tr>
			   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://appleid.apple.com/account#!&page=create" target="_blank">' . esc_html__( 'Apple Maps', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
    <td></td> 
    <td></td>
  </tr>
		
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://business.google.com/create" target="_blank">' . esc_html__( 'Google My Business', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>	
				
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Yelp.com" target="_blank">' . esc_html__( 'Yelp.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
  <td></td> 
    <td></td>
  </tr>	
		
				
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://angieslist.com" target="_blank">' . esc_html__( 'Angieslist.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>	
		
		
						
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Mapquest.com" target="_blank">' . esc_html__( 'Mapquest.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
    <td></td> 
    <td></td>
  </tr>	
		
		
</table>
	
	
	
	
	
	
	<br>
<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Press Release Distribution Sites', 'seo-marketing-checklist') ?></h1> 
<br>

	<table id="t01">
		
		
  <tr>
    <th>URL</th>
    <th>Free</th> 
    <th>Paid</th>
  </tr>
		
		
  <tr>
	   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://pressreleasereviews.com" target="_blank">' . esc_html__( 'pressreleasereviews.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td>Yes</td> 
    <td>Yes</td>
  </tr>
		
		
  <tr>
	   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Marketpressrelease.com" target="_blank">' . esc_html__( 'Marketpressrelease.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td>Yes</td> 
    <td>Yes</td>
  </tr>
		
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://prlog.org" target="_blank">' . esc_html__( 'Prlog.org', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td>Yes</td> 
    <td>Yes</td>
  </tr>	
				
		
	  <tr>
		  
    <td>-----</td>
    <td>No</td> 
    <td>Yes</td>
  </tr>	
		
				
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://www.briefingwire.com" target="_blank">' . esc_html__( 'Briefingwire.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
    <td>No</td> 
    <td>Yes</td>
  </tr>	
		
		
</table>

	
	
	
	<br>
<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Social Bookmarking Posting Websites', 'seo-marketing-checklist') ?></h1> 
<br>

	<table id="t01">
		
		
  <tr>
    <th>URL</th>
    <th></th> 
    <th></th>
  </tr>
		
		
  <tr>
	   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Plurk.com" target="_blank">' . esc_html__( 'Plurk.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>
		
		
  <tr>
    <td>-------</td>
    <td></td> 
    <td></td>
  </tr>
		
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Slashdot.com" target="_blank">' . esc_html__( 'Slashdot.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
    <td></td> 
    <td></td>
  </tr>	
				
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Instapaper.com" target="_blank">' . esc_html__( 'Instapaper.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
  <td></td> 
    <td></td>
  </tr>	
		
				
		
	  <tr>
		   <td>	
		
		<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'Link:  %s', 'seo-marketing-checklist' ),
    '<a href="https://Slashdot.com" target="_blank">' . esc_html__( 'Slashdot.com', 'seo-marketing-checklist' ) . '</a>' ); ?>
	  
	  </td>
   <td></td> 
    <td></td>
  </tr>	
		
		
</table>
	

 </div>

	
	<div id="Help" class="<?php echo esc_attr('tabcontent') ?>">
		
		
		
		
	
	<h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('Installation', 'seo-marketing-checklist') ?></h1> 
		
    
	<p style="<?php echo esc_attr('color:#4d4d4d; font-size: 17px;') ?>">1.Unzip and Upload seo-marketing-checklist.zip to the /wp-content/plugins/ directory<br><br>

	2. Activate the plugin through the ‘Plugins’ menu in WordPress<br><br>
		
		For plugin support please contact Press Release Reviews at anytime through our website or email. 
<br><br>
</p>
	
	</div>
	
	
<div id="About" class="<?php echo esc_attr('tabcontent') ?>">
		
 <h1 style="<?php echo esc_attr('color:#4d4d4d; font-size:33px; font-weight:bold;') ?>"><?php esc_html_e('About', 'seo-marketing-checklist') ?></h1> 
<p style="<?php echo esc_attr('color:#4d4d4d; font-size: 17px;') ?>">
	
	
	<strong>Press Release Distribution Services - Next Day News Distribution Services - 24/7 Support Team</strong>
<br>
Distribute your press release top news outlets, including Yahoo Finance, AP News, Digital Journal and more. Full distribution reports provided in pdf format same day of publication. Sign up now and publish anytime. Excellent 24/7 Fast Support. Press Release Writing & Design Services Available – 24 Hour Customer Support Team – Schedule & Publish as early as tomorrow.
<br><br>
<strong>Graphic Design & High Quality Banner AD Design Services</strong>
<br>
Start your graphic design project today with Press Release Reviews. We provide multiple Concepts, text/Content Variations, AD & Color Variations. Optimized sales graphics to help increase website conversion rates. Hire a designer to quickly complete your next AD or next graphic design project anytime. 
<br><br>
<strong>Copy Writing Services</strong>
<br>
Hire a copy writer now to quickly write the content for your press release. Press release copy writing services. – Increase conversions and views of your press release with unique and well written press release content. SEO copy writing, keyword research, keyword targeted urls. Unlimited Revisions · Original Content – Excellent, Fast 24×7 Customer Support.
<br><br>
<?php echo sprintf(
	/* translators: %s: Link */
    esc_html__( 'To learn more about all of the services we offer, please visit our website online at   %s', 'seo-marketing-checklist' ),
    '<a href="https://pressreleasereviews.com" target="_blank">' . esc_html__( 'https://pressreleasereviews.com', 'seo-marketing-checklist' ) . '</a>' ); ?> 
	
	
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
