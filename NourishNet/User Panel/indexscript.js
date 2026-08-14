const navbarLinks = document.querySelectorAll(".nav-menu .nav-link");
const menuOpenButton = document.querySelector("#menu-open-button");
const menuCloseButton = document.querySelector("#menu-close-button");

menuOpenButton.addEventListener("click", () => {
  // Toggle mobile menu visibility
  document.body.classList.toggle("show-mobile-menu");
});

// Close menu when the close button is clicked
menuCloseButton.addEventListener("click", () => menuOpenButton.click());

// Close menu when nav link is clicked
navbarLinks.forEach((link) => {
  link.addEventListener("click", () => menuOpenButton.click());
});

/* Initializing Swiper */
let swiper = new Swiper(".slider-wrapper", {
  loop: true,
  grabCursor: true,
  spaceBetween: 25,

  // Pagination bullets
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
    dynamicBullets: true,
  },

  // Navigation arrows
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },

  /* Responsive breakpoints */
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 3,
    },
  },
});


//SWIPER CSS
new Swiper('.card-wrapper', {
  loop: true,
  spaceBetween: 30,

  // Pagination Bullets
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
    dynamicBullets: true
  },

  // Navigation arrows
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  
  breakpoints:{
      0:{
          slidesPerView: 1
      },
      768:{
          slidesPerView: 2
      },
      1024:{
          slidesPerView: 3
      },
  }

});



// MODAL PART
function openModal() {
  const modal = document.getElementById("donationModal");
  modal.style.display = "block";
  modal.querySelector('.modal-content').style.opacity = '1'; // Reset opacity
}

function closeModal() {
  const modal = document.getElementById("donationModal");
  const modalContent = modal.querySelector('.modal-content');

  modalContent.style.animation = 'fadeOut 0.5s forwards'; // Apply fade out animation

  // Use a timeout to close the modal after the animation duration
  setTimeout(() => {
      modal.style.display = "none";
      modalContent.style.animation = ''; // Reset animation
  }, 500); // Match this duration with the CSS fade out duration
}

// MODAL PART


