if (document.querySelector('#products-slider')) {
  let images              = $('.slider .item');
  let headerSlider        = $('#header-slider');
  let leftBtn             = $('#left-btn');
  let rightBtn            = $('#right-btn');
  let slideSize           = images[0].clientWidth;
  let sliderCounter       = 0;

  if (images.length > 1) {
    function slide(direction, slidesInSwap) {
      if (direction == 'next') {
        headerSlider.style.transform = `rotateY(${90 * (slidesInSwap + sliderCounter)}deg)`;
        sliderCounter += slidesInSwap;
      }else {
        headerSlider.style.transform = `rotateY(${90 * ((slidesInSwap * -1) + sliderCounter)}deg)`
        sliderCounter -= slidesInSwap;
      }
    }

    function auto_slide() {
      slide('next', 1);
    }

    let autoSlide = setInterval(() => {
      auto_slide();
    }, 6000);

    rightBtn.addEventListener('click', () => {
      slide('next', 1);
      clearTimeout(autoSlide);
      autoSlide = setInterval(() => {
        auto_slide();
      }, 6000);
    });
    
    leftBtn.addEventListener('click', () => {
      slide('prev', 1);
      clearTimeout(autoSlide);
      autoSlide = setInterval(() => {
        auto_slide();
      }, 6000);
    });
  }
}