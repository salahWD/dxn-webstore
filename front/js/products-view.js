if (document.querySelector('#window-view')) {
  let lgWindow = 'col-lg-4';
  let lgFull = 'col-xl-12';
  let windowBtn = $("#window-view");
  let fullBtn = $("#full-view");

  windowBtn.addEventListener('click', () => {
    windowBtn.classList.add("active");
    fullBtn.classList.remove("active");
    console.log($('.row', "array"));
    $('.row', "array").forEach(row => {
      row.classList.add('card-view');
      row.classList.remove('full-view');
    });
    $(`.${lgFull}`, "array").forEach(product => {
      product.classList.add(lgWindow);
      product.classList.remove(lgFull);
    });
  });

  fullBtn.addEventListener('click', () => {
    fullBtn.classList.add("active");
    windowBtn.classList.remove("active");
    console.log($('.row', "array"));
    $('.row', "array").forEach(row => {
      row.classList.add('full-view');
      row.classList.remove('card-view');
    });
    $(`.${lgWindow}`, "array").forEach(product => {
      product.classList.add(lgFull);
      product.classList.remove(lgWindow);
    });
  });
}