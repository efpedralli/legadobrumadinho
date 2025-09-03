<?php /* Template Name: Home*/ ?>
<?php get_header(); ?>

<?php get_template_part('template-parts/banner-editavel'); ?>
<div class="section tarja-whatsapp"></div>
<!--a class="whatsapp-home" target="_blank" href="/imagens/CARTILHA_SEGURANÇA_NO_TRABALHO.pdf">
	<p class="OS-25-0-4 cartilha">Cartilha de segurança no trabalho</p>
</a-->
<?php get_template_part('template-parts/quem-somos'); ?>
<div class="section index">
	<div class="content index-content">
		<h2 class="tt-blog-home OS-60-7-3"><?php the_field('item_6', 'option'); ?></h2>
		<?php get_template_part('template-parts/slider-blog')?>
		<a class="OS-30-7-3 leia-mais" href="/blog/">Leia todas as notícias</a>
	</div>
</div>
<div class="section videos">
	<div class="content videos-content">
		<p class="OS-60-7-3 tt-videos">VIDEOS</p>
		<?php get_template_part('template-parts/videos'); ?>
	</div>
</div>

<?php get_template_part('template-parts/portfolio-editavel'); ?>
<?php get_template_part('template-parts/depoimentos'); ?>

<?php get_template_part('template-parts/servicos'); ?>
<div class="section mapa">

</div>
<div class="section formulario" id="<?php the_field('item_7', 'option'); ?>">
	<div class="content formulario-content">
		<p class="tt-formulario OS-60-7-3">
			<?php $traducao = get_field('traducao', get_the_ID());
			if ($traducao == 'Português') {
				the_field('item_7', 'option'); 
			} if ($traducao == 'Inglês') {
				the_field('item_7_en', 'option');
			} if ($traducao == 'Espanhol') {
				the_field('item_7_en', 'option');
			}?>

		</p>
		<div class="grid-2 grid-endereco">
			<div>
				<p class="telefone OS-40-9-4"><?php the_field('telefone', 'option'); ?></p>
				<p class="email OS-20-1-4"><?php the_field('email', 'option'); ?></p>
			</div>
			<div>
				<p class="tt-endereco OS-30-7-4">Endereço</p>
				<p class="endereco OS-20-1-4"> <?php the_field('endereco', 'option'); ?></p>
				<p class="endereco OS-20-1-4"> <?php the_field('endereco_2', 'option'); ?></p>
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
	.tt-videos{
		text-align: center;
		padding: 0 0 calc(var(--v)*50px) 0;
	}
</style>