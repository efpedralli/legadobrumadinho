<?php /* Template Name: Home*/ ?>
<?php get_header(); ?>

<?php get_template_part('template-parts/banner-editavel'); ?>
<div class="section tarja-whatsapp"></div>
<!--a class="whatsapp-home" target="_blank" href="/imagens/CARTILHA_SEGURANÇA_NO_TRABALHO.pdf">
	<p class="OS-25-0-4 cartilha">Cartilha de segurança no trabalho</p>
</a-->

<div class="section quem-somos" id="<?php the_field('item_2'); ?>">
	<div class="content quem-somos-content grid-2">
		<div>
			<div class="img-quem-somos" style="background-image: url('<?php the_field('s1_imagem');?>')"></div>
		</div>
		<div class="box-txt-quem-somos">
			<p class="title-quem-somos OS-40-7-4 " ><?php the_field('s1_titulo')?></p>
			<div class="content-quem-somoss OS-25-1-4"><?php the_field('s1_texto')?></div>
		</div>
		
	</div>
</div>

<div class="section index">
	<div class="content index-content">
		<h2 class="tt-blog-home OS-60-7-3"><?php the_field('s2_titulo'); ?></h2>
		<p class="OS-30-7-4" style="text-align:center"><?php the_field('s2_descricao');?></p>
		<?php get_template_part('template-parts/slider-blog')?>
		<a class="OS-30-7-3 leia-mais" href="/blog/"><?php the_field('chamada_blog');?></a>
	</div>
</div>
<div class="section videos">
	<div class="content videos-content " style="text-align:center">
		<p class="OS-60-7-3 tt-videos"><?php the_field('s3_titulo');?></p>
		<p class="OS-30-7-4" style="text-align:center"><?php the_field('s3_descricao');?></p>
		<?php get_template_part('template-parts/videos'); ?>
	</div>
</div>

<?php get_template_part('template-parts/portfolio-editavel'); ?>
<?php get_template_part('template-parts/depoimentos'); ?>
<?php get_template_part('template-parts/servicos'); ?>
<div class="section mapa">

</div>
<div class="section formulario" id="<?php the_field('item_7', 7); ?>">
	<div class="content formulario-content">
		<p class="tt-formulario OS-60-7-3">
			<?php 
				the_field('s7_titulo'); 
			?>

		</p>
		<div class="grid-2 grid-endereco">
			<div>
				<p class="telefone OS-40-9-4"><?php the_field('s7_esquerda'); ?></p>
			</div>
			<div>
				<p class="e-mail OS-40-9-4"><?php the_field('s7_direita'); ?></p>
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