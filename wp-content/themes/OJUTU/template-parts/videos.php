<?php $slider = 'videos' ?> 
<div class="container" ontouchstart="startofs_<?php echo $slider ?>()" ontouchmove="moveofs_<?php echo $slider ?>()">
  <div class="carousel<?php echo $slider ?>">
    <div class="nav-21 nav-left-<?php echo $slider ?>" id="car-left_<?php echo $slider ?>">
      <div class="ion-chevron-left carousel<?php echo $slider ?>-arrow-icon-left"></div>
    </div>
    <div class="carousel<?php echo $slider ?>-content">



      <?php $traducao = get_field('traducao', get_the_ID()); ?>
      <?php 
      $args = array(
        'numberposts' => -1,
        'posts_per_page' => 6, 
        'post_type' => 'videos',
        'meta_key'    => 'traducao',
        'meta_value'  => $traducao
      );

      $the_query = new WP_Query( $args );

      ?>
      <?php if( $the_query->have_posts() ): ?>        
        <?php while( $the_query->have_posts() ) : $the_query->the_post(); ?>
          <div class="slide<?php echo $slider ?> slide<?php echo $slider ?>-1">
            <?php get_template_part('template-parts/content-videos'); ?>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
      <?php wp_reset_query(); ?>
    </div>
    <div class="nav nav-right-<?php echo $slider ?>" id="car-right_<?php echo $slider ?>">
      <div class="ion-chevron-right carousel<?php echo $slider ?>-arrow-icon-right"></div>
    </div>
  </div>
</div>

<style>
  .slide<?php echo $slider ?> a{

    text-decoration: none;

  }
  .slide<?php echo $slider ?> p{

  }
  .carousel<?php echo $slider ?> {
    position: relative;
    width: 100%;
    height: calc(var(--v)*550px); 
    margin: 0 auto calc(var(--v)*80px);
  }

  .carousel<?php echo $slider ?>-content {
    position: relative;
    overflow: hidden;
    transition: width .4s;
    height: calc(var(--v)*550px);
  }

  .slide<?php echo $slider ?> {
    position: absolute;
    z-index: 1;
    transition:  .4s cubic-bezier(.47,.13,.15,.89);
    position: absolute;
    z-index: 1;
    transition: .4s cubic-bezier(.47,.13,.15,.89);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;

  }
  .nav-<?php echo $slider ?> {
    position: absolute;
    top: 36%;
    z-index: 2;
    cursor: pointer;
    border: none;
    outline: none;
    color: white;
    -webkit-user-select: none;
    width: calc(var(--v)*35px);
    height: calc(var(--v)*62px);
  }

  .nav-left-<?php echo $slider ?> {
    left: calc(var(--v)*-70px);
    top: calc(var(--v)*190px);
    background-image: url(/onejutu/imagens/flecha-carrosel-direita-d21.svg);
    background-size: cover;
    background-position: center;
    width: calc(var(--v)*35px);
    height: calc(var(--v)*62px);
    background-color: transparent;
  }

  .nav-right-<?php echo $slider ?> {
    right: calc(var(--v)*-1800px);
    background-image: url(/onejutu/imagens/flecha-carrosel-esquerda-d21.svg);
    background-size: cover;
    background-position: center;
    width: calc(var(--v)*35px) !important;
    height: calc(var(--v)*62px) !important;
    background-color: transparent;
    bottom: calc(var(--v)*424px);
  }

  .carousel<?php echo $slider ?>-arrow-icon-left {
    margin-left: calc(var(--v)*5px);
    margin-top: calc(var(--v)*2px);
  }

  .carousel<?php echo $slider ?>-arrow-icon-right {
    margin-left: calc(var(--v)*7px);
    margin-top: calc(var(--v)*2px);
  }
  .img-video{
    background-size: contain;
    background-position: center;
    background-repeat: no-repeat;
    width: calc(var(--v)*500px);
    height: calc(var(--v)*300px);
  }
  .titulo-videos{
    text-align: center;
    padding-top: calc(var(--v)*20px);
    width: calc(var(--v)*400px);
    margin: auto;
  }
  @media screen and (orientation: portrait) {
    .slide<?php echo $slider ?>, .slide<?php echo $slider ?> img{
      width: calc(var(--h)*300px);
      height: calc(var(--h)*250px);
    }
    .carousel<?php echo $slider ?>{
      height: calc(var(--h)*350px);
    }
    .carousel<?php echo $slider ?>-content{
      height: calc(var(--h)*350px);
    }
    .titulo-videos, .box-video {
      width: 100%;
    }
    .img-video{
      margin: auto;
      width: 100%;
      aspect-ratio: 5/3;
      height: unset;
    }
    .nav-21{
      display: none;
    }
  }    
}
</style>

<script>

  function <?php echo $slider ?>_slider(){
    var carousel<?php echo $slider ?> = document.querySelector('.carousel<?php echo $slider ?>');
    var carousel<?php echo $slider ?>Content = document.querySelector('.carousel<?php echo $slider ?>-content');
    var slide<?php echo $slider ?>s = document.querySelectorAll('.slide<?php echo $slider ?>');
    var arrayOfSlides = Array.prototype.slice.call(slide<?php echo $slider ?>s);
    var carousel<?php echo $slider ?>Displaying;
    var screenSize;
    setScreenSize();
    var lengthOfSlide;


    function addClone() {
     var lastSlide = carousel<?php echo $slider ?>Content.lastElementChild.cloneNode(true);
     lastSlide.style.left = (-lengthOfSlide) + "px";
     carousel<?php echo $slider ?>Content.insertBefore(lastSlide, carousel<?php echo $slider ?>Content.firstChild);
   }


   function removeClone() {
    var firstSlide = carousel<?php echo $slider ?>Content.firstElementChild;
    firstSlide.parentNode.removeChild(firstSlide);
  }

  function moveSlidesRight() {
    var slide<?php echo $slider ?>s = document.querySelectorAll('.slide<?php echo $slider ?>');
    var slide<?php echo $slider ?>sArray = Array.prototype.slice.call(slide<?php echo $slider ?>s);
    var width = 0;

    slide<?php echo $slider ?>sArray.forEach(function(el, i){
      el.style.left = width + "px";
      width += lengthOfSlide;
    });
    addClone();
  }
  moveSlidesRight();

  function moveSlidesLeft() {
    var slide<?php echo $slider ?>s = document.querySelectorAll('.slide<?php echo $slider ?>');
    var slide<?php echo $slider ?>sArray = Array.prototype.slice.call(slide<?php echo $slider ?>s);
    slide<?php echo $slider ?>sArray = slide<?php echo $slider ?>sArray.reverse();
    var maxWidth = (slide<?php echo $slider ?>sArray.length - 1) * lengthOfSlide;

    slide<?php echo $slider ?>sArray.forEach(function(el, i){
      maxWidth -= lengthOfSlide;
      el.style.left = maxWidth + "px";
    });
  }

  window.addEventListener('resize', setScreenSize);

  function setScreenSize() {
    if ( window.innerWidth >= 500 ) {
      carousel<?php echo $slider ?>Displaying = 3;
    } else if ( window.innerWidth >= 300 ) {
      carousel<?php echo $slider ?>Displaying = 1;
    } else {
      carousel<?php echo $slider ?>Displaying = 1;
    }
    getScreenSize();
  }

  function getScreenSize() {
    var slide<?php echo $slider ?>s = document.querySelectorAll('.slide<?php echo $slider ?>');
    var slide<?php echo $slider ?>sArray = Array.prototype.slice.call(slide<?php echo $slider ?>s);
    lengthOfSlide = ( carousel<?php echo $slider ?>.offsetWidth  / carousel<?php echo $slider ?>Displaying  );
    var initialWidth = -lengthOfSlide;
    slide<?php echo $slider ?>sArray.forEach(function(el) {
      el.style.width = lengthOfSlide + "px";
      el.style.left = initialWidth + "px";
      initialWidth += lengthOfSlide;
    });
  }


  var rightNav_<?php echo $slider ?> = document.querySelector('.nav-right-<?php echo $slider ?>');
  rightNav_<?php echo $slider ?>.addEventListener('click', moveLeft);

  var moving = true;
  function moveRight() {
    if ( moving ) {
      moving = false;
      var lastSlide = carousel<?php echo $slider ?>Content.lastElementChild;
      lastSlide.parentNode.removeChild(lastSlide);
      carousel<?php echo $slider ?>Content.insertBefore(lastSlide, carousel<?php echo $slider ?>Content.firstChild);
      removeClone();
      var firstSlide = carousel<?php echo $slider ?>Content.firstElementChild;
      firstSlide.addEventListener('transitionend', activateAgain);
      moveSlidesRight();
    }
  }

  function activateAgain() {
    var firstSlide = carousel<?php echo $slider ?>Content.firstElementChild;
    moving = true;
    firstSlide.removeEventListener('transitionend', activateAgain);
  }

  var leftNav_<?php echo $slider ?> = document.querySelector('.nav-left-<?php echo $slider ?>');
  leftNav_<?php echo $slider ?>.addEventListener('click', moveRight);

  function moveLeft() {
    if ( moving ) {
      moving = false;
      removeClone();
      var firstSlide = carousel<?php echo $slider ?>Content.firstElementChild;
      firstSlide.addEventListener('transitionend', replaceToEnd);
      moveSlidesLeft();
    }
  }

  function replaceToEnd() {
    var firstSlide = carousel<?php echo $slider ?>Content.firstElementChild;
    firstSlide.parentNode.removeChild(firstSlide);
    carousel<?php echo $slider ?>Content.appendChild(firstSlide);
    firstSlide.style.left = ( (arrayOfSlides.length -1) * lengthOfSlide) + "px";
    addClone();
    moving = true;
    firstSlide.removeEventListener('transitionend', replaceToEnd);
  }

  carousel<?php echo $slider ?>Content.addEventListener('mousedown', seeMovement);

  var initialX;
  var initialPos;
  function seeMovement(e) {
    initialX = e.clientX;
    getInitialPos();
    carousel<?php echo $slider ?>Content.addEventListener('mousemove', slightMove);
    document.addEventListener('mouseup', moveBasedOnMouse);
  }

  function slightMove(e) {
    if ( moving ) {
      var movingX = e.clientX;
      var difference = initialX - movingX;
      if ( Math.abs(difference) < (lengthOfSlide/4) ) {
        slightMoveSlides(difference);
      }  
    }
  }

  function getInitialPos() {
    var slide<?php echo $slider ?>s = document.querySelectorAll('.slide<?php echo $slider ?>');
    var slide<?php echo $slider ?>sArray = Array.prototype.slice.call(slide<?php echo $slider ?>s);
    initialPos = [];
    slide<?php echo $slider ?>sArray.forEach(function(el){
      var left = Math.floor( parseInt( el.style.left.slice(0, -2 ) ) ); 
      initialPos.push( left );
    });
  }

  function slightMoveSlides(newX) {
    var slide<?php echo $slider ?>s = document.querySelectorAll('.slide<?php echo $slider ?>');
    var slide<?php echo $slider ?>sArray = Array.prototype.slice.call(slide<?php echo $slider ?>s);
    slide<?php echo $slider ?>sArray.forEach(function(el, i){
      var oldLeft = initialPos[i];
      el.style.left = (oldLeft + newX) + "px";
    });
  }

  function moveBasedOnMouse(e) { 
    var finalX = e.clientX;
    if ( initialX - finalX < 0) {
      moveRight();
    } else if ( initialX - finalX > 0 ) {
      moveLeft();
    }
    document.removeEventListener('mouseup', moveBasedOnMouse);
    carousel<?php echo $slider ?>Content.removeEventListener('mousemove', slightMove);
  }
}
function startofs_<?php echo $slider ?>(){
  x = event.touches[0].clientX;
  move();
}
function moveofs_<?php echo $slider ?>(){
  x2 = event.touches[0].clientX;
  if (x > x2) {
    document.getElementById("car-right_<?php echo $slider ?>").click();
  } else if (x < x2) {
    document.getElementById("car-left_<?php echo $slider ?>").click();

  }
}
</script>