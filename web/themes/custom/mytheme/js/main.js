(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.mytheme = {
    attach: function (context, settings) {
      // Like button click effect
      $('.button-like', context).once('like-effect').on('click', function(e) {
        var $btn = $(this);
        
        // Add click animation
        $btn.addClass('clicked');
        
        // Create heart burst effect
        for (var i = 0; i < 6; i++) {
          var $heart = $('<span class="heart-burst">❤️</span>');
          $btn.append($heart);
          
          var angle = (i * 60) * (Math.PI / 180);
          var distance = 50 + Math.random() * 30;
          
          $heart.css({
            position: 'absolute',
            left: '50%',
            top: '50%',
            transform: 'translate(-50%, -50%)',
            opacity: 1,
            fontSize: '20px',
            pointerEvents: 'none'
          }).animate({
            left: '+=' + Math.cos(angle) * distance,
            top: '+=' + Math.sin(angle) * distance,
            opacity: 0,
            fontSize: '30px'
          }, 600, function() {
            $(this).remove();
          });
        }
        
        // Update likes count visually (optimistic update)
        var $count = $('.likes-count');
        var currentText = $count.text();
        var match = currentText.match(/(\d+)/);
        if (match) {
          var newCount = parseInt(match[1]) + 1;
          $count.html('❤️ ' + newCount + ' Likes');
          $count.addClass('updated');
          setTimeout(function() {
            $count.removeClass('updated');
          }, 300);
        }
      });

      // Add fade-in animation to fields
      $('.field, .field-city, .field-category', context).once('field-animation').each(function(index) {
        var $field = $(this);
        $field.css({ opacity: 0, transform: 'translateX(-20px)' });
        setTimeout(function() {
          $field.css({
            transition: 'all 0.5s ease',
            opacity: 1,
            transform: 'translateX(0)'
          });
        }, index * 100);
      });
    }
  };

})(jQuery, Drupal);
