if (document.querySelector("#pagination")) {
  let pagesList   = $('.row.page');
  let activePage  = 1;

  function addActive(btn) {
    btn.parentElement.querySelectorAll('.active').forEach(removeActive => {
      removeActive.classList.remove('active');
    });
    btn.classList.add('active');
  }

  // current page out animation
  function slidePages(currentPage, nexpage) {
    currentPage.style="";
    // come in animation for new page
    currentPage.ontransitionend = () => {
      currentPage.style = `transition: none;`;
      currentPage.classList.remove('out');
      currentPage.ontransitionend = '';
    };
    currentPage.classList.remove('active');
    currentPage.classList.add('out');
    // come in animation for new page
    nexpage.style = ``;
    nexpage.classList.add('active');
  }
  
  $("#pagination li", 'array').forEach(pageBtn => {
    pageBtn.addEventListener('click', function () {
      addActive(this);// add active class to page btn and remove it from other siblings
      if (this.getAttribute('data-page') != activePage) {
        slidePages(pagesList[activePage-1], pagesList[this.getAttribute('data-page')-1]);
        // change active page variable
        activePage = this.getAttribute('data-page');
        window.scrollTo({
          top: pagesList[this.getAttribute('data-page')-1].offsetTop + 50,
          behavior: 'smooth'
        });
      }
    });
  });
}