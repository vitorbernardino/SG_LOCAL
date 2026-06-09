/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    var glideSlides = document.querySelectorAll(".glide__slide");
    if (glideSlides.length > 1) {
      new Glide(".hero-slider", {
        type: "carousel",
        autoplay: 6000,
        hoverpause: true,
        startAt: 0,
        perView: 1,
      }).mount();
    } else {
      document.querySelector(".glide__arrows").style.display = "none";
      document.querySelector(".glide__bullets").style.display = "none";
    }
  });
})(jQuery, Drupal);
