<?php get_header();?>

<div class="section banner-blog"></div>
<div class="section intro-blog">
	<div class="content intro-blog-content">
		<h1 class="tt-index OS-60-7-3">BLOG</h1>
		<div class="">
			<p class="OS-25-1-4 excpt-index"><?php echo get_field('subtitulo', get_the_ID());?>
			Hoje um acidente de trabalho pode ser evitado: amanhã pode ser tarde</p>


		</div>
	</div>
</div>
<div class="section index">
	<div class="content index-content grid-3">

		<?php $traducao = get_field('traducao', get_the_ID()); ?>
		<?php 
		$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
		$offset = $paged * 6 - 6;

		$args = array(
			'numberposts'	=> -1,
			'meta_key'		=> 'traducao',
			'meta_value'	=> $traducao,
			'offset'		=> $offset,
			
		);

		$the_query = new WP_Query( $args );

		?>
		<?php if( $the_query->have_posts() ): ?>				
			<?php while( $the_query->have_posts() ) : $the_query->the_post(); ?>
				<?php get_template_part('template-parts/content', 'index'); ?>
			<?php endwhile; ?>
		<?php endif; ?>
		
	</div>
	<div>
		<?php the_posts_pagination( array(
			'prev_text' => ( '<' ),
			'next_text' => ( '>' ),
			'screen_reader_text' => ( ' ' )
		)); ?>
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