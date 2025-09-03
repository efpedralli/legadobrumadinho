<div class="carousel">
	<button class="carousel-button carousel-button-left" ><</button>
	<div class="carousel-container">
		<ul class="carousel-list">
			<li class="slides carousel-slide current" id="slide1">
				<div class="conteudo">
					<p>CARROUSEL1</p>					
				</div>
			</li>
			<li class="slides carousel-slide" id="slide2">
				<div class="conteudo">
					<p>CARROUSEL2</p>
				</div>					
			</li>
			<li class="slides carousel-slide" id="slide3">
				<div class="conteudo">
					<p>CARROUSEL3</p>
				</div>					
			</li>
			<li class="slides carousel-slide" id="slide4">
				<div class="conteudo">
					<p>CARROUSEL4</p>
				</div>					
			</li>
		</ul>
	</div>
	<button class="carousel-button carousel-button-right">></button>
	<div class="carousel-nav">
		<button class="button-slider carousel-indicator current">1</button>
		<button class="button-slider carousel-indicator">2</button>
		<button class="button-slider carousel-indicator">3</button>
		<button class="button-slider carousel-indicator">4</button>
	</div>
</div>


<style type="text/css">
	.slides{height: 100vh; width: 98vw; text-align: left;}
	.none{display: none;}
	.slides div{padding-top:22vh;}

	#slide1{background-image: url('');}
	#slide2{background-image: url('');}
	#slide3{background-image: url('');}
	#slide4{background-image: url('');}


	.carousel{
		position: relative;
		height: 100vh;
		width: 100%;
		margin: 0 auto;
	}

	.carousel-container{
		background-color: navy;
		position: relative;
		height: 100vh;
		overflow: hidden;

	}
	.carousel-list{
		list-style: none;
		width: 100%;
		position: relative;
		height: 100vh;
		transition: transform 500ms ease-in-out;
		margin:0; 
	}

	.carousel-slide{
		position: absolute;
		left: 0;
		top: 0;
		bottom: 0;
		width: 100%;
		background-size: cover;
	}

	.carousel-button{
		position: absolute;
		top: 50%;
		cursor: pointer;
	}

	.carousel-button-left{
		left: 0;
		z-index: 9;
	}
	.carousel-button-right{
		right: 0;
		z-index: 9;
	}
	.carousel-nav{
				
	}
	.carousel-indicator{
		cursor: pointer;
	}
	.carousel-indicator.current{
		background-color: gold; 
	}
	
</style>



<script>
	const track = document.querySelector(".carousel-list");
	const slides = Array.from(track.children);
	const nextButton = document.querySelector(".carousel-button-right");
	const prevButton = document.querySelector(".carousel-button-left");
	const dotsNav = document.querySelector(".carousel-nav");
	const dots = Array.from(dotsNav.children);
	const slideWidth = slides[0].getBoundingClientRect().width;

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
		clearInterval(loop);
		loop = setInterval(() => nextButton.click(), 3000);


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

		clearInterval(loop);
		loop = setInterval(() => nextButton.click(), 3000);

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

		clearInterval(loop);
		loop = setInterval(() => nextButton.click(), 3000);
	});

	let loop = setInterval(() => nextButton.click(), 3000);
		
</script>