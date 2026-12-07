<?php get_header(); ?>

		<?php get_sidebar(); ?>
		<?php
		$sidebar_page_id = get_the_ID();
		$has_picture_column = $sidebar_page_id != 1121;
		?>

		<div id="content"<?php if ( ! $has_picture_column ) echo ' class="content-wide"'; ?>>
			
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

		<div id="side_pictures"<?php if ( ! $has_picture_column ) echo ' hidden="hidden"'; ?>>
			<?php if ($sidebar_page_id == 4): ?>
				<!-- on first page show "Termine" -->

				<?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar('sidebar2-make-not-exists') ) : ?>
					<!--<p>Kann keine Termine anzeigen!</p>-->
				<?php endif; ?>

			<?php elseif ($has_picture_column): /* on all page except "termine" show the random pics */ ?>
				<?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar('sidebar3') ) : ?>
					<p>Entschuldigung, keine Bilder verf&uuml;gbar!</p>
				<?php endif; ?>
			<?php endif; ?>
		</div> <!-- side_pictures -->

<?php get_footer(); ?>
