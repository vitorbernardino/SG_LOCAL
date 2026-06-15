/**
 * @file
 * Global utilities.
 *
 */

import renderDownloadView from "./views.js";

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    function loadAll(reload = false) {
      $(".paragraph--type--section-download__load-more").each(function () {
        const id = $(this).data("id");
        let page = $(`#${id}`).attr("data-page");
        const wrapper = $(`#list-${id}`);
        const view = $(this).data("view");
        if (reload) {
          page = 0;
          wrapper.html("");
        }
        if (page == 0) {
          const type = $(`#${id}`).attr("data-type");

          const text = $("#customDownloadSearch input").val();

          getItems(page, type, text, wrapper, $(`#${id}`), view);

          $(`#${id}`).attr("data-page", parseInt(page) + 1);
        }
      });
    }

    $(".paragraph--type--section-download__load-more").on("click", function () {
      const id = $(this).data("id");
      const page = $(`#${id}`).attr("data-page");
      const type = $(`#${id}`).attr("data-type");

      const wrapper = $(`#list-${id}`);

      const text = $("#customDownloadSearch input").val();

      const view = $(this).data("view");

      getItems(page, type, text, wrapper, $(`#${id}`), view);

      $(`#${id}`).attr("data-page", parseInt(page) + 1);
    });

    let checkedList = [];

    $('#views-exposed-form-downloads-block-2 input[type="checkbox"]').on(
      "change",
      function () {
        checkedList = [];
        $('#views-exposed-form-downloads-block-2 input[type="checkbox"]').each(
          function () {
            if ($(this).is(":checked")) {
              checkedList.push($(this).val());
            }
          }
        );

        $(".paragraph--type--section-download").each(function () {
          if (checkedList.length == 0) {
            $(this).show();
            return;
          }

          if (checkedList.includes($(this).data("type").toString())) {
            $(this).show();
          } else {
            $(this).hide();
          }
        });
      }
    );

    $('input[name="keys"]').on("keyup", function () {
      const value = $(this).val();
      if (value.length > 4 || value.length == "") {
        loadAll(true);
      }
    });

    function getItems(page, type_download, keys, wrapper, action, view) {
      let url = "";
      if (
        window.location.hostname == "saint-gobain-drupal-frontend.ddev.site"
      ) {
        url = `https://saint-gobain-drupal-frontend.ddev.site:511/download-data`;
      } else {
        url = `${window.location.protocol}//${window.location.hostname}:${window.location.port}/download-data`;
      }

      let query = `page=${page}`;

      if (keys != "") {
        query = query + `&keys=${keys}`;
      }

      if (type_download != "") {
        query = query + `&type_download=${type_download}`;
      }

      $.get(`${url}?${query}`, function (resultado) {
        if (
          resultado.metadata.current_page == resultado.metadata.total_pages ||
          resultado.metadata.total_pages == -1
        ) {
          action.hide();
        }

        if (resultado.metadata.total_items == 0) {
          $(
            `.paragraph--type--section-download[data-type="${type_download}"]`
          ).hide();
        }
        resultado.items.forEach((item) => {
          wrapper.append(renderDownloadView(item, view));
        });
        wrapper.find('.document-card-software__title[data-title]').each(function () {
            $(this).attr('title', $(this).data('title'));
        });
        
      });
    }

    loadAll();
  });
})(jQuery, Drupal);
