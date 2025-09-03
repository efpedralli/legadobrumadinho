<div class="index-post-archive grid-2">
	<div>
		<div class="home-thumbnail-archive img-bg" style="background-image:url('<?php echo the_post_thumbnail_url(); ?>');"></div>
	</div>
	<div>
		<a href="<?php the_permalink(); ?>">
			<?php the_title('<h2 class="index-post-title-archive OS-30-7-3">','</h1>');?>		
		</a>

		<div class="index-post-excerpt-acrchive OS-25-1-4"><?php the_excerpt();?></div>
		<a class="leia-mais-archive-1 OS-30-9-7" href="<?php echo the_permalink() ?>">Leia +</a>
	</div>
</div>

<style>

</style>
