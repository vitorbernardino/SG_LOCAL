/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $("[data-drupal-selector=edit-subject]").val(
      $(".paragraph--type--tab-form-subject__list--item.active").data("subject")
    );

    const tabList = $(".paragraph--type--tab-form-subject__list--item");

    $(".paragraph--type--tab-form-subject").on(
      "click",
      ".paragraph--type--tab-form-subject__list--item",
      function (e) {
        tabList.each(function () {
          $(this).removeClass("active");
        });

        $(this).toggleClass("active");

        const subject = $(this).data("subject");
        $("[data-drupal-selector=edit-subject]").val(subject);
      }
    );
  });
})(jQuery, Drupal);
