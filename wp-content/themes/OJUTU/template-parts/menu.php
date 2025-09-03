<div class="section menu" id="menu">
	<div class="content menu-content">
		<div class="menu-ul">
			<div>
				
				<ul id="menu-list">
					<li>
						<a href="<?php 
						global $post;

						if(is_home() || is_single() || ($post->ID == 627)) {echo get_site_url();}?>#<?php the_field('item_2', 'option'); ?>" >
						<img class="logo-menu" src="<?php the_field('logo_menu', 'option') ?>" alt="">
					</a>
				</li>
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
								
								<?php the_field('item_2', 'option'); ?> 

							</a>
						</li>
						<li>
							<a class="item-menu L-20-0-7" href="<?php 
							if(is_home() || ($post->ID == 72) || is_single() || ($post->ID == 627)) {echo get_site_url();}?>#<?php the_field('item_4', 'option'); ?>" >
							<?php the_field('item_4', 'option'); ?>							
						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php 
						if(is_home() || ($post->ID == 72) || is_single()) {echo get_site_url();}?>#<?php the_field('item_5', 'option'); ?>" >
							<?php the_field('item_5', 'option'); ?>

						</a>
					</li>
					<li>
						<a class="item-menu L-20-0-7" href="<?php 
						if(is_home() || ($post->ID == 72) || is_single() || ($post->ID == 627)) {echo get_site_url();}?>#<?php the_field('item_3', 'option'); ?>" >
						<?php the_field('item_3', 'option'); ?>

					</a>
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
				<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 562) ||  is_single()) {echo get_site_url();}?>#<?php the_field('item_1', 'option'); ?>">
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
				<a class="item-menu L-20-0-7" href="<?php if(is_home()  || ($post->ID == 564) ||  is_single()) {echo get_site_url();}?>#<?php the_field('item_1', 'option'); ?>">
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
		<div class="menu-redes">
			<?php if (get_field('facebook', 'option')): ?>
				<li>
					<a href="<?php the_field('facebook', 'option') ?>" class="redes-menu" href="<?php get_site_url();?>" target="_blank">
						<img class="facebook-branco" src="/onejutu/imagens/facebook-branco.svg" alt="">
					</a>
				</li>	
			<?php endif ?>
			<?php if (get_field('twitter', 'option')): ?>
				<li>
					<a href="<?php the_field('facebook', 'option') ?>" class="redes-menu" href="<?php get_site_url();?>" target="_blank">
						<img class="facebook-branco" src="/onejutu/imagens/twitter.svg" alt="">
					</a>
				</li>	
			<?php endif ?>
			<?php if (get_field('instagram', 'option')): ?>
				<li>
					<a href="<?php the_field('instagram', 'option') ?>" class="redes-menu" href="<?php get_site_url();?>" target="_blank">
						<img class="instagram-branco" src="/onejutu/imagens/instagram-branco.svg" alt="">
					</a>
				</li>
			<?php endif ?>
			<?php if (get_field('tiktok', 'option')): ?>
				<li><a href="<?php the_field('tiktok', 'option') ?>" class="redes-menu" href="<?php get_site_url();?>" target="_blank"><img class="tiktok-branco" src="/onejutu/imagens/tiktok-branco.svg" alt=""></a></li>
			<?php endif ?>
			<?php if (get_field('linkedin', 'option')): ?>
				<li><a href="<?php the_field('linkedin', 'option') ?>" class="redes-menu" href="<?php get_site_url();?>" target="_blank" ><img class="linkedin-branco" src="/onejutu/imagens/linkedin-branco.svg" alt=""></a></li>
			<?php endif ?>
			<?php if (get_field('youtube', 'option')): ?>
				<li><a href="<?php the_field('youtube', 'option') ?>" class="redes-menu" href="<?php get_site_url();?>" target="_blank"><img class="youtube-branco" src="/onejutu/imagens/youtube-branco.svg" alt=""></a></li>
			<?php endif ?>

		</div>
		<div class="bandeiras-menu">
			<li>
				<a href="<?php echo get_site_url()?>/"><p class="L-20-0-7 linguas">PT</p></a>
			</li>
			<li>
				<a href="<?php echo get_site_url()?>/es"><p class="L-20-0-7 linguas">ES</p></a>
			</li>
			<li>
				<a href="<?php echo get_site_url()?>/en"><p class="L-20-0-7 linguas">EN</p></a>
			</li>	
		</div>

	</ul>
</div>
</div>
</div>
</div>

<style type="text/css">
.menu{
	position: absolute !important;
	top: 0;
	padding: calc(var(--v)*30px) 0;
	z-index: 9;
	background-color: rgba(145, 0, 72, 0.8);
	justify-content: space-around;
}
.bandeiras-menu{
	display: inline-flex;
	margin-left: calc(var(--v)*30px);
	
}
.bandeira{
	width: calc(var(--v)*43px);
	height: calc(var(--v)*23px);
}
.logo-menu{
	width: calc(var(--v)*250px);
	height: calc(var(--v)*60px);
	margin-right: calc(var(--v)*30px);
}
.linguas{
	padding-left: calc(var(--v)*30px);
}
.item-menu{
	color: white;
	font-size: calc(var(--v)*18px);
}
.facebook-branco{
	width: calc(var(--v)*24px);
	height: calc(var(--v)*24px);
}
.instagram-branco{
	width: calc(var(--v)*22px);
	height: calc(var(--v)*22px);
}
.tiktok-branco{
	width: calc(var(--v)*22px);
	height: calc(var(--v)*25px);
}
.linkedin-branco{
	width: calc(var(--v)*22px);
	height: calc(var(--v)*22px);
}
.youtube-branco{
	width: calc(var(--v)*27px);
	height: calc(var(--v)*19px);
}
.redes-menu{
	margin-right: calc(var(--v)*10px);
}
.menu-content{

}
.menu-ul{

}
.menu-ul div{
}
.menu-ul ul{
	display: inline-flex;
	justify-content: space-between;
	width: 100%;
	align-items: center;
}
.menu-ul ul li{

}
.menu-scroll{
	position: fixed !important;
	animation: menuScroll;
	animation-duration: 1s;
	z-index: 99 !important;
	background-color: var(--roxo);
}
.menu-redes{
	display: inline-flex;
	margin-left: calc(var(--v)*60px);
}
header{
	z-index: 9;
}
@keyframes menuScroll {
	0%{top:calc(var(--v)*-80px);}
	100%{top:0;}
}
@media screen and (orientation: portrait) {
	.menu{display: none;}
}
</style>


<script>
	window.onscroll = function() {menuScroll()};
	function menuScroll() {
		if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
			document.getElementById("menu").classList.add("menu-scroll");
		} else {
			document.getElementById("menu").classList.remove("menu-scroll");
		}
	}
</script>

