(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.helloWorld = {
    attach: function (context, settings) {
      // Add interactive effects
      $('.hello-world-block', context).once('hello-world').each(function() {
        $(this).hover(
          function() {
            $(this).css('transform', 'scale(1.05)');
          },
          function() {
            $(this).css('transform', 'scale(1)');
          }
        );
      });

      // Add click counter for demonstration
      $('.hello-world-block', context).once('click-counter').click(function() {
        var $this = $(this);
        var clicks = $this.data('clicks') || 0;
        clicks++;
        $this.data('clicks', clicks);
        
        // Show temporary message
        var $message = $('<div class="click-message">Clicked ' + clicks + ' times!</div>');
        $message.css({
          'position': 'absolute',
          'background': 'rgba(0,0,0,0.8)',
          'color': 'white',
          'padding': '0.5rem 1rem',
          'border-radius': '5px',
          'font-size': '0.9rem',
          'z-index': 1000,
          'pointer-events': 'none'
        });
        
        $('body').append($message);
        
        var offset = $this.offset();
        $message.css({
          'top': offset.top - 40,
          'left': offset.left + ($this.width() / 2) - ($message.width() / 2)
        });
        
        setTimeout(function() {
          $message.fadeOut(function() {
            $message.remove();
          });
        }, 1500);
      });
    }
  };

})(jQuery, Drupal);