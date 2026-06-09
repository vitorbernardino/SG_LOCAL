/**
 * @file
 * Global utilities.
 *
 */
(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    const fieldArea = $("#price-form");

    const path = location.host;

    let text =
      "Arraste o arquivo para cá ou procure ele na pasta<br/>(formatos permitidos: .pdf / .doc /.docx)";

    if (path == "www.sgpam.com.ar") {
      text =
        "Arrastra el archivo aquí o búscalo en la carpeta<br/>(formatos permitidos: .pdf / .doc /.docx)";
    }

    fieldArea.append(`<div class='drag-area'> ${text} </div>`);

    fieldArea.append("<div class='doc-preview'></div>");

    fieldArea.find(".drag-area").on({
      dragover: function (e) {
        e.preventDefault();
      },
      drop: function (e) {
        e.preventDefault();
        previewFiles(e.originalEvent.dataTransfer.files);
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(e.originalEvent.dataTransfer.files[0]);
        fieldArea.find('input[type="file"]').prop("files", dataTransfer.files);
      },
    });

    function previewFiles(files) {
      if (files.length == 0) {
        fieldArea.find(".doc-preview").html("");
        return;
      }
      fieldArea.find(".doc-preview").html("");
      fieldArea.find(".doc-preview").append(`<small>${files[0].name}</small>`);
    }

    fieldArea.find(".drag-area").on("click", () => {
      fieldArea.find('input[type="file"]').trigger("click");
    });

    fieldArea.find('input[type="file"]').on("change", function (e) {
      previewFiles(e.originalEvent.target.files);
    });

    fieldArea.find('input[type="submit"]').on("click", () => {
      fieldArea.append(`<div class='drag-area'> ${text} </div>`);
    });
  });

  $("[name=phone_sac]").inputmask("+99 (99) 99999-9999");
  $("[name=phone_price]").inputmask("+99 (99) 99999-9999");
  $("[name=phone_other]").inputmask("+99 (99) 99999-9999");
  $("[name=phone]").inputmask("+99 (99) 99999-9999");
  $("[name=cep_price]").inputmask("99999-999");
  $("[name=cep]").inputmask("99999-999");
  $("[name=cnpj]").inputmask("99.999.999/9999-99");
})(jQuery, Drupal);
