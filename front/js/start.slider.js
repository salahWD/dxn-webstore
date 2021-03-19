if (document.querySelector('#products-slider')) {
  let transitionEffect    = `all 500ms ease-out`;
  let productsList        = $('.products-slider .product');
  let productsSlider      = $('#products-slider');
  let prevBtn             = $('#prev-btn');
  let nextBtn             = $('#next-btn');
  let size                = productsList[0].clientWidth;
  let slidesInOneRow      = 4;
  let slidesInOneSwap     = 2;
  let sliderCounter       = 0;

  function slide(direction, slidesInSwap) {
    if (direction == 'next') {
      if ((sliderCounter + slidesInOneRow) < productsList.length) {
        productsSlider.style.transition = transitionEffect;
        productsSlider.style.transform = `translateX(${size * (slidesInSwap + sliderCounter)}px)`;
        sliderCounter += slidesInSwap;
      }
    }else {
      if (sliderCounter > 0) {
        productsSlider.style.transition = transitionEffect;
        productsSlider.style.transform = `translateX(${size * ((slidesInSwap * -1) + sliderCounter)}px)`;
        sliderCounter -= slidesInSwap;
      }
    }
  }

  nextBtn.addEventListener('click', () => {
    slide('next', slidesInOneSwap);  
  });

  prevBtn.addEventListener('click', () => {
    slide('prev', slidesInOneSwap);
  });

  let autoSlide = setInterval(() => {
    if ((sliderCounter + slidesInOneRow) >= productsList.length) {
      autoDirection = 'back';
    }else if (sliderCounter <= 0) {
      autoDirection = 'front';
    }
    if (autoDirection == 'front') {
      slide('next', 1);
    }else {
      slide('prev', 1);
    }
  }, 3000);
}