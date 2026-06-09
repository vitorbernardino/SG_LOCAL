/**
 * @file
 * Global utilities.
 *
 */
(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $("#edit-phone").inputmask("+99 (99) 99999-9999");
    $("#pam-academy-form-cancel").on("click", (e) => {
      e.preventDefault();
      $(".pam-academy-form").removeClass("active");
    });

    $(".pam-academy-form__modal--close").on("click", (e) => {
      e.preventDefault();
      $(".pam-academy-form").removeClass("active");
    });

    if ($("#open-subscribe-form")) {
      $("#open-subscribe-form").on("click", (e) => {
        e.preventDefault();
        $(".pam-academy-form").addClass("active");
      });
    }
  });
})(jQuery, Drupal);
