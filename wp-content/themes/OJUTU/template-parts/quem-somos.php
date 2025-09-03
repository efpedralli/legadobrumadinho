<div class="section quem-somos" id="<?php the_field('item_2', 'option'); ?>">
	<div class="content quem-somos-content grid-2">
		<div>
			<div class="img-quem-somos" style="background-image: url('<?php the_post_thumbnail_url();?>')"></div>
		</div>
		<div class="box-txt-quem-somos">
			<p class="title-quem-somos OS-40-7-4"><?php the_title()?></p>
			<a href="<?php the_field('link');?>">
				<p class="excpt-quem-somos OS-60-7-3" style="text-decoration: underline;"><?php echo get_the_excerpt()?></p>
			</a>
			<div class="content-quem-somos OS-25-1-4"><?php the_content()?></div>
		</div>
	</div>
</div>