if (document.querySelector('#products-slider')) {
  let transitionEffect = `all 500ms ease-out`;
  let productsList = $('#products-slider .product');
  let productsSlider = $('#products-slider');
  let prevBtn = $('#prev-btn');
  let nextBtn = $('#next-btn');
  let size = productsList[0].clientWidth;
  let slidesInOneSwap = 1;
  let sliderCounter = 0;
  let slidesInOneRow = 4;

  if (productsList.length > slidesInOneRow) {
    function slide(direction, slidesInSwap) {
      if (direction == 'next') {
        if ((sliderCounter + slidesInOneRow) < productsList.length) {
          productsSlider.style.transition = transitionEffect;
          productsSlider.style.transform = `translateX(${size * (slidesInSwap + sliderCounter)}px)`;
          sliderCounter += slidesInSwap;
        }
      } else {
        if (sliderCounter > 0) {
          productsSlider.style.transition = transitionEffect;
          productsSlider.style.transform = `translateX(${size * ((slidesInSwap * -1) + sliderCounter)}px)`;
          sliderCounter -= slidesInSwap;
        }
      }
    }
    console.log(nextBtn)
    nextBtn.addEventListener('click', () => {
      if ((slidesInOneRow + sliderCounter + slidesInOneSwap) > productsList.length) {// if ther is more products to see or it will go 1 time not slidesInOneSwap
        slide('next', 1);
      } else {
        slide('next', slidesInOneSwap);
      }
    });

    prevBtn.addEventListener('click', () => {
      if ((sliderCounter - slidesInOneSwap) < 0) {// if ther is more products to see or it will go 1 time not slidesInOneSwap
        slide('prev', 1);
      } else {
        slide('prev', slidesInOneSwap);
      }
    });
    let autoSlide = setInterval(() => {
      if ((sliderCounter + slidesInOneRow) >= productsList.length) {
        autoDirection = 'back';
      } else if (sliderCounter <= 0) {
        autoDirection = 'front';
      }
      if (autoDirection == 'front') {
        slide('next', 1);
      } else {
        slide('prev', 1);
      }
    }, 3000);
  }
}