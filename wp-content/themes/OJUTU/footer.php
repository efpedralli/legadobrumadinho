<?php wp_footer(); ?>
<div class="section footer" >
	<div class="content footer-content">
		<p class="OS-30-1-7 tt-comite-footer"><?php the_field('s8_titulo') ;?></p>
		<div class="grid-footer-logos-1">
			<?php if (have_rows('logos')): $i = 0; ?>
				<?php while (have_rows('logos')): the_row(); $i++; ?>
					<?php
					$img = get_sub_field('logos');
					$url = '';
					$alt = 'Logo';
					if (is_array($img)) {
						$url = isset($img['url']) ? $img['url'] : '';
						$alt = !empty($img['alt']) ? $img['alt'] : (!empty($img['title']) ? $img['title'] : $alt);
					} elseif (is_numeric($img)) {
						$src = wp_get_attachment_image_src((int)$img, 'full');
						$url = $src ? $src[0] : '';
						$metaAlt = get_post_meta((int)$img, '_wp_attachment_image_alt', true);
						if (!empty($metaAlt)) {
							$alt = $metaAlt;
						} else {
							$title = get_the_title((int)$img);
							if (!empty($title)) $alt = $title;
						}
					} elseif (is_string($img)) {
						$url = $img;
					}
					?>
					<?php if (!empty($url)): ?>
						<div>
							<img class="logo-<?php echo esc_attr($i); ?>" src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($alt); ?>">
						</div>
					<?php endif; ?>
				<?php endwhile; ?>
			<?php else: ?>
				<?php // No logos configured in ACF. Optionally keep a fallback here. ?>
			<?php endif; ?>
		</div>
	</div>
	<!--<div class="content footer-content">
		
		<div class="grid-footer-logos-2">
			<div>
				<p class="OS-30-1-7 tt-parceiras-footer">REALIZAÇÃO:</p>
				<img class="logo-5" src="/onejutu/imagens/SABICLogo.png" alt="">
			</div>
			<div>
				<p class="OS-30-1-7 tt-parceiras-footer">PARCERIAS:</p>
				<img class="logo-6" src="/onejutu/imagens/LS_ComLogo.png" alt="">
			</div>
			<div>
				<img class="logo-7" src="/onejutu/imagens/FDCLogo.png" alt="">
			</div>
			<div>
				<img class="logo-8" src="/onejutu/imagens/InspirartesLogo.png" alt="">
			</div>
			<div>
				<img class="logo-9" src="/onejutu/imagens/CeMAISLogo.png" alt="">
			</div>
		</div>
	</div>-->
	<p class="OS-25-1-4 txt-footer"><?php the_field('s8_texto');?></p>
</div>
<div class="section tag-footer">
	<div class="content tag-footer-content">
		<p class="dr-footer M-15-0-4">©2021. Legado Brumadinho. Todos os direitos reservados</p>
	</div>
</div>
<style>
.footer{
	background-color: #EDEDED;
}
.tt-comite-footer{
	padding: calc(var(--v)*100px) 0 calc(var(--v)*50px) 0;
}
.footer-content{

}
.grid-footer-logos-1{
	display: grid;
	grid-template-columns: 20% 20% 16% 30%;
	grid-gap: 4%;
	padding-bottom: calc(var(--v)*100px);
	width: 85%;

}
.grid-footer-logos-2{
	display: grid;
	grid-template-columns: 25% 13% 12% 12% 15%;
	grid-gap: 5%;
	padding-bottom: calc(var(--v)*100px);
	width: 95%;	
}
.logo-1{
	width: calc(var(--v)*300px);
	height: auto;
}
.logo-2{
	width: calc(var(--v)*300px);
	height: auto;	
}
.logo-3{
	width: calc(var(--v)*200px);
	height: auto;	
}
.logo-4{
	width: calc(var(--v)*460px);
	height: auto;	
}
.logo-5{
	width: calc(var(--v)*200px);
	height: auto;
	
}
.logo-6{
	width: calc(var(--v)*200px);
	height: auto;
}
.logo-7{
	width: calc(var(--v)*200px);
	height: auto;
	margin-top: calc(var(--v)*106px);
}
.logo-8{
	width: calc(var(--v)*200px);
	height: auto;
	margin-top: calc(var(--v)*106px);
}
.logo-9{
	width: calc(var(--v)*200px);
	height: auto;
	margin-top: calc(var(--v)*126px);
}
.espaco-tt{
	padding-left: calc(var(--v)*260px);
}
.tt-parceiras-footer{
	padding-bottom: calc(var(--v)*50px);
}
.txt-footer{
	text-align: center;
	margin: auto;
	width: calc(var(--v)*1225px);
	padding:calc(var(--v)*50px) 0;
}
@media screen and (orientation: portrait){
	.grid-footer-logos-2, .grid-footer-logos-1{
		display: block;
		text-align: center;
	}
	.logo-1{
		margin-bottom: calc(var(--h)*20px);
	}
	.logo-2{
		margin-bottom: calc(var(--h)*20px);	
	}
	.logo-3{
		margin-bottom: calc(var(--h)*20px);	
	}
	.logo-4{
		margin-bottom: calc(var(--h)*20px);	
	}
}
</style>