// Scroll to Top
window.onscroll = function() {
  const ac_repair_solutions_button = document.querySelector('.scroll-top-btn');
  if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
    ac_repair_solutions_button.style.display = "block";
  } else {
    ac_repair_solutions_button.style.display = "none";
  }
};

document.querySelector('.scroll-top-btn a').onclick = function(event) {
  event.preventDefault();
  window.scrollTo({top: 0, behavior: 'smooth'});
};

// Blog Slider
jQuery(document).ready(function($) {
  const section = $('.blog-section');
  const owl = section.find('.owl-carousel').owlCarousel({
    loop: true,
    nav: true,
    navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
    dots: false,
    rtl: false,
    autoplay: true,
    responsive: {
      0: {        
        items: 1
      },
      768: {
        margin: 30,
        items: 2
      },
      992: {
        margin: 30,
        items: 3
      }
    }
  });

  const section1 = $('.service-section');
  const owl1 = section1.find('.owl-carousel').owlCarousel({
    loop: true,
    nav: false,
    navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
    dots: false,
    rtl: false,
    autoplay: true,
    responsive: {
      0: {        
        items: 1
      },
      768: {
        margin: 20,
        items: 2
      },
      992: {
        margin: 20,
        items: 3
      }
    }
  });
});