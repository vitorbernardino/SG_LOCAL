/**
 * @file
 * Global utilities.
 *
 */

import renderProductsView from "./views.js";

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $(".pim-virtual-page__slider--navitem").each(function (index) {
      $(this).on("click", function () {
        removeNavActive();

        $(this).addClass("active");

        $("#destaque").attr("src", $(this).data("url"));

        syncItem($(this).data("id"));
      });
    });

    $(".pim-virtual-page__slider--controlleritem").each(function (index) {
      $(this).on("click", function () {
        removeItemActive();

        $(this).addClass("active");

        $("#destaque").attr("src", $(this).data("url"));

        syncNav($(this).data("id"));
      });
    });

    function removeNavActive() {
      $(".pim-virtual-page__slider--navitem").each(function (item) {
        $(this).removeClass("active");
      });
    }

    function removeItemActive() {
      $(".pim-virtual-page__slider--controlleritem").each(function (item) {
        $(this).removeClass("active");
      });
    }

    function syncNav(id) {
      removeNavActive();

      $(`.pim-virtual-page__slider--navitem[data-id="${id}"]`).addClass(
        "active"
      );
    }

    function syncItem(id) {
      removeItemActive();

      $(`.pim-virtual-page__slider--controlleritem[data-id="${id}"]`).addClass(
        "active"
      );
    }

    const table = $("#dataTable");
    const tableHead = table.find("thead").find("th[data-filter]");

    let filterList = [];
    let filterIndex = [];

    tableHead.each(function () {
      filterList.push($(this).data("filter"));
      filterIndex[$(this).data("filter")] = $(this).index();
    });

    const dnFilters = [];
    if (filterList.includes("DN")) {
      $("#filterDN").prop("disabled", false);
      const dnItems = $(`tbody tr td:nth-child(${filterIndex["DN"] + 1})`);
      dnItems.each(function () {
        if (!dnFilters.includes($(this).html())) {
          dnFilters.push($(this).html());
          $("#filterDN").append(
            $("<option>", {
              value: $(this).html(),
              text: $(this).html(),
            })
          );
        }
      });
    }

    const dn2Filters = [];
    if (filterList.includes("DN2")) {
      $("#filterDN2").prop("disabled", false);
      const dn2Items = $(`tbody tr td:nth-child(${filterIndex["DN2"] + 1})`);
      dn2Items.each(function () {
        if (!dn2Filters.includes($(this).html())) {
          dn2Filters.push($(this).html());
          $("#filterDN2").append(
            $("<option>", {
              value: $(this).html(),
              text: $(this).html(),
            })
          );
        }
      });
    }

    const pnFilters = [];
    if (filterList.includes("PN")) {
      $("#filterPN").prop("disabled", false);
      const pnItems = $(`tbody tr td:nth-child(${filterIndex["PN"] + 1})`);
      pnItems.each(function () {
        if (!pnFilters.includes($(this).html())) {
          pnFilters.push($(this).html());
          $("#filterPN").append(
            $("<option>", {
              value: $(this).html(),
              text: $(this).html(),
            })
          );
        }
      });
    }

    $("#filterDN").on("change", function () {
      const filter = $(this).val();
      $("tbody tr").each(function () {
        if (filter != "") {
          if (
            $(this)
              .find(`td:nth-child(${filterIndex["DN"] + 1}`)
              .html() == filter
          ) {
            $(this).show();
          } else {
            $(this).hide();
          }
          return;
        }
        $(this).show();
      });
    });

    $("#filterDN2").on("change", function () {
      const filter = $(this).val();
      $("tbody tr").each(function () {
        if (filter != "") {
          if (
            $(this)
              .find(`td:nth-child(${filterIndex["DN2"] + 1}`)
              .html() == filter
          ) {
            $(this).show();
          } else {
            $(this).hide();
          }
          return;
        }
        $(this).show();
      });
    });

    $("#filterPN").on("change", function () {
      const filter = $(this).val();
      $("tbody tr").each(function () {
        if (filter != "") {
          if (
            $(this)
              .find(`td:nth-child(${filterIndex["PN"] + 1}`)
              .html() == filter
          ) {
            $(this).show();
          } else {
            $(this).hide();
          }
          return;
        }
        $(this).show();
      });
    });

    const tabbedList = $(".pim-virtual-page__tabbed");
    if (tabbedList) {
      tabbedList.each(function () {
        const navList = $(this).find(".pim-virtual-page__tabbed--nav-item");

        const contentList = $(this).find(
          ".pim-virtual-page__tabbed--content-item"
        );

        navList.each(function () {
          $(this).on("click", function () {
            const id = $(this).data("nav");
            console.log(id);

            navList.each(function () {
              $(this).removeClass("active");
            });

            $(this).addClass("active");

            contentList.each(function () {
              $(this).removeClass("active");
            });

            const activeItem = tabbedList.find(`[data-body=${id}]`);
            console.log(activeItem);
            activeItem.addClass("active");
          });
        });
      });
    }

    const productListWrapper = $("#list-of-products");
    const applicationIds = productListWrapper.data("application");
    const familyIds = productListWrapper.data("line");
    const segmentIds = productListWrapper.data("segments");

    function getItems(page = 1) {
      let query = `page=${page}`;

      const currentPath = location.host;

      if (currentPath == "www.sgpam.com.ar") {
        query = query + "&countryId=0";
      } else {
        query = query + "&countryId=2";
      }

      if (applicationIds != "") {
        query = query + `&applicationIds=${applicationIds}`;
      }

      if (familyIds != "") {
        query = query + `&familyIds=${familyIds}`;
      }

      if (segmentIds != "") {
        query = query + `&segmentIds=${segmentIds}`;
      }

      let baseUrl = "";

      switch (location.hostname) {
        case "saint-gobain-drupal-frontend.ddev.site":
        case "dev-sgpam-com-br.content.saint-gobain.io":
          baseUrl = "https://produto-dev.sgpam.com.br/";
          break;

        default:
          baseUrl = "https://produto.sgpam.com.br/";
          break;
      }

      $.get(`${baseUrl}/api/Products?${query}`, function (resultado) {
        productListWrapper.html("");
        resultado.data.forEach((item) => {
          productListWrapper.append(renderProductsView(item));
        });
        // const navigator = $("#navigator");
        // generatePagination(navigator, resultado.page, resultado.totalItems);
      });
    }

    getItems();
  });
})(jQuery, Drupal);
