<div class="carousel" id="<?php the_field('item_1', 'option'); ?>">
	<button class="carousel-button carousel-button-left" ><</button>
	<div class="carousel-container">
		<?php $traducao = get_field('traducao', get_the_ID()); ?>
		<ul class="carousel-list">
			<?php 
			$args = array(  
				'post_type' => 'banner',
				'posts_per_page' => 999,
				'meta_key'		=> 'traducao',
				'meta_value'	=> $traducao
			);
			$loop = new WP_Query( $args );
			$counter = 0;
			while ( $loop->have_posts() ) : $loop->the_post(); 
				$counter = $counter + 1;
				?>

				<li class="slides carousel-slide current" id="slide<?php echo $counter ?>">
					
					<div class="titulo">
						<?php if ($counter == 1): ?>
							<?php if (get_field('link')) { ?>
								<a href="<?php the_field('link');?>" style="display: block; text-decoration: underline;">
									<h1 class="OS-60-7-0"><?php the_title();?></h1>
								</a>
							<?php } else { ?>

								<h1 class="OS-60-7-0"><?php the_title();?></h1>

							<?php } ?>
						<?php else: ?>
							<?php if (get_field('link')) { ?>
								<a href="<?php the_field('link');?>" style="display: block; text-decoration: underline;">
									<h2 class="OS-60-7-0"><?php the_title();?></h1>
									</a>
								<?php } else { ?>									
									<h2 class="OS-60-7-0"><?php the_title();?></h1>
									<?php } ?>
								<?php endif ?>					
							</div>
						</a>
					</li>

				<?php endwhile;
				wp_reset_postdata(); ?>
			</ul>
		</div>
		<button class="carousel-button carousel-button-right">></button>
		<div class="carousel-nav">
			<?php 
			$args = array(  
				'post_type' => 'banner',
				'posts_per_page' => 999,
				'meta_key'		=> 'traducao',
				'meta_value'	=> $traducao
			);
			$loop = new WP_Query( $args );
			$counter = 0;
			while ( $loop->have_posts() ) : $loop->the_post(); 
				$counter = $counter + 1;
				?>

				<button class="button-slider carousel-indicator <?php if ($counter == 1): ?>current<?php endif;?>"></button>
			<?php endwhile;
			wp_reset_postdata(); ?>
		</div>
	</div>


	<style type="text/css">
		.slides{
			width: 100vw;
			aspect-ratio: 2/1; 
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
			position: relative;
		}

		.none{display: none;}
		.slides .titulo{
			position: absolute;
			top: 50%;
			right: 25%;
			width: calc(var(--v)*950px);
			color: white;
			text-align: center;
		}
		.slides .box-descr{
			position: absolute;
			top: 16%;
			right: calc(30% - calc(var(--v)*320px));
		}
		.slides p{
			width: calc(var(--v)*300px);
			height: calc(var(--v)*300px);		
			background-color: white;
			padding: calc(var(--v)*46px) calc(var(--v)*26px);
			display: flex;
			align-items: center;
		}


		<?php 
		$args = array(  
			'post_type' => 'banner',
			'posts_per_page' => 999,
			'meta_key'		=> 'traducao',
			'meta_value'	=> $traducao
		);
		$loop = new WP_Query( $args );
		$counter = 0;
		while ( $loop->have_posts() ) : $loop->the_post(); 
			$counter = $counter + 1;
			?>
			#slide<?php echo $counter ?>{
				background-image: url('<?php echo the_field('banner-desktop')?>');
				}
				@media screen and (orientation: portrait){
					#slide<?php echo $counter ?>{
						background-image: url('<?php echo the_field('banner-mobile')?>');
						}
					}
				<?php endwhile;
				wp_reset_postdata(); ?>		


				.carousel{
					position: relative;
					height: 100%;
					width: 100%;
					margin: 0 auto 0;
				}

				.carousel-container{
					background-color: var(--roxo);
					position: relative;
					height: 100%;
					overflow: hidden;
				}
				.carousel-slide:before{
					position: absolute;
					content: '';
					top: 0;
					left: 0;
					height: 100%;
					width: 100%;
					background-color: black;
					opacity: 0.4;
				}
				.carousel-list{
					list-style: none;
					width: 100%;
					position: relative;
					transition: transform 500ms ease-in-out;
					margin:0;
					aspect-ratio: 2/1;
				}

				.carousel-slide{
					position: absolute;
					left: 0;
					top: 0;
					bottom: 0;
					width: 100%;
					height: auto;
					aspect-ratio: 2/1;
					background-size: cover;
				}

				.carousel-button{
					position: absolute;
					top: 50%;
					cursor: pointer;
				}

				.carousel-button-left{
					left: calc(var(--v)*10px);
					z-index: 9;
					background-image: url('/onejutu/imagens/flecha-left.svg');
					background-size: cover;
					background-position: center;
					border: none;
					background-color: transparent;
					width: calc(var(--v)*31px);
					height: calc(var(--v)*54px);
				}
				.carousel-button-right{
					right: calc(var(--v)*10px);
					z-index: 9;
					background-image: url('/onejutu/imagens/flecha-right.svg');
					background-size: cover;
					background-position: center;
					border: none;
					background-color: transparent;
					width: calc(var(--v)*31px);
					height: calc(var(--v)*54px);
				}
				.carousel-nav{
					position: absolute;
					bottom: 5%;
					left: 50%;
					transform: translateX(-50%);
					display: flex;
				}
				.carousel-indicator{
					cursor: pointer;
					border: none;
					background-color: white;
					height: calc(var(--v)*24px);
					width: calc(var(--v)*24px);
					display: block;
					margin-bottom: calc(var(--v)*14px);
					border-radius: 50%;
					margin-right: calc(var(--v)*10px);

				}
				.carousel-indicator.current{
					background-color: #E73B50;

				}
				@media screen and (orientation: portrait){
					.carousel-list, .carousel-slide {
						width: 100%;
						aspect-ratio: 2/3;
					}
					.slides .titulo{
						top: 25%;
						right: 50%;
						transform: translateX(50%);
						width: 80%;
						margin: auto;
					}
					.slides .box-descr{
						top: 47%;
						right: calc(44% - calc(var(--v)*320px));
					}
					.carousel{
						margin: 0;
					}
					.slides p{
						width: calc(var(--h)*150px);
						height: calc(var(--h)*150px);
					}
				}

			</style>



			<script>
				slider_home();
				function slider_home(){
					const track = document.querySelector(".carousel-list");
					const slides = Array.from(track.children);
					const nextButton = document.querySelector(".carousel-button-right");
					const prevButton = document.querySelector(".carousel-button-left");
					const dotsNav = document.querySelector(".carousel-nav");
					const dots = Array.from(dotsNav.children);
					const slideWidth = slides[0].getBoundingClientRect().width;
					track.style.transform = 0;
					const setSlidePos = (slide, index) => {
						slide.style.left = slideWidth * index + 'px';
					}

					const updateDots = (currentDot, targetDot) => {
						currentDot.classList.remove('current');
						targetDot.classList.add('current');
					}

					slides.forEach(setSlidePos);

					const moveToSlide = (track, currentSlide, targetSlide) => {
						track.style.transform = 'translateX(-' + targetSlide.style.left + ')';
						currentSlide.classList.remove('current');
						targetSlide.classList.add("current");

					}

					prevButton.addEventListener('click', e =>{

						const currentSlide = track.querySelector(".current");
						let prevSlide = currentSlide.previousElementSibling;
						if(prevSlide == null) prevSlide = slides[slides.length - 1];

						const currentDot = dotsNav.querySelector(".current");
						let prevDot =  currentDot.previousElementSibling;
						if (prevDot == null) prevDot = dots[slides.length - 1];

						moveToSlide(track, currentSlide, prevSlide);
						updateDots(currentDot, prevDot);



					});

					nextButton.addEventListener('click', e => {		
						const currentSlide = track.querySelector(".current");
						let nextSlide = currentSlide.nextElementSibling;
						if(nextSlide == null) nextSlide = slides[0];

						let currentDot = dotsNav.querySelector(".current");
						let nextDot = currentDot.nextElementSibling;
						if (nextDot == null) nextDot = dots[0];

						moveToSlide(track, currentSlide, nextSlide);
						updateDots(currentDot, nextDot);



					});

					dotsNav.addEventListener('click', e =>{
						const targetDot = e.target.closest('button');

						if (!targetDot) return;
						const currentSlide = track.querySelector('.current');
						const currentDot = dotsNav.querySelector('.current');
						const targetIndex = dots.findIndex(dot => dot === targetDot);
						const targetSlide = slides[targetIndex];

						moveToSlide(track, currentSlide, targetSlide);
						updateDots(currentDot, targetDot);


					});
				}
			</script>