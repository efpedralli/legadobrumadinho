<?php get_header();?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/layouts/style-blog.css">
<div class="section banner-archive"></div>
<div class="section archive">
	<div class="content archive-content grid-70p">
		<div>
			<div class="archive-header">
			<?php 
			if ( have_posts() ) : 
				the_archive_title( '<h1 class="page-title M-40-8-7">', '</h1>' );
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>
			</div>
			<div class="archive-index">
				<?php while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content-archive' );
				endwhile;

				?>
			</div>
			<?php the_posts_pagination( array(
				'prev_text' => ( '<' ),
				'next_text' => ( '>' ),
				'screen_reader_text' => ( ' ' )
			)
		); 
		endif;
		?>
		</div>
		<div>
			<?php get_sidebar();?>

		</div>
		
	</div>
</div>
<?php get_footer();?>
<style>
.page-title{
	padding: calc(var(--v)*110px) 0 calc(var(--v)*10px) 0;
}

</style>