/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    const tabList = $(".paragraph--type--categories-tab__tablist--item");
    const tabContents = $(
      ".paragraph--type--categories-tab__category-card-list"
    );

    function toggleTab(id) {
      tabList.each(function () {
        if ($(this).data("id") == id) {
          $(this).addClass("active");
        } else {
          $(this).removeClass("active");
        }
      });
    }

    function toggleContent(id) {
      tabContents.each(function () {
        if ($(this).data("tab") == id) {
          $(this).addClass("active");
        } else {
          $(this).removeClass("active");
        }
      });
    }

    tabList.each(function () {
      $(this).on("click", function () {
        toggleTab($(this).data("id"));
        toggleContent($(this).data("id"));
      });
    });
  });
})(jQuery, Drupal);
