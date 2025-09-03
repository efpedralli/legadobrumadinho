<div class="section servicos" id="<?php the_field('item_3', 'option'); ?>">
	<div class="content servicos-content">
		<p class="servicos-titulo OS-60-7-0">
			<?php 
			$traducao = get_field('traducao', get_the_ID());
			if ($traducao == 'Português') {
				the_field('item_3', 'option'); 
			} 
			if ($traducao == 'Inglês') {
				the_field('item_3_en', 'option');
			}
			if ($traducao == 'Espanhol') {
				the_field('item_3_es', 'option');
			}
			?>

		</p>
		<div class="grid-3">
			<?php $traducao = get_field('traducao', get_the_ID()); ?>
			<?php 
			$args = array(  
				'post_type' => 'servicos',
				'posts_per_page' => 30,
				'meta_key'		=> 'traducao',
				'meta_value'	=> $traducao
			);
			$loop = new WP_Query( $args );
			$counter = 1;
			while ( $loop->have_posts() ) : $loop->the_post(); 
				?>
				<div class="box-servicos">
					<div class="box-width">
						<p class="tt-servicos OS-40-9-4"> <?php the_title();?> </p>
						<div class="txt-servicos OS-25-1-4"><?php the_content();?></div>
					</div>
				</div>
				<?php 
				$counter = $counter + 1;
			endwhile;?>
		</div>
	</div>
</div>