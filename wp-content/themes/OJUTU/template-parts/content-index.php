<div class="index-post">
	<div class="home-thumbnail img-bg" style="background-image:url('<?php echo the_post_thumbnail_url(); ?>');"></div>
	<a href="<?php the_permalink(); ?>">
		<?php the_title('<h3 class="OS-30-7-3 tt-news-home">','</h3>');?>		
	</a>
	
	<div class="index-post-excerpt OS-25-1-4"><?php the_excerpt();?></div>
	<a class="OS-30-7-3 leia-mais" href="<?php echo the_permalink() ?>">Leia +</a>
</div>


