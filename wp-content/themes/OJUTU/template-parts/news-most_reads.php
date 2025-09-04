<?php query_posts('meta_key=post_views_count&posts_per_page=5&orderby=meta_value_num&order=DESC'); ?>
	<?php if (have_posts()) : ?>
		<?php while (have_posts()) : the_post();?>
			
			<!-- Formatar conforme design  -->
			<?php echo the_post_thumbnail(); ?>
			<a href="<?php echo the_permalink() ?>"><?php echo the_title(); ?></a>
			por: <?php the_author();?>
			<!-- END -->

		<?php endwhile; ?>
	<?php endif; ?>
<?php wp_reset_query(); ?>
