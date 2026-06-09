(function ($, Drupal) {
  'use strict';

  function buildResponsive(config) {
    var responsive = [
      { breakpoint: 768, settings: { slidesToShow: 2 } }
    ];
    if (config.slidesToShow) {
      responsive.push({
        breakpoint: 1024,
        settings: { centerMode: false, slidesToShow: parseInt(config.slidesToShow, 10) }
      });
    }
    return responsive;
  }

  function getOptions($el) {
    var data = $el.data();
    var options = {
      dots: !!data.dots,
      infinite: !!data.infinite,
      speed: 300,
      slidesToScroll: 1,
      slidesToShow: 1,
      centerMode: !!data.centerMode,
      adaptiveHeight: !!data.adaptiveHeight,
      mobileFirst: true,
      variableWidth: true,
      responsive: buildResponsive({ slidesToShow: data.slidesToShow })
    };
    if (data.arrows) {
      options.arrows = true;
      options.prevArrow = $('.block-' + data.blockId + '-prev');
      options.nextArrow = $('.block-' + data.blockId + '-next');
    }
    if (data.autoplay) {
      options.autoplay = true;
      options.autoplaySpeed = 2000;
    }
    return options;
  }

  Drupal.behaviors.carouselBlock = {
    attach: function (context) {
      if (typeof $.fn.slick !== 'function') return;
      $('.paragraph--type--carousel-block .carousel', context)
        .not('.slick-initialized')
        .each(function () {
          var $carousel = $(this);
          $carousel.slick(getOptions($carousel));
        });
    }
  };
})(jQuery, Drupal);
