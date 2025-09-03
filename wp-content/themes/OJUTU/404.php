<?php
get_header();
?>
<div class="section">
	<div class="conteudos">
	<h1><?php esc_html_e( 'PÁGINA NÃO ENCONTRADA', 'blank' ); ?></h1>
	<h2><?php esc_html_e( 'Retorne para a Home ou faça uma pesquisa', 'blank' ); ?></h2>
	<?php get_search_form(); ?>
	</div>
</div>
	
<?php
get_footer();
