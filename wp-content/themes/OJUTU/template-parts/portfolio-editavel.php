<div class="section portfolio-galeria" id="portf-gal">
	<div class="content portfolio-galeria-content" id="<?php the_field('item_4', 'option'); ?>">
		<p class="tt-portfolio OS-60-7-4">
			<?php $traducao = get_field('traducao', get_the_ID());
			if ($traducao == 'Português') {
				the_field('item_4', 'option'); 
			} if ($traducao == 'Inglês') {
				the_field('item_4_en', 'option');
			} if ($traducao == 'Espanhol') {
				the_field('item_4_es', 'option');
			}
			?>

		</p>
		<div class="">
			<div class="prtfl-scroll">
				<div class="portfolio-nav">
					<?php $traducao = get_field('traducao', get_the_ID()); ?>
					<?php 
					$args = array(  
						'post_type' => 'portfolio',
						'posts_per_page' => 30,
						'meta_key'		=> 'traducao',
						'meta_value'	=> $traducao
					);
					$loop = new WP_Query( $args );
					$counter = 1;
					while ( $loop->have_posts() ) : $loop->the_post(); 
						?>
						<button class="button-psr portfolio-indicator <?php if ($counter == 1) {
							echo 'current'; }?> " id="prtf-<?php echo $counter ;?>">

						</button>
						<?php 
						$counter = $counter + 1;
					endwhile;
					wp_reset_query();
					?>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="portfolio" id="portfolio-open" >
	<button class="portfolio-button portfolio-button-left" ></button>
	<div class="portfolio-container" onclick="light_close()">
		<ul class="portfolio-list">
			<?php $traducao = get_field('traducao', get_the_ID()); ?>
			<?php 
			$args = array(  
				'post_type' => 'portfolio',
				'posts_per_page' => 30,
				'meta_key'		=> 'traducao',
				'meta_value'	=> $traducao
			);
			$loop = new WP_Query( $args );
			$counter = 1;
			while ( $loop->have_posts() ) : $loop->the_post(); 
				?>
				<li class="pss portfolio-ps <?php if ($counter == 1) {
					echo 'current'; }?> " id="ps-<?php echo $counter ;?>">>
					<div class="conteudo">
						<div class="portfolio-grid">
							<div>
								<div class="porfolio-img" style="background-image: url('<?php the_post_thumbnail_url();?>');">
									
								</div>
							</div>
							<div class="portfolio-grid-txt">
								<p class="OS-40-9-4"><?php the_title();?> </p>
								<div class="OS-25-1-4"><?php the_content();?></div>

							</div>
						</div>
					</div>
				</li>
				<?php 
				$counter = $counter + 1;
			endwhile;?>
		</ul>
	</div>
	<button class="portfolio-button portfolio-button-right"></button>
</div>

<style type="text/css">
	*{position: relative; z-index: 2;}
	.button-psr{
		height: calc(var(--v)*400px);
		width: calc(var(--v)*400px);
		background-size: cover;
		background-position: center;
		margin: auto calc(var(--v)*50px) auto auto;
	}
	<?php $traducao = get_field('traducao', get_the_ID()); ?>
	<?php 
	$args = array(  
		'post_type' => 'portfolio',
		'posts_per_page' => 30,
		'meta_key'		=> 'traducao',
		'meta_value'	=> $traducao
	);
	$loop = new WP_Query( $args );
	$counter = 1;
	while ( $loop->have_posts() ) : $loop->the_post(); 

		?>
		#prtf-<?php echo $counter ?>{
			background-image: url('<?php echo the_post_thumbnail_url()?>');
			border: none;
		}
		<?php $counter = $counter + 1;?>
	<?php endwhile;
	wp_reset_postdata(); ?>		

	.pss{height: 100vh; width: 98vw; text-align: left;}
	.none{display: none;}
	.prtfl-scroll{
		overflow-x: scroll;
	}
	.conteudo{
		width: 90vw;
		display: flex;
		justify-content: center;
		align-items: center;
		height: 80vh;
		margin: 5vh auto;
		background-color: white;
		padding: calc(var(--v)*80px);
	}
	.section{
		position: relative;
		z-index: 2;
	}
	.portfolio-grid{
		display: grid;
		grid-template-columns: 49% 49%;
		grid-gap: 2%;
		width: 100vw;
	}
	.portfolio-grid-txt{
		max-height: calc(var(--v)*600px);
		overflow-y: scroll;
	}
	.porfolio-img{
		background-size: contain;
		background-position: center;
		background-repeat: no-repeat;
		width: 100%;
		aspect-ratio: 4/3;
	}
	.portfolio-galeria{
		z-index: 999;

	}
	.portfolio{
		position: fixed;
		height: 100vh;
		width: 100%;
		margin: 0 auto;
		top: 0;
		left: 0;
		display: block;
		z-index: 0;
		display: block;
		opacity: 0;
	}
	.prtf-abrir{
		display: block;
		z-index: 999;
		opacity: 1;
	}

	.portfolio-container{
		background-color: rgba(145,0,72,0.8);
		position: relative;
		height: 100vh;
		overflow: hidden;
	}
	.portfolio-list{
		list-style: none;
		width: 100%;
		position: relative;
		height: 100vh;
		transition: transform 500ms ease-in-out;
		margin:0; 
	}

	.portfolio-ps{
		position: absolute;
		left: 0;
		top: 0;
		bottom: 0;
		width: 100%;
		background-size: cover;
	}

	.portfolio-button{
		position: absolute;
		top: 50%;
		cursor: pointer;
		background-image: url('/onejutu/imagens/seta-portfolio.svg');
		background-color: transparent;
		background-size: contain;
		height: calc(var(--v)*60px);
		width: calc(var(--v)*30px);
		background-repeat: no-repeat;
		background-position: center;
		border: none;
	}

	.portfolio-button-left{
		left: calc(var(--v)*10px);
		z-index: 9999;
		transform: rotate(180deg);
		boder: none;
	}
	.portfolio-button-right{
		right: calc(var(--v)*10px);
		z-index: 9999;
	}
	.portfolio-nav{
		z-index: 1;
		position: relative;
		margin-top: calc(var(--v)*85px);
		margin-bottom: calc(var(--v)*50px);
		display: inline-flex;

	}
	.portfolio-indicator{
		cursor: pointer;
	}
	.portfolio-indicator.current{
	}
	.portf-gal-open{
		z-index: 999;
	}
	@media screen and (orientation: portrait){
		.portfolio-grid{display: block;}
		.button-psr{
			height: calc(var(--h)*200px);
			aspect-ratio: 1;
			width: 100%;

		}
		.porfolio-img{
			margin-bottom: calc(var(--h)*30px);
		}
	}
</style>



<script>

	const track = document.querySelector(".portfolio-list");
	const pss = Array.from(track.children);
	const nextButton = document.querySelector(".portfolio-button-right");
	const prevButton = document.querySelector(".portfolio-button-left");
	const dotsNav = document.querySelector(".portfolio-nav");
	const dots = Array.from(dotsNav.children);
	const psWidth = pss[0].getBoundingClientRect().width;

	const setSlidePos = (ps, index) => {
		ps.style.left = psWidth * index + 'px';
	}
	const updateDots = (currentDot, targetDot) => {
		currentDot.classList.remove('current');
		targetDot.classList.add('current');
	}

	pss.forEach(setSlidePos);

	const moveToSlide = (track, currentSlide, targetSlide) => {
		track.style.transform = 'translateX(-' + targetSlide.style.left + ')';
		currentSlide.classList.remove('current');
		targetSlide.classList.add("current");

	}

	prevButton.addEventListener('click', e =>{
		const currentSlide = track.querySelector(".current");
		let prevSlide = currentSlide.previousElementSibling;
		if(prevSlide == null) prevSlide = pss[pss.length - 1];
		const currentDot = dotsNav.querySelector(".current");
		let prevDot =  currentDot.previousElementSibling;
		if (prevDot == null) prevDot = dots[pss.length - 1];
		moveToSlide(track, currentSlide, prevSlide);
		updateDots(currentDot, prevDot);

	});

	nextButton.addEventListener('click', e => {		
		const currentSlide = track.querySelector(".current");
		let nextSlide = currentSlide.nextElementSibling;
		if(nextSlide == null) nextSlide = pss[0];
		let currentDot = dotsNav.querySelector(".current");
		let nextDot = currentDot.nextElementSibling;
		if (nextDot == null) nextDot = dots[0];
		moveToSlide(track, currentSlide, nextSlide);
		updateDots(currentDot, nextDot);


	});

	dotsNav.addEventListener('click', e =>{
		document.getElementById('portfolio-open').classList.add('prtf-abrir');
		document.getElementById('portf-gal').classList.add('portf-gal-open');
		const targetDot = e.target.closest('button');
		if (!targetDot) return;
		const currentSlide = track.querySelector('.current');
		const currentDot = dotsNav.querySelector('.current');
		const targetIndex = dots.findIndex(dot => dot === targetDot);
		const targetSlide = pss[targetIndex];
		moveToSlide(track, currentSlide, targetSlide);
		updateDots(currentDot, targetDot);
	});

	function light_close(){
		document.getElementById('portfolio-open').classList.remove('prtf-abrir');
		document.getElementById('portf-gal').classList.remove('portf-gal-open')
	}



</script>