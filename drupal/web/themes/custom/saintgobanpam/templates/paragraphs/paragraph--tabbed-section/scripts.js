(function ($, Drupal) {
  'use strict';

  var prevArrow = '<button type="button" class="slick-prev"><svg width="7" height="11" viewBox="0 0 7 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.79001 0.229529C5.92784 0.372788 6.00315 0.564907 5.9994 0.763669C5.99565 0.96243 5.91314 1.15157 5.77001 1.28953L1.83201 4.99953L5.77001 8.70953C5.84435 8.77697 5.9044 8.85864 5.9466 8.94971C5.98881 9.04078 6.0123 9.1394 6.01569 9.23971C6.01908 9.34003 6.00229 9.44001 5.96634 9.53372C5.93038 9.62743 5.87598 9.71297 5.80635 9.78527C5.73673 9.85757 5.6533 9.91516 5.56102 9.95463C5.46873 9.9941 5.36945 10.0146 5.26908 10.015C5.16871 10.0154 5.06928 9.99568 4.97668 9.95694C4.88408 9.91821 4.8002 9.86128 4.73001 9.78953L0.230008 5.53953C0.157421 5.46957 0.0996844 5.38569 0.0602489 5.29291C0.0208133 5.20012 0.000488281 5.10034 0.000488281 4.99953C0.000488281 4.89871 0.0208133 4.79893 0.0602489 4.70615C0.0996844 4.61337 0.157421 4.52949 0.230008 4.45953L4.73001 0.209529C4.87327 0.0716989 5.06539 -0.00361659 5.26415 0.000133631C5.46291 0.00388385 5.65205 0.0863929 5.79001 0.229529Z" fill="#00448A"/></svg></button>';
  var nextArrow = '<button type="button" class="slick-next"><svg width="7" height="11" viewBox="0 0 7 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M1.20999 10.7705C1.07216 10.6272 0.996847 10.4351 1.0006 10.2363C1.00435 10.0376 1.08686 9.84843 1.22999 9.71047L5.16799 6.00047L1.22999 2.29047C1.15565 2.22303 1.0956 2.14136 1.0534 2.05029C1.0112 1.95922 0.987703 1.8606 0.984314 1.76029C0.980924 1.65997 0.997706 1.55999 1.03366 1.46628C1.06962 1.37257 1.12402 1.28703 1.19365 1.21473C1.26327 1.14243 1.3467 1.08484 1.43899 1.04537C1.53127 1.0059 1.63055 0.985363 1.73092 0.984966C1.83129 0.984569 1.93072 1.00432 2.02332 1.04306C2.11592 1.08179 2.1998 1.13872 2.26999 1.21047L6.76999 5.46047C6.84258 5.53043 6.90032 5.61431 6.93975 5.70709C6.97919 5.79988 6.99951 5.89966 6.99951 6.00047C6.99951 6.10129 6.97919 6.20107 6.93975 6.29385C6.90032 6.38663 6.84258 6.47051 6.76999 6.54047L2.26999 10.7905C2.12673 10.9283 1.93461 11.0036 1.73585 10.9999C1.53709 10.9961 1.34795 10.9136 1.20999 10.7705Z" fill="#00448A"/></svg></button>';

  Drupal.behaviors.tabbedSectionSlider = {
    attach: function (context) {
      $('.paragraph--type--tabbed-section__tablist', context)
        .not('.slick-initialized')
        .each(function () {
          $(this).slick({
            infinite: false,
            slidesToShow: $(this).data('amount'),
            slidesToScroll: 1,
            variableWidth: true,
            prevArrow: prevArrow,
            nextArrow: nextArrow,
            responsive: [
              { breakpoint: 1024, settings: { slidesToShow: 1, slidesToScroll: 1 } }
            ]
          });
        });
    }
  };

  Drupal.behaviors.tabbedSectionTabs = {
    attach: function (context) {
      $(once('tabbed-section-tabs', '.paragraph--type--tabbed-section', context))
        .on('click', '.paragraph--type--tabbed-section__tablist--item', function (e) {
          e.preventDefault();
          var targetId = $(this).data('id');
          var blockId = $(this).data('blockId');

          $('.paragraph--type--tabbed-section__tablist--item[data-block-id="' + blockId + '"]').removeClass('active');
          $('.paragraph--type--tabbed-section__tablist--item[data-id="' + targetId + '"][data-block-id="' + blockId + '"]').addClass('active');
          $('.paragraph--type--tabbed-section__tabitem[data-block-id="' + blockId + '"]').removeClass('active');
          $('.paragraph--type--tabbed-section__tabitem[id="' + targetId + '"][data-block-id="' + blockId + '"]').addClass('active');
        });
    }
  };
})(jQuery, Drupal);
