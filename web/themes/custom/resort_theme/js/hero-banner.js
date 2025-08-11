(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.heroBanner = {
    attach: function (context, settings) {
      // Parallax effect for hero banner
      $(window).scroll(function () {
        var scrolled = $(window).scrollTop();
        var rate = scrolled * -0.5;
        $('.hero-banner', context).css('transform', 'translate3d(0, ' + rate + 'px, 0)');
      });

      // Smooth scroll to content when clicking scroll indicator
      $('.scroll-indicator', context).once('hero-scroll').on('click', function () {
        $('html, body').animate({
          scrollTop: $(window).height()
        }, 1000);
      });
    }
  };

})(jQuery, Drupal);