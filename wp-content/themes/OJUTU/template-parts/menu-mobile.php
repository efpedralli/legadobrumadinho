<?php global $post; ?>

<div class="menu-mobile" id="menu-mobile">
	<div class="menu-mobile-content">
		<div class="menu-mobile-ul">
			<div>
				<ul id="menu-mobile-list">
					<?php 
					$traducao = get_field('traducao', get_the_ID());
					if ($traducao == 'Português') { ?>
						<li>
							<a class="item-menu L-20-0-7" href="<?php 
							if(is_home()  || ($post->ID == 72) ||  is_single() || ($post->ID == 627)) {echo get_site_url();}?>#<?php the_field('item_1', 'option'); ?>">
							<?php the_field('item_1', 'option'); ?>					

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="/quem-somos">

							<?php the_field('item_2', 'option'); ?> </a>
						</li>
						<li>
							<a class="item-menu L-20-0-7" href="<?php 
							if(is_home() || ($post->ID == 72) || is_single() || ($post->ID == 627)) {echo get_site_url();}?>#<?php the_field('item_4', 'option'); ?>" >
							<?php the_field('item_4', 'option'); ?>	</a>
						</li>
						<li>
							<a class="item-menu L-20-0-7" href="<?php 
							if(is_home() || ($post->ID == 72) || is_single()) {echo get_site_url();}?>#<?php the_field('item_5', 'option'); ?>" >
							<?php the_field('item_5', 'option'); ?></a>
						</li>
						<li>
							<a class="item-menu L-20-0-7" href="<?php 
							if(is_home() || ($post->ID == 72) || is_single() || ($post->ID == 627)) {echo get_site_url();}?>#<?php the_field('item_3', 'option'); ?>" >
							<?php the_field('item_3', 'option'); ?></a>
						</li>
						<li>
							<a class="item-menu L-20-0-7" href="<?php echo get_site_url();?>/blog" >
								<?php the_field('item_6', 'option'); ?>								
							</a>
						</li>
						<li>
							<a class="item-menu L-20-0-7" href="<?php 
							if(is_home() || ($post->ID == 72) || is_single() || ($post->ID == 627)) {echo get_site_url();}?>#<?php the_field('item_7', 'option'); ?>" >
							<?php the_field('item_7', 'option'); ?>

						</a>
					</li>
				<?php }  if ($traducao == 'Inglês') {?>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 562) ||  is_single()) {echo get_site_url();}?>/en/#<?php the_field('item_1', 'option'); ?>">
							<?php the_field('item_1_en', 'option'); ?>
						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="/en/who-we-are" >
							<?php the_field('item_2_en', 'option'); ?>

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 562) ||  is_single()) {echo get_site_url();}?>#<?php the_field('item_3', 'option'); ?>" >
							<?php the_field('item_3_en', 'option'); ?>							
						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 562) ||  is_single()) {echo get_site_url();}?>#<?php the_field('item_4', 'option'); ?>" >
							<?php the_field('item_4_en', 'option'); ?>

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 562) ||  is_single()) {echo get_site_url();}?>#<?php the_field('item_5', 'option'); ?>" >
							<?php the_field('item_5_en', 'option'); ?>

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php echo get_site_url();?>/blog-en" >
							<?php the_field('item_6_en', 'option'); ?>
						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 562) ||  is_single()) {echo get_site_url();}?>#<?php the_field('item_7', 'option'); ?>" >
							<?php the_field('item_7_en', 'option'); ?>
						</a>
					</li>
				<?php } if ($traducao == 'Espanhol') {?>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 564) ||  is_single()) {echo get_site_url();}?>/es/#<?php the_field('item_1', 'option'); ?>">
							<?php the_field('item_1_es', 'option'); ?>
						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="/es/quienes-somos" >
							<?php the_field('item_2_es', 'option'); ?>

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 564) || is_single()) {echo get_site_url();}?>#<?php the_field('item_3', 'option'); ?>" >
							<?php the_field('item_3_es', 'option'); ?>							
						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home() || ($post->ID == 564) || is_single()) {echo get_site_url();}?>#<?php the_field('item_4', 'option'); ?>" >
							<?php the_field('item_4_es', 'option'); ?>

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home() || ($post->ID == 564) || is_single()) {echo get_site_url();}?>#<?php the_field('item_5', 'option'); ?>" >
							<?php the_field('item_5_es', 'option'); ?>

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php echo get_site_url();?>/blog-es" >
							<?php the_field('item_6_es', 'option'); ?>
						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php if(is_home() || ($post->ID == 564) || is_single()) {echo get_site_url();}?>#<?php the_field('item_7', 'option'); ?>" >
							<?php the_field('item_7_es', 'option'); ?>
						</a>
					</li>
				<?php } ?>
				<div class="bandeiras-menu">
					<li>
						<a href="<?php echo get_site_url()?>/"><img class="bandeira" src="/imagens/brasil.svg" alt=""></a>
					</li>
					<li>
						<a href="<?php echo get_site_url()?>/es"><img class="bandeira" src="/imagens/espanha.svg" alt=""></a>
					</li>
					<li>
						<a href="<?php echo get_site_url()?>/en"><img class="bandeira" src="/imagens/eua.svg" alt=""></a>
					</li>	
				</div>
			</ul>
		</div>
	</div>
</div>
</div>
<div class="menu-mobile-toggler" onclick="menuToggler(this)">
	<div class="bar1"></div>
	<div class="bar2"></div>
	<div class="bar3"></div>
</div>
<style type="text/css">
	.menu-mobile{
		display: none;
	}
	.menu-mobile-toggler{
		display: none;
	}
	@media screen and (orientation: portrait) {
		.menu-mobile{
			display: flex;
			align-items: center;
			height: 100vh;
			width: 0vw;
			background-color: var(--verm);
			position: fixed;
			right: 0;
			transition: 0.3s;
			top: 0;
			z-index: 99
		}
		.item-menu{
			width: calc(var(--h)*180px);
			max-width: unset !important;
			display: block;
			margin-bottom: calc(var(--h)*15px);
		}
		.menu-mobile-content{
		}
		.menu-mobile-ul{
			padding: calc(var(--h)*20px);
		}
		.menu-mobile-ul ul{
		}
		.menu-mobile-ul ul li{
			margin: calc(var(--h)*10px) 0;
		}
		.menu-mobile-toggler {
			display: inline-block;
			cursor: pointer;
			position: fixed;
			top:0;
			right: 0;
			background-color: var(--roxo);
			padding: calc(var(--h)*15px);
			z-index: 999
		}
		.bar1, .bar2, .bar3 {
			width: calc(var(--h)*35px);
			height: calc(var(--h)*5px);
			background-color: white;
			margin: calc(var(--h)*6px) 0;
			transition: 0.4s;
		}
		.change .bar1 {
			-webkit-transform: rotate(-45deg) translate(calc(var(--h)*-9px), calc(var(--h)*6px));
			transform: rotate(-45deg) translate(calc(var(--h)*-9px), calc(var(--h)*6px));
		}
		.change .bar2 {opacity: 0;}
		.change .bar3 {
			-webkit-transform: rotate(45deg) translate(calc(var(--h)*-8px), calc(var(--h)*-8px));
			transform: rotate(45deg) translate(calc(var(--h)*-8px), calc(var(--h)*-8px));
		}
		.menu-mobile-open{
			width: 50vw;
		}
		.L-20-0-7{
			font-size: calc(var(--h)*20px);
		}
		.bandeiras-menu{
			margin-left: 0;
		}
		.bandeira{
			height: calc(var(--h)*30px);
			width: auto;
			margin-right: calc(var(--h)*5px);
		}
	}
</style>
<script>
	function menuToggler(x) {
		x.classList.toggle("change");
		document.getElementById('menu-mobile').classList.toggle('menu-mobile-open');
	}
</script>
