/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $(".paragraph--type--contact-sidebar ").on(
      "click",
      ".paragraph--type--contact-sidebar__item",
      function (e) {
        $(this).toggleClass("active");
      }
    );

    const tabList = $(".paragraph--type--contact-sidebar__form-card--tab-item");
    const tabItem = $(".paragraph--type--contact-sidebar__form-card--item");

    $(".paragraph--type--contact-sidebar ").on(
      "click",
      ".paragraph--type--contact-sidebar__form-card--tab-item",
      function (e) {
        tabList.each(function () {
          $(this).removeClass("active");
        });

        $(this).toggleClass("active");

        const id = $(this).data("id");

        if (id == 3) {
          window.location.assign("/seja-um-parceiro-sgpam");
          return;
        }

        tabItem.each(function () {
          if ($(this).data("id") == id) {
            $(this).addClass("active");
          } else {
            $(this).removeClass("active");
          }
        });
      }
    );
  });
})(jQuery, Drupal);
