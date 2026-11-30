function $(selector, output = "notArray") {
  let elements = document.querySelectorAll(selector);
  if (elements.length > 1) {
    return elements;
  }else if (elements.length == 1) {
    if (output == "array") {
      return elements;
    }else {
      return elements[0];
    }
  }else {
    return undefined;
  }
}
if (document.querySelector('#toggle-navabr')) {
  let toggleBtn       = document.getElementById('toggle-navabr');
  let navbar          = document.getElementById('navabr');
  let langBtn         = document.getElementById('languages-btn');
  let langList        = document.getElementById('languages-list');
  let bwWithUs        = document.getElementById('be-with-us');
  let notContainer    = document.getElementById('not-container');
  let notOverlay      = document.getElementById('not-overlay');

  toggleBtn.addEventListener('click', () => {
    navbar.classList.toggle('active');
  });

  window.addEventListener("click", (e) => {
    if (!e.target.classList.contains("lang-list") && !e.target.classList.contains("flag-image")) {
      if (langList.classList.contains("active")) {
        langList.classList.remove("active");
      }
    }
  });

  langBtn.addEventListener("click", function() {
    langList.classList.toggle("active");
  });

  bwWithUs.addEventListener("click", function () {
    notContainer.classList.add("open");
  });
  notOverlay.addEventListener("click", function () {
    notContainer.classList.remove("open");
  });
  // bwWithUs.addEventListener("click", function() {
  //   if (!document.getElementById("not-overlay")) {
  //     let notContainer = document.createElement("div");
  //     notContainer.classList.add("not-container");
  //     /* ======================================= */
  //     let overlay = document.createElement("div");
  //     overlay.classList.add("not-overlay");
  //     overlay.id = "not-overlay";
  //     overlay.onclick = function () {
  //       this.parentElement.remove();
  //     }
  //     notContainer.appendChild(overlay);
  //     /* ======================================= */
  //     let not = document.createElement("div");
  //     not.classList.add("card");
  //     notContainer.appendChild(not);
  //     /* ======================================= */
  //     let notHeader = document.createElement("h3");
  //     notHeader.classList.add("card-header");
  //     notHeader.append(document.createTextNode("this is a header"));
  //     not.appendChild(notHeader);
  //     /* ======================================= */
  //     let notText = document.createElement("p");
  //     notText.classList.add("lead");
  //     notText.append(document.createTextNode("this is a testing text for test"));
  //     not.appendChild(notText);
  //     /* ======================================= */
  //     let contactBtn = document.createElement("a");
  //     contactBtn.classList.add("contact");
  //     contactBtn.href = "#";
  //     contactBtn.append(document.createTextNode("Contact Us"));
  //     not.appendChild(contactBtn);
  //     /* ======================================= */
  //     document.body.appendChild(notContainer);
  //   }
  // });

}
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
// if (document.getElementById('join-us-card')) {
// let vedPlayer = document.getElementById('video-player');
// let nextBtn = document.getElementById('join-us-next-btn');
// let prevBtn = document.getElementById('join-us-prev-btn');
// let currentV = 0;

// let veds = [
//   "./videos/01.mp4",
//   "./videos/02.mp4",
//   "./videos/03.mp4",
//   "./videos/04.mp4",
// ];

// nextBtn.addEventListener("click", () => {
//   if (currentV < veds.length - 1) {
//     vedPlayer.setAttribute("src", veds[++currentV]);
//   }
// });

// prevBtn.addEventListener("click", () => {
//   if (currentV > 0) {
//     vedPlayer.setAttribute("src", veds[--currentV]);
//   }
// });

// vedPlayer.setAttribute("src", veds[currentV]);

// }
if (document.querySelector('#login')) {
  let inputs = $('input').forEach(input => {
    input.addEventListener('click', () => {
      input.classList.add('active');
    });
    input.addEventListener('focus', () => {
      input.classList.add('active');
    });
    input.addEventListener('blur', () => {
      if (input.value.length == 0) {
        input.classList.remove('active');
      }
    });
  });
}
if (document.querySelectorAll('#model').length > 0) {

  let model         = $('#model');
  let modelBg       = $('#model-bg');
  let close         = $('#model-close');
  let title         = $('#model-title');
  let modelImg      = $('#model-img');
  let description   = $('#model-description');
  let price         = $('#model-price');
  let contact       = $('#model-contact');
  let img           = document.querySelectorAll('.product-img');

  if (document.getElementById("share")) {
    var shareBtn      = $('#share');
    var url           = shareBtn.getAttribute("data-url");
    var productUrl    = `${url}`;
    shareBtn.addEventListener("click", () => {
      shareBtn.classList.add("active")
      window.navigator.clipboard.writeText(productUrl);
    });
  }
  
  function openProduct(productElement) {
    if (document.getElementById("share")) {
      shareBtn.classList.remove("active");
      productUrl              = `${url}&product=${productElement.id}`;
    }
    let viewImg             = productElement.querySelector('img').src;
    title.innerHTML         = productElement.querySelector('.name').innerHTML;
    description.innerHTML   = productElement.querySelector('.description').innerHTML;
    price.innerHTML         = productElement.querySelector('.price').innerHTML;
    contact.href            = productElement.querySelector('.contact').href;
    modelImg.setAttribute('src', viewImg);
    model.classList.add('active');
  }
  
  img.forEach(img => {
    img.addEventListener('click', () => {
      openProduct(img.parentElement);
    });
  });
  
  close.addEventListener('click', () => {
    model.classList.remove('active');
  });
  
  modelBg.addEventListener('click', () => {
    model.classList.remove('active');
  });

  document.addEventListener('DOMContentLoaded', function() {

    let params = new URLSearchParams(location.search);

    let product = null;

    if (product = document.getElementById(`${params.get("product")}`)) {
      setTimeout(() => {
        openProduct(product)
      }, 500);
    }
  });
}
function addProductToCart(countryId, productId) {

  let cartItemsCounterEl = document.getElementById("cart-items-counter");

  fetch('/api/cart.php', {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      country: countryId,
      product: productId,
      count: 1,
      cart: window.cart_id
    }),
  }).then(response => response.json())
    .then(data => {
      if (data && data.response && data.response.cart_id) {
        window.cart_id = data.response.cart_id;
      }
      cartItemsCounterEl.classList.add("active");
      cartItemsCounterEl.innerHTML = data.items_count;
    })
    .catch(e => console.error("error when adding product to cart: " + e));
}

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