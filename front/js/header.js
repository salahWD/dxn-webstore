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