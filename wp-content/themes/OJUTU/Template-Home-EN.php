<?php /* Template Name: Home EN*/ ?>
<?php get_header(); ?>

<?php get_template_part('template-parts/banner-editavel'); ?>
<div class="section tarja-whatsapp"></div>
<a class="whatsapp-home" target="_blank" href="<?php the_field('whatsapp', 'option'); ?>">
	<img  src="/onejutu/imagens/WHATSAPP.svg" alt="">
</a>
<?php get_template_part('template-parts/quem-somos'); ?>
<?php get_template_part('template-parts/servicos'); ?>
<?php get_template_part('template-parts/portfolio-editavel'); ?>
<?php get_template_part('template-parts/depoimentos'); ?>
<div class="section index">
	<div class="content index-content">
		<h2 class="tt-blog-home OS-60-7-3"><?php the_field('item_6', 'option'); ?></h2>
		<div class="grid-3 grid-news-home">
			<?php query_posts('posts_per_page=3'); ?>
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part('template-parts/content', 'index'); ?>
				<?php endwhile; ?>
			<?php endif; ?>
			<?php wp_reset_query(); ?>
		</div>
		<div>
			<a href="<?php echo get_site_url();?>/blog" class="btn-blog-home OS-30-0-7">Postagens anteriores</a>
		</div>
	</div>
</div>
<div class="section orange">
	
</div>
<div class="section mapa">
	
</div>
<div class="section formulario" id="<?php the_field('item_7', 'option'); ?>">
	<div class="content formulario-content">
		<p class="tt-formulario OS-60-7-3"><?php the_field('item_7', 'option'); ?></p>
		<div class="grid-2 grid-endereco">
			<div>
				<p class="telefone OS-40-9-4"><?php the_field('telefone', 'option'); ?></p>
				<p class="email OS-25-1-4"><?php the_field('email', 'option'); ?></p>
			</div>
			<div>
				<p class="tt-endereco OS-30-7-4">Endereço</p>
				<p class="endereco OS-25-1-4"> <?php the_field('endereco', 'option'); ?></p>
				<p class="endereco OS-25-1-4"> <?php the_field('endereco_2', 'option'); ?></p>
			</div>
		</div>
		
		<?php echo do_shortcode('[contact-form-7 id="45" title="Formulário de contato 1"]')?>
	</div>
</div>


<?php get_footer(); ?>

<style type="text/css">
.telefone, .e-mail{
	text-align: right;
}
.tt-endereco, .endereco{
	text-align: left;
}
.grid-endereco{
	grid-gap: 4%;
}
</style>