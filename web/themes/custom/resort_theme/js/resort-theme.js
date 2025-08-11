(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.resortTheme = {
    attach: function (context, settings) {
      // Smooth scrolling for anchor links
      $('a[href*="#"]', context).once('smooth-scroll').on('click', function (e) {
        if (this.hash !== "") {
          e.preventDefault();
          var hash = this.hash;
          $('html, body').animate({
            scrollTop: $(hash).offset().top - 80
          }, 800);
        }
      });

      // Navbar background change on scroll
      $(window).scroll(function () {
        if ($(window).scrollTop() > 50) {
          $('.navbar').addClass('scrolled');
        } else {
          $('.navbar').removeClass('scrolled');
        }
      });
    }
  };

})(jQuery, Drupal);