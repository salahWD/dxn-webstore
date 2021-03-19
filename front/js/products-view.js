if (document.querySelector('#window-view')) {
  let windowBtn = $("#window-view");
  let fullBtn   = $("#full-view");
  
  windowBtn.addEventListener('click', () => {
    windowBtn.classList.add("active");
    fullBtn.classList.remove("active");
    $('.row').classList.add('card-view')
    $('.row').classList.remove('full-view');
    $(".col-md-12", "array").forEach(product => {
      product.classList.add("col-md-3");
      product.classList.remove("col-md-12");
    });
  });
  
  fullBtn.addEventListener('click', () => {
    fullBtn.classList.add("active");
    windowBtn.classList.remove("active");
    $('.row').classList.add('full-view');
    $('.row').classList.remove('card-view');
    $(".col-md-3", "array").forEach(product => {
      product.classList.add("col-md-12");
      product.classList.remove("col-md-3");
    });
  });
}