(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.fieldDepoimentosSlider = {
    attach: function (context) {
      $('.carousel.testimonials', context)
        .not('.slick-initialized')
        .slick({
          dots: false,
          arrows: false,
          infinite: true,
          autoplay: false,
          autoplaySpeed: 2000,
          speed: 300,
          slidesToScroll: 1,
          slidesToShow: 1,
          centerMode: true,
          adaptiveHeight: true,
          mobileFirst: true,
          responsive: [
            { breakpoint: 568, settings: { slidesToShow: 2 } },
            { breakpoint: 992, settings: { centerMode: false, slidesToShow: 3 } }
          ]
        });
    }
  };
})(jQuery, Drupal);
