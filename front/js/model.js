if (document.querySelectorAll('#model').length > 0){

  let model         = $('#model');
  let modelBg       = $('#model-bg');
  let close         = $('#model-close');
  let title         = $('#model-title');
  let modelImg      = $('#model-img');
  let description   = $('#model-description');
  let price         = $('#model-price');
  let img           = document.querySelectorAll('.product-img');
  
  img.forEach(img => {
    img.addEventListener('click', () => {
      let viewImg     = img.querySelector('img').src;
      let product     = img.parentElement;
      title.innerHTML         = product.querySelector('.name').innerHTML;
      description.innerHTML   = product.querySelector('.description').innerHTML;
      price.innerHTML         = product.querySelector('.price').innerHTML;
      modelImg.setAttribute('src', viewImg);
      model.classList.add('active');
    });
  });
  
  close.addEventListener('click', () => {
    model.classList.remove('active');
  });
  
  modelBg.addEventListener('click', () => {
    model.classList.remove('active');
  });
}