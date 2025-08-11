(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.reviewsPage = {
    attach: function (context, settings) {
      // Star rating interaction for review form
      $('.star-rating-input .star-input', context).once('star-rating').on('click', function () {
        var rating = $(this).data('rating');
        var $container = $(this).closest('.star-rating-input');
        
        $container.find('.star-input').removeClass('active');
        $container.find('.star-input').each(function () {
          if ($(this).data('rating') <= rating) {
            $(this).addClass('active');
          }
        });
        
        // Update hidden input value
        $container.siblings('input[name="rating"]').val(rating);
      });

      // Hover effects for star rating
      $('.star-rating-input .star-input', context).hover(
        function () {
          var rating = $(this).data('rating');
          var $container = $(this).closest('.star-rating-input');
          
          $container.find('.star-input').each(function () {
            if ($(this).data('rating') <= rating) {
              $(this).addClass('hover');
            } else {
              $(this).removeClass('hover');
            }
          });
        },
        function () {
          $(this).closest('.star-rating-input').find('.star-input').removeClass('hover');
        }
      );

      // Load more reviews functionality
      $('.load-more-reviews .btn', context).once('load-more').on('click', function (e) {
        e.preventDefault();
        var $button = $(this);
        var page = $button.data('page') || 1;
        
        $button.text('Loading...').prop('disabled', true);
        
        // AJAX call to load more reviews
        $.get('/reviews/ajax/' + page, function (data) {
          $('.reviews-grid').append(data.reviews);
          $button.data('page', page + 1);
          $button.text('Load More Reviews').prop('disabled', false);
          
          if (!data.has_more) {
            $button.hide();
          }
        });
      });

      // Review form validation
      $('.review-form form', context).once('form-validation').on('submit', function (e) {
        var isValid = true;
        var $form = $(this);
        
        // Check required fields
        $form.find('[required]').each(function () {
          if (!$(this).val().trim()) {
            $(this).addClass('error');
            isValid = false;
          } else {
            $(this).removeClass('error');
          }
        });
        
        // Check star rating
        if (!$form.find('input[name="rating"]').val()) {
          alert('Please select a star rating.');
          isValid = false;
        }
        
        if (!isValid) {
          e.preventDefault();
        }
      });
    }
  };

})(jQuery, Drupal);