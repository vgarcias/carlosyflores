<?php
/**
 * The default template for displaying content list of posts/search
 *
 * @package required+ Foundation
 * @since required+ Foundation 0.3.0
 */
?>
	<!-- START: content.php -->

	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
	<div class="content-item">
	<div class="row">
		<div class="four columns">
		<?php 
		 if ( has_post_thumbnail()) {
		   $large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large');
		   echo '<a href="#" title="' . the_title_attribute('echo=0') . '"  class="th" data-reveal-id="modal_' . get_post_thumbnail_id() . '">';
		   the_post_thumbnail('thumbnail');
		   echo '</a>';		   
		 }
		 ?>
		</div>
		<div class="eight columns">
		<header class="entry-header">
			<h3 class="entry-category">
			<?php 
			$category = get_the_category(); 
			if($category[0]){
			echo '<a href="'.get_category_link($category[0]->term_id ).'">'.$category[0]->cat_name.'</a>';
			}
			?></h3>
			<h4 class="entry-title">
				<a href="<?php the_permalink(); ?>" title="<?php echo esc_attr( sprintf( __( 'Permalink to %s', 'requiredfoundation' ), the_title_attribute( 'echo=0' ) ) ); ?>" rel="bookmark"><?php the_title(); ?></a>
			</h4>

		</header><!-- .entry-header -->
		<?php if ( is_search() ) : // Only display Excerpts for Search ?>
		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div><!-- .entry-summary -->
		<?php else : ?>
		<div class="entry-content">
			<?php the_excerpt(); ?>
			<?php wp_link_pages( array( 'before' => '<div class="page-link"><span>' . __( 'Pages:', 'requiredfoundation' ) . '</span>', 'after' => '</div>' ) ); ?>
		</div><!-- .entry-content -->
		<?php endif; ?>
		
		</div></div>
	</div>	
	</article><!-- #post-<?php the_ID(); ?> -->
		<?php 
			 if ( has_post_thumbnail()) {
			   $large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large');
			   echo '<div id="modal_' . get_post_thumbnail_id() . '" class="reveal-modal [x-large, large, medium, small]">';
			   echo '<img src="' . $large_image_url[0] . '">';
			   echo '<a class="close-reveal-modal">&#215;</a>';
			   echo '</div>';	   
			 }
		?>		
	<script type="text/javascript">
		$('#modal_<?php echo get_post_thumbnail_id(); ?>').insertAfter('body');
	
	</script>
	

	<!-- END: content.php -->