<div class="pesquisar-sidebar">
	<p class="OS-40-9-3 tt-pesquisa-sidebar">Pesquisas</p>
	<?php get_search_form(); ?>	
</div>
<div class="categorias-sidebar">
	<p class="tt-categoria-sidebar OS-40-9-3">Categorias</p>
	<?php echo wp_list_categories(
		array(
			'title_li'  => __( '' )
		)
	); ?>
</div>
<div class="mais-lidas">
	<p class="OS-40-9-3 tt-mais-lidas-sidebar">Notícias Mais Acessadas</p>
	<?php query_posts('meta_key=post_views_count&posts_per_page=5&orderby=meta_value_num&order=DESC'); ?>
	<?php if (have_posts()) : ?>
		<?php while (have_posts()) : the_post();?>
			

			<div>
				<a href="<?php echo the_permalink() ?>" class="OS-30-7-4"><?php echo the_title(); ?></a>
				<a href="<?php echo the_permalink() ?>" class="OS-25-4-1"><?php echo the_excerpt(); ?></a>
				<a href="" class="OS-30-4-3">Leia +</a>
				<br><br>
			</div>


		<?php endwhile; ?>
	<?php endif; ?>
	<?php wp_reset_query(); ?>
</div>