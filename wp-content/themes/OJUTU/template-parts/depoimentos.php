<div class="section depoimentos" id="<?php the_field('item_5', 7); ?>" ontouchstart="startofs()" ontouchmove="moveofs()">
  <div class="content depoimentos-content">
    <p class="tt-depoimentos OS-60-7-3">
      
      <//?php $traducao = get_field('traducao', get_the_ID());
      //if ($traducao == 'Português') {
       // the_field('item_5', 'option'); 
      //} if ($traducao == 'Inglês') {
       // the_field('item_5_en', 'option');
      //} if ($traducao == 'Espanhol') {
      //  the_field('item_5_es', 'option');
     // }
      ?>
      <img class="logo-amanha" src="<?php echo the_field('s5_imagem');?>" alt="">  
      </p>

    <div class="container">
      <div class="carouselInf">
        <div class="carouselInf-content" >
          <?php $traducao = get_field('traducao', get_the_ID()); ?>
          <?php $query = new WP_Query( array(
            'post_type' => 'depoimentos',
            'posts_per_page' => 999,
            'meta_key'    => 'traducao',
            'meta_value'  => $traducao
          ) );
          $counter = 1;
          if ( $query->have_posts() ): ?>
            <?php while ( $query->have_posts() ): $query->the_post(); ?>
              <div class="slideInf slideInf-<?php $counter?>">
                <div class="depoimento-img" style="background-image: url('<?php the_post_thumbnail_url();?>');"></div>
                <p class="OS-30-7-3 depo-titulo"><?php the_title();?></p>
                <p class="OS-20-4-4 depo-cargo"><?php the_field('cargo_depoimentos')?></p>
                <div class="OS-25-1-4"><?php the_content();?></div>
              </div>
              <?php 
              $counter = $counter + 1;
            endwhile;
          endif; 
          wp_reset_query();
          
          ?>     
        </div>
        <div class="nav-wrap">
          <div  class="nav nav-left hover-opacity" id="car-left">
            <div id="nav-left-swipe" class="ion-chevron-left carouselInf-arrow-icon-left"></div>
          </div>
          <div  class="nav nav-right hover-opacity" id="car-right">
            <div id="nav-right-swipe" class="ion-chevron-right carouselInf-arrow-icon-right"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
  .carouselInf {
    position: relative;
    width: calc(var(--v)*1490px);
    height: auto; 
    margin: 0 auto;
  }
  .depoimentos{
    margin-top: calc(var(--v)*150px);
  }
  .carouselInf-content {
    position: relative;
    overflow: hidden;
    transition: width .4s;
    height: calc(var(--v)*800px);
  }
  .revista-wrapp{
    width: auto;
    display: grid;
    grid-template-columns: 49% 47%;
    grid-gap: 4%;
  }

  .slideInf {
    height: 100%;
    position: absolute;
    z-index: 1;
    transition:  .4s cubic-bezier(.47,.13,.15,.89);
    padding-right: calc(var(--v)*200px);
  }
  .slideInf a{
    text-decoration: underline;
  }

  .slideInf-2 {
    background-color: green;
  }

  .slideInf-3 {
    background-color: red;
  }

  .slideInf-4 {
    background-color: purple;
  }

  .slideInf-5 {
    background-color: yellow;
  }
  .nav-wrap{
    position: absolute;
    bottom: 50%;
    justify-content: space-between;
    width: 107.5%;
    display: flex;
    left: calc(var(--v)*-106px);
    transform: translateY(50%);
  }
  .nav {
    margin-top: calc(var(--v)-10px);
    width: calc(var(--v)*36px);
    height: calc(var(--v)*36px);
    z-index: 2;
    cursor: pointer;
    border: none;
    outline: none;
    color: white;
    -webkit-user-select: none;
    margin: 0 calc(var(--v)*12px);
    background-position: center;
    background-size: cover;
  }

  .nav-left {
    left: calc(var(--v)*-25px);
    background-image: url('/onejutu/imagens/flecha-esquerda.svg');
    background-size: cover;
    background-position: center;
    width: calc(var(--v)*31px);
    height: calc(var(--v)*54px);
  }

  .nav-right {
    right: calc(var(--v)*-25px);
    background-image: url('/onejutu/imagens/flecha-direita.svg');
    background-size: cover;
    background-position: center;
    width: calc(var(--v)*31px);
    height: calc(var(--v)*54px);
  }

  .carouselInf-arrow-icon-left {
    margin-left: calc(var(--v)*5px);
    margin-top: calc(var(--v)*2px);

  }

  .carouselInf-arrow-icon-right {
    margin-left: calc(var(--v)*7px);
    margin-top: calc(var(--v)*2px);

  }
  @media screen and (orientation: portrait){
    .carouselInf{width: 100%;}
    .revista-img{
      height: calc(var(--h)*200px)
    }
    .carouselInf-content{
      height: calc(var(--h)*700px) !important;
    }
    .nav-wrap{
      display: none;
    }
    .slideInf{
      padding-right: calc(var(--h)*20px);
    }
  }
</style>

<script>
  function inf_slider(){
    var carouselInf = document.querySelector('.carouselInf');
    var carouselInfContent = document.querySelector('.carouselInf-content');
    var slideInfs = document.querySelectorAll('.slideInf');
    var arrayOfSlides = Array.prototype.slice.call(slideInfs);
    var carouselInfDisplaying;
    var screenSize;
    setScreenSize();
    var lengthOfSlide;

    function addClone() {
      var lastSlide = carouselInfContent.lastElementChild.cloneNode(true);
      lastSlide.style.left = (-lengthOfSlide) + "px";
      carouselInfContent.insertBefore(lastSlide, carouselInfContent.firstChild);
    }

    function removeClone() {
      var firstSlide = carouselInfContent.firstElementChild;
      firstSlide.parentNode.removeChild(firstSlide);
    }

    function moveSlidesRight() {
      var slideInfs = document.querySelectorAll('.slideInf');
      var slideInfsArray = Array.prototype.slice.call(slideInfs);
      var width = 0;

      slideInfsArray.forEach(function(el, i){
        el.style.left = width + "px";
        width += lengthOfSlide;
      });
      addClone();
    }
    moveSlidesRight();

    function moveSlidesLeft() {
      var slideInfs = document.querySelectorAll('.slideInf');
      var slideInfsArray = Array.prototype.slice.call(slideInfs);
      slideInfsArray = slideInfsArray.reverse();
      var maxWidth = (slideInfsArray.length - 1) * lengthOfSlide;

      slideInfsArray.forEach(function(el, i){
        maxWidth -= lengthOfSlide;
        el.style.left = maxWidth + "px";
      });
    }

    window.addEventListener('resize', setScreenSize);

    function setScreenSize() {
      if ( window.innerWidth >= window.innerHeight ) {
        carouselInfDisplaying = 2;
      } else if ( window.innerWidth < window.innerHeight ) {
        carouselInfDisplaying = 1;
      } else {
        carouselInfDisplaying = 1;
      }
      getScreenSize();
    }

    function getScreenSize() {
      var slideInfs = document.querySelectorAll('.slideInf');
      var slideInfsArray = Array.prototype.slice.call(slideInfs);
      lengthOfSlide = ( carouselInf.offsetWidth  / carouselInfDisplaying  );
      var initialWidth = -lengthOfSlide;
      slideInfsArray.forEach(function(el) {
        el.style.width = lengthOfSlide + "px";
        el.style.left = initialWidth + "px";
        initialWidth += lengthOfSlide;
      });
    }


    var rightNav = document.querySelector('.nav-right');
    rightNav.addEventListener('click', moveLeft);

    var moving = true;
    function moveRight() {
      if ( moving ) {
        moving = false;
        var lastSlide = carouselInfContent.lastElementChild;
        lastSlide.parentNode.removeChild(lastSlide);
        carouselInfContent.insertBefore(lastSlide, carouselInfContent.firstChild);
        removeClone();
        var firstSlide = carouselInfContent.firstElementChild;
        firstSlide.addEventListener('transitionend', activateAgain);
        moveSlidesRight();
      }
    }

    function activateAgain() {
      var firstSlide = carouselInfContent.firstElementChild;
      moving = true;
      firstSlide.removeEventListener('transitionend', activateAgain);
    }

    var leftNav = document.querySelector('.nav-left');
    leftNav.addEventListener('click', moveRight);

    function moveLeft() {
      if ( moving ) {
        moving = false;
        removeClone();
        var firstSlide = carouselInfContent.firstElementChild;
        firstSlide.addEventListener('transitionend', replaceToEnd);
        moveSlidesLeft();
      }
    }

    function replaceToEnd() {
      var firstSlide = carouselInfContent.firstElementChild;
      firstSlide.parentNode.removeChild(firstSlide);
      carouselInfContent.appendChild(firstSlide);
      firstSlide.style.left = ( (arrayOfSlides.length -1) * lengthOfSlide) + "px";
      addClone();
      moving = true;
      firstSlide.removeEventListener('transitionend', replaceToEnd);
    }

    carouselInfContent.addEventListener('mousedown', seeMovement);

    var initialX;
    var initialPos;
    function seeMovement(e) {
      initialX = e.clientX;
      getInitialPos();
      carouselInfContent.addEventListener('mousemove', slightMove);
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
      var slideInfs = document.querySelectorAll('.slideInf');
      var slideInfsArray = Array.prototype.slice.call(slideInfs);
      initialPos = [];
      slideInfsArray.forEach(function(el){
        var left = Math.floor( parseInt( el.style.left.slice(0, -2 ) ) ); 
        initialPos.push( left );
      });
    }

    function slightMoveSlides(newX) {
      var slideInfs = document.querySelectorAll('.slideInf');
      var slideInfsArray = Array.prototype.slice.call(slideInfs);
      slideInfsArray.forEach(function(el, i){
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
      carouselInfContent.removeEventListener('mousemove', slightMove);
    }
  }
  function startofs(){
    x = event.touches[0].clientX;
  }
  function moveofs(){
    x2 = event.touches[0].clientX;
    if (x > x2) {
      document.getElementById("car-right").click();
    } else if (x < x2) {
      document.getElementById("car-left").click();

    }
  }
  

</script>