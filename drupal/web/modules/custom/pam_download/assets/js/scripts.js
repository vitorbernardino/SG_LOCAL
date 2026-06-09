/**
 * @file
 * Global utilities.
 *
 */
(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $(".downloads-item--block_1 a").on("click", function (e) {
      e.preventDefault();
      $(".pam-download-form").addClass("active");

      $("input[name='download_type']").val(
        $(this)
          .parent()
          .parent()
          .find(".views-field-field-tipo-de-download a")
          .text()
          .trim()
      );
      $("input[name='download_name']").val(
        $(this).parent().parent().find(".title").text().trim()
      );
      $("input[name='download_link']").val(
        location.href + $(this).attr("href")
      );
    });

    $(".document-card .document-card__download").on("click", function (e) {
      e.preventDefault();
      $(".pam-download-form").addClass("active");

      $("input[name='download_type']").val($(this).dataset("tipo"));
      $("input[name='download_name']").val(
        $(this).parent().find(".document-card__title").text().trim()
      );
      $("input[name='download_link']").val(
        location.href + $(this).attr("href")
      );
    });

    $(".document-card-software .document-card-software__download").on(
      "click",
      function (e) {
        e.preventDefault();
        $(".pam-download-form").addClass("active");

        $("input[name='download_type']").val($(this).dataset("tipo"));
        $("input[name='download_name']").val(
          $(this).parent().find(".document-card-software__title").text().trim()
        );
        $("input[name='download_link']").val(
          location.href + $(this).attr("href")
        );
      }
    );

    $("#edit-phone").inputmask("+99 (99) 99999-9999");
    $("#pam-download-form-cancel").on("click", (e) => {
      e.preventDefault();
      $(".pam-download-form").removeClass("active");
    });

    $(".pam-download-form__modal--close").on("click", (e) => {
      e.preventDefault();
      $(".pam-download-form").removeClass("active");
    });

    if ($("#open-subscribe-form")) {
      $("#open-subscribe-form").on("click", (e) => {
        e.preventDefault();
        $(".pam-download-form").addClass("active");
      });
    }
  });
})(jQuery, Drupal);
