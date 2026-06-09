/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    const container = $(".paragraph--type--suspended-banner__card");
    const altura = container.height();
    container.attr("style", `top: calc(-${altura}px / 2)`);
  });
})(jQuery, Drupal);
