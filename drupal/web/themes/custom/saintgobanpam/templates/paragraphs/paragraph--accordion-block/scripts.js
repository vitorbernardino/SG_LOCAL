/**
 * @file
 * Global utilities.
 *
 */

;(function ($, Drupal) {
    'use strict'
    jQuery(document).ready(function () {
      $('.paragraph--type--accordion-block ').on('click', '.paragraph--type--accordion-item', function (e) {
        $(this).toggleClass("active"),
        $(this).find(".text-wrapper").toggleClass("d-none d-block");
      })  
    })
  })(jQuery, Drupal)
  