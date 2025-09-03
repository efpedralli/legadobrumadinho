<?php get_header();?>
<div class="section banner-archive"></div>
<div class="section busca-resultados">
	<div class="busca-resultados-content content grid-70p">
		<?php if ( have_posts() ) : ?>
			<div>
				<h1 class="tt-pesquisa M-40-8-7">Resultados da pesquisa por "<?php get_search_query(); ?> "</h1>
				<?php while ( have_posts() ) : the_post(); ?>
					<div>
						<?php get_template_part('template-parts/content-archive'); ?>
					</div>
				<?php endwhile;
				the_posts_navigation();?>
			</div>
			<?php else : ?>
				<div>
					<h1 class="tt-pesquisa M-40-8-7">Nenhum resultado encontrado para "<?php get_search_query(); ?>"</h1>
					<p> Tente novamente com outras palavras</p>
				</div>
			<?php endif;?>
			<div>
				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
	<?php get_footer(); ?>