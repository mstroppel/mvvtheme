<?php get_header(); ?>

		<?php get_sidebar(); ?>

		<?php /* important for layout: insert div#side_pictures before div#content!!!! */ ?>
		<div id="side_pictures">
			<?php if ($post->ID == 4): ?>
				<!-- on first page show "Termine" -->
				
				<?php 	/* Widgetized sidebar, if you have the plugin installed. */
						if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar('sidebar2-make-not-exists') ) : ?>
						<!-- if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar('sidebar2') ) : ?> -->
					
					<!--<p>Kann keine Termine anzeigen!</p>-->
					
				<?php endif; ?>
			
			<?php elseif ($post->ID != 1121): /* on all page except "termine" show the random pics */ ?>
			
				<?php 	/* Widgetized sidebar, if you have the plugin installed. */
						if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar('sidebar3') ) : ?>
					
					<p>Entschuldigung, keine Bilder verf&uuml;gbar!</p>
					
				<?php endif; ?>
        
			<?php endif; ?>
			
		</div> <!-- side_pictures -->

		<div id="content">
			
			<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
				
				<?php if ($post->ID == 4) { ?>
				<!-- show a different title on first page -->
				
					<h1 class="h_underlined">Willkommen beim Musikverein Vilsingen</h1>
				
				<?php } elseif ($post->ID == 28) { ?>
					<!-- show bookmarks on page 28 -->
					<?php the_title('<h1 class="h_underlined">', '</h1>'); ?>
					<?php wp_list_bookmarks(); ?>
				
				<?php } else { ?>
				
					<?php the_title('<h1 class="h_underlined">', '</h1>'); ?>
				
				<?php } // end if page ID ?>
				
				<?php the_content(); ?>
			
			<?php endwhile; else: ?>
			
			Entschuldigung. Keine Daten gefunden!
			
			<?php endif; ?>

		</div> <!-- end content -->

<?php get_footer(); ?>
