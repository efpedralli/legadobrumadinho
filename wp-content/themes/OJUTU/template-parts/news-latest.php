
<?php query_posts('posts_per_page=6'); ?>
<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<?php echo the_post_thumbnail(); ?>
		<a href="<?php echo the_permalink() ?>"><?php echo the_title(); ?></a>
		por: <?php the_author();?>		
	<?php endwhile?>
<?php endif; ?>
