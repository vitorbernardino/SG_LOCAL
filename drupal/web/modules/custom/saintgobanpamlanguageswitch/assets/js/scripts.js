/**
 * @file
 * Global utilities.
 *
 */
;(function ($, Drupal) {
  'use strict'
  jQuery(document).ready(function () {
    $('.language-switch').on('click', '.current-lang', function (e) {
      $(e.target).next().toggleClass('d-flex d-none'),
        $(e.target).find('.fa-solid').toggleClass('fa-angle-down fa-angle-up')
    })

    $(document).on('click', function (e) {
      if ($(e.target).is('.language-switch, .language-switch *') !== true) {
        $('.language-switch .current-lang')
          .next()
          .addClass('d-none')
          .removeClass('d-flex')
        $('.language-switch .current-lang .fa-solid')
          .addClass('fa-angle-down')
          .removeClass('fa-angle-up')
      }
    })
  })
})(jQuery, Drupal)