
<div class="blog-callout-wrapper">

	<h2><a href="<?php echo get_permalink()?>"><?php the_title();?></a></h2> 	<!-- Título com link --> 
	<h3><?php echo the_excerpt();?></h3> 											<!-- Resumo -->
	<img src="<?php the_post_thumbnail_url();?>" alt="">						<!-- Imagem destacada -->
	<p class="blog-callout-date"><?php echo get_the_date();?></p>											<!-- Data -->
	<p class="blog-callout-author"><?php the_author();?></p>												<!-- Autor -->

	<?php $tag_list = get_the_tag_list( '<ul class="blog-callout-tags"><li>', ', </li> <li>', '</li></ul>' ); // Lista de tags
	if ( $tag_list && ! is_wp_error( $tag_list ) ) { echo $tag_list; } ?> 							 

	<?php echo get_the_category_list(); ?>  <!-- Lista de categorias -->

</div>



<style>
	.blog-callout-wrapper{}
	.blog-callout-wrapper h2{}
	.blog-callout-wrapper h3{}
	.blog-callout-wrapper img{}
	.blog-callout-date{}
	.blog-callout-author{}
	.blog-callout-tags{}
	.blog-callout-tags ul{}
	.blog-callout-tags ul li{}
	.blog-callout-tags ul li a{}
	.post-categories li{}
	.post-categories li a{}
</style>