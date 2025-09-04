<?php /* Template Name: Blog*/ ?>
<?php get_header();?>

<div class="section banner-blog"></div>
<div class="section intro-blog">
	<div class="content intro-blog-content">
		<h1 class="tt-index OS-60-7-3"><?php the_title();?></h1>
		<div class="">
			<div class="OS-25-1-4 excpt-index"><?php echo get_field('subtitulo');?></div>
		</div>
	</div>
</div>
<div class="section index">
	<div class="content index-content grid-3">

		<?php $traducao = get_field('traducao', get_the_ID()); 
		$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1; ?>
		<?php 
		$args = array(
			'numberposts'	=> -1,
			'posts_per_page' => 6, 
			'meta_key'		=> 'traducao',
			'meta_value'	=> $traducao, 
			'paged' => $paged
		);

		$the_query = new WP_Query( $args );

		?>
		<?php if( $the_query->have_posts() ): ?>				
			<?php while( $the_query->have_posts() ) : $the_query->the_post(); ?>
				<?php get_template_part('template-parts/content', 'index'); ?>
			<?php endwhile; ?>
		<?php endif; ?>
		
	</div>
	<div class="pagination">

		<?php 
		echo paginate_links( array(
			'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
			'total'        => $the_query->max_num_pages,
			'current'      => max( 1, get_query_var( 'paged' ) ),
			'format'       => '?paged=%#%',
			'show_all'     => false,
			'type'         => 'plain',
			'end_size'     => 2,
			'mid_size'     => 1,
			'prev_next'    => true,
			'prev_text'    => sprintf( '<i></i> %1$s', __( '<', 'text-domain' ) ),
			'next_text'    => sprintf( '%1$s <i></i>', __( '>', 'text-domain' ) ),
			'add_args'     => false,
			'add_fragment' => '',
		) );
		?>
		<?php wp_reset_query(); ?>
	</div>
</div>

<style>
	.index{
		background-color: white;
		padding: 0 0 calc(var(--v)*100px);
	}
</style>

<?php get_footer();?>
<style>
	.banner-blog{
		background-image: url('/onejutu/imagens/banner-blog.jpg');
		background-size: cover;
		background-position: center;
		width: 100%;
		height: calc(var(--v)*400px);
	}	
	.tt-index{
		text-align: center;
		padding: calc(var(--v)*35px) 0 calc(var(--v)*10px) 0;
	}
	.excpt-index{
		text-align: center;
		padding-bottom: calc(var(--v)*35px);
	}
</style>