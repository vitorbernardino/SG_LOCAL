/**
 * @file
 * Global utilities.
 *
 */
(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    // Featured downloads block (server-rendered by Views block_1).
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
      $("input[name='download_link']").val(this.href);
    });

    // Section download PDF cards (AJAX-loaded — requires event delegation).
    $(document).on("click", ".document-card .document-card__download", function (e) {
      e.preventDefault();
      $(".pam-download-form").addClass("active");

      $("input[name='download_type']").val($(this).data("type"));
      $("input[name='download_name']").val(
        $(this).parent().find(".document-card__title").text().trim()
      );
      $("input[name='download_link']").val(this.href);
    });

    // Section download software cards (AJAX-loaded — requires event delegation).
    $(document).on("click", ".document-card-software .document-card-software__download", function (e) {
      e.preventDefault();
      $(".pam-download-form").addClass("active");

      $("input[name='download_type']").val($(this).data("type"));
      $("input[name='download_name']").val(
        $(this).parent().find(".document-card-software__title").text().trim()
      );
      $("input[name='download_link']").val(this.href);
    });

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
