if (document.querySelector('#products-slider')) {
  let images = $('.slider .item');
  let headerSlider = $('#header-slider');
  let leftBtn = $('#left-btn');
  let rightBtn = $('#right-btn');
  let slideSize = images[0].clientWidth;
  let sliderCounter = 0;

  if (images.length > 1) {
    function slide(direction, slidesInSwap) {
      if (direction == 'next') {
        headerSlider.style.transform = `rotateY(${90 * (slidesInSwap + sliderCounter)}deg)`;
        sliderCounter += slidesInSwap;
      } else {
        headerSlider.style.transform = `rotateY(${90 * ((slidesInSwap * -1) + sliderCounter)}deg)`
        sliderCounter -= slidesInSwap;
      }
    }

    function startAutoSlide() {
      stopAutoSlide();
      window.autoSlide = setInterval(() => {
        slide('next', 1);
      }, 6000);
    }

    function stopAutoSlide() {
      if (window.autoSlide) clearInterval(window.autoSlide);
    }

    // startAutoSlide();

    rightBtn.addEventListener('click', () => {
      slide('next', 1);
      // startAutoSlide();
    });

    leftBtn.addEventListener('click', () => {
      slide('prev', 1);
      // startAutoSlide();
    });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        stopAutoSlide();
      } else {
        // startAutoSlide();
      }
    });

  }
}