<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" <?php language_attributes(); ?>>
	<head profile="http://gmpg.org/xfn/11">
		<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		
		<title><?php bloginfo('name'); ?> <?php the_title(' - '); ?></title>
		<link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" type="text/css" media="screen,projection" />
		
		<!--<link rel="stylesheet" href="" type="text/css" media="print" />-->
		
		<link rel="alternate" type="application/rss+xml" title="<?php printf('%s RSS Feed', get_bloginfo('name')); ?>" href="<?php bloginfo('rss2_url'); ?>" />
		<link rel="alternate" type="application/atom+xml" title="<?php printf('%s Atom Feed', get_bloginfo('name')); ?>" href="<?php bloginfo('atom_url'); ?>" />
		
		<?php wp_head(); ?>
</head>
<body>
	<div id="page">
		<div id="mobile-header">
			<strong>Musikverein Vilsingen e.V.</strong>
			<span>Gegründet 1909</span>
		</div>
