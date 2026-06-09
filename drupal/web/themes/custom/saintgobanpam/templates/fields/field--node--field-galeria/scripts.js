(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.fieldGaleriaSlider = {
    attach: function (context) {
      $('.carousel.gallery', context)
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
            { breakpoint: 992, settings: { slidesToShow: 3 } }
          ]
        });
    }
  };
})(jQuery, Drupal);
