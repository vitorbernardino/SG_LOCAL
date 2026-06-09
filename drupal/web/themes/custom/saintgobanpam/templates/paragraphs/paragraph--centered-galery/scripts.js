(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.centeredGalerySlider = {
    attach: function (context) {
      $('.paragraph--type--centered-galery__slider', context)
        .not('.slick-initialized')
        .slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          infinite: false,
          variableWidth: true,
          responsive: [
            { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1, speed: 1000 } }
          ]
        });
    }
  };

  Drupal.behaviors.centeredGaleryGlide = {
    attach: function (context) {
      if (typeof Glide === 'undefined') return;
      $(once('centered-galery-glide', '.glide', context)).each(function () {
        var focus = $('#glide').data('destaque') || 0;
        new Glide(this, {
          type: 'carousel',
          startAt: 0,
          perView: 4,
          focusAt: focus,
          gap: 0,
          peek: { before: 100, after: 100 },
          breakpoints: {
            1656: { perView: 4, peek: { before: 75, after: 75 } },
            1554: { perView: 3, peek: { before: 200, after: 200 } },
            1498: { perView: 3, peek: { before: 100, after: 100 } },
            1308: { perView: 3, peek: { before: 50, after: 50 } },
            1184: { perView: 2, peek: { before: 200, after: 200 } },
            1128: { perView: 2, peek: { before: 150, after: 150 } },
            1032: { perView: 2, peek: { before: 75, after: 75 } },
            868: { perView: 1, focusAt: 0, peek: { before: 200, after: 200 } },
            790: { perView: 1, focusAt: 0, peek: { before: 150, after: 150 } },
            480: { perView: 1, focusAt: 0, peek: { before: 0, after: 25 } }
          }
        }).mount();
      });
    }
  };
})(jQuery, Drupal);
