/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $(".paragraph--type--contact-channels ").on(
      "click",
      ".paragraph--type--contact-channels__item",
      function (e) {
        $(this).toggleClass("active");
      }
    );
  });
})(jQuery, Drupal);
