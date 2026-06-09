/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $("#destaque");

    $(".header-slider__navitem").each(function (index) {
      $(this).on("click", function () {
        removeNavActive();

        $(this).addClass("active");

        $("#destaque").attr("src", $(this).data("url"));

        syncItem($(this).data("id"));
      });
    });

    $(".header-slider__item").each(function (index) {
      $(this).on("click", function () {
        removeItemActive();

        $(this).addClass("active");

        $("#destaque").attr("src", $(this).data("url"));

        syncNav($(this).data("id"));
      });
    });

    function removeNavActive() {
      $(".header-slider__navitem").each(function (item) {
        $(this).removeClass("active");
      });
    }

    function removeItemActive() {
      $(".header-slider__item").each(function (item) {
        $(this).removeClass("active");
      });
    }

    function syncNav(id) {
      removeNavActive();

      $(`.header-slider__navitem[data-id="${id}"]`).addClass("active");
    }

    function syncItem(id) {
      removeItemActive();

      $(`.header-slider__item[data-id="${id}"]`).addClass("active");
    }
  });
})(jQuery, Drupal);
