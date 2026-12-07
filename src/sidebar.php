

		<div id="sidebar">
			
			<?php /*the_title('<h1>', '</h1>'); */?>
			<ul>
				<?php 	/* Widgetized sidebar, if you have the plugin installed. */
						if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar('sidebar1') ) : ?>
					
					<?php wp_list_pages(); ?>
					
				<?php endif; ?>
			</ul>
		</div> <!-- sidebar -->
