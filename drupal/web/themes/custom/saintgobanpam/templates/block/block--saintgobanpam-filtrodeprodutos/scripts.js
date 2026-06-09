/**
 * @file
 * Global utilities.
 *
 */

import renderProductsView from "./views.js";

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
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

    if ($(".products-filter").length) {
      var filters = [];

      $("body").on("click", '[rel="filter-toggle"]', function (e) {
        $(".sidebar, body").toggleClass("is-filters-active");
        $(".sidebar, body").find(".products-filter").toggleClass("d-none");
        $(".sidebar, body")
          .find(".products-filter-container")
          .toggleClass("d-none");
      });

      const filterList = $(".filter-title");

      $(".products-filter").on("click", ".filter-title", function (e) {
        filterList.each(function () {
          $(this)
            .parent()
            .removeClass("active")
            .find(".filter-title")
            .next()
            .removeClass("d-flex")
            .addClass("d-none");
        });

        $(this)
          .parent()
          .toggleClass("active")
          .find(".title")
          .next()
          .toggleClass("d-none d-flex");
      });

      $(".products-filter").on(
        "change",
        'input[type="checkbox"]',
        function (e) {
          if (!$("#filters-choices").length) {
            if ($(".webform-submission-produtos-add-form").length) {
              $(".webform-submission-produtos-add-form").append(
                `<div class="mt-4 col-12 d-flex align-items-center"><ul id="filters-choices"></ul><a class="ms-2" rel="clear" href="javascript:void(0)">Limpar Filtros</a></div>`
              );
            }
          }

          if (e.target.dataset.type == "line") {
            filters = filters.filter((item) => {
              if (item.type == "line") {
                return item;
              }
            });
            setTimeout(function () {
              getFamilies(filters);
              getSegments(filters);
              getApplication(filters);
              getTypes(filters);
            }, 200);
          }

          if (e.target.dataset.type == "family") {
            filters = filters.filter((item) => {
              if (item.type == "line" || item.type == "family") {
                return item;
              }
            });
            setTimeout(function () {
              getSegments(filters);
              getApplication(filters);
              getTypes(filters);
            }, 200);
          }

          if (e.target.dataset.type == "segment") {
            filters = filters.filter((item) => {
              if (
                item.type == "line" ||
                item.type == "family" ||
                item.type == "segment"
              ) {
                return item;
              }
            });
            setTimeout(function () {
              getApplication(filters);
              getTypes(filters);
            }, 200);
          }

          if (e.target.dataset.type == "application") {
            filters = filters.filter((item) => {
              if (
                item.type == "line" ||
                item.type == "family" ||
                item.type == "segment" ||
                item.type == "application"
              ) {
                return item;
              }
            });
            setTimeout(function () {
              getTypes(filters);
            }, 200);
          }

          if (e.target.dataset.type == "type") {
            filters = filters.filter((item) => {
              if (
                item.type == "line" ||
                item.type == "family" ||
                item.type == "segment" ||
                item.type == "application" ||
                item.type == "type"
              ) {
                return item;
              }
            });
          }

          if (
            !filters.filter((item) => {
              if (
                e.target.dataset.id === item.id &&
                e.target.value.trim() === item.value.trim()
              ) {
                return item;
              }
            }).length > 0
          ) {
            filters.push({
              value: e.target.value.trim(),
              id: e.target.dataset.id,
              type: e.target.dataset.type,
            });
          } else {
            filters = filters.filter((item) => {
              if (
                e.target.dataset.id !== item.id &&
                e.target.type.trim() !== item.type.trim()
              ) {
                return item;
              }
            });
          }

          let html = filters
            .map(function (item) {
              return `<li class="filters-choice"><a class="filters-choice-link d-flex align-items-center" data-type="${item.type}" data-id="${item.id}" data-filter="${item.value}"  href="javascript:void(0)">${item.value}<i class="fa-solid fa-xmark"></i></a></li>`;
            })
            .join("");

          setTimeout(function () {
            document.getElementById("filters-choices").innerHTML = html;
            getItems();
          }, 100);
        }
      );

      $("body").on("click", ".filters-choice-link", function (e) {
        Array.from($(`.products-filter input[type="checkbox"]`)).forEach(
          (field) => {
            if (
              field.value.trim() == e.target.dataset.filter.trim() &&
              field.dataset.id == e.target.dataset.id
            ) {
              $(field).prop("checked", false);
              filters = filters.filter((item) => {
                if (
                  e.target.dataset.id !== item.id &&
                  e.target.dataset.filter.trim() !== item.value.trim()
                ) {
                  return item;
                }
              });
              $(e.target).parent().remove();

              if (e.target.dataset.type == "line") {
                setTimeout(function () {
                  getFamilies(filters);
                  getSegments(filters);
                  getApplication(filters);
                  getTypes(filters);
                }, 200);
              }

              if (e.target.dataset.type == "family") {
                setTimeout(function () {
                  getSegments(filters);
                  getApplication(filters);
                  getTypes(filters);
                }, 200);
              }

              if (e.target.dataset.type == "segment") {
                setTimeout(function () {
                  getApplication(filters);
                  getTypes(filters);
                }, 200);
              }

              if (e.target.dataset.type == "application") {
                setTimeout(function () {
                  getTypes(filters);
                }, 200);
              }
            }
          }
        );
        getItems();
      });

      $("body").on("click", '[rel="clear"]', function (e) {
        $(`.products-filter input[type="checkbox"]`).prop("checked", false);
        $(".filters-choice").remove();
        filters = [];
        getFamilies(filters);
        getSegments(filters);
        getApplication(filters);
        getTypes(filters);
        getItems();
      });

      $("body").on(
        "click",
        '.sidebar [rel="clear"], .sidebar [rel="close"]',
        function (e) {
          $(".sidebar, body").toggleClass("is-filters-active");
          $(".sidebar, body").find(".products-filter").toggleClass("d-none");
          $(".sidebar, body")
            .find(".products-filter-container")
            .toggleClass("d-none");
        }
      );

      let isLoading = false;
      const navigator = $("#navigator");
      let current = navigator.data("current");
      const max = navigator.data("max");
      let amount = 0;

      function getItems(page = 1, order = "relevance") {
        isLoading = true;
        const string = $("#search-string").val();
        const filters = $("#filters-choices");
        const application = filters.find('[data-type="application"]');
        const line = filters.find('[data-type="line"]');
        const segment = filters.find('[data-type="segment"]');
        const products = filters.find('[data-type="products"]');
        const family = filters.find('[data-type="family"]');
        const type = filters.find('[data-type="type"]');

        let applicationIds = "";
        let familyIds = "";
        let segmentIds = "";
        let productIds = "";
        let familyFamilyIds = "";
        let typeIds = "";

        application.each(function () {
          applicationIds = applicationIds + $(this).data("id") + ",";
        });

        line.each(function () {
          familyIds = familyIds + $(this).data("id") + ",";
        });

        segment.each(function () {
          segmentIds = segmentIds + $(this).data("id") + ",";
        });

        products.each(function () {
          productIds = productIds + $(this).data("id") + ",";
        });

        family.each(function () {
          familyFamilyIds = familyFamilyIds + $(this).data("id") + ",";
        });

        type.each(function () {
          typeIds = typeIds + $(this).data("id") + ",";
        });

        let query = `page=${page}&orderBy=${order}&maxItems=12&name=${string}`;

        const currentPath = location.host;

        if (currentPath == "www.sgpam.com.ar") {
          query = query + "&countryId=0";
        } else {
          query = query + "&countryId=2";
        }

        if (applicationIds != "") {
          query = query + `&applicationIds=${applicationIds.slice(0, -1)}`;
        }

        if (familyIds != "") {
          query = query + `&familyIds=${familyIds.slice(0, -1)}`;
        }

        if (segmentIds != "") {
          query = query + `&segmentIds=${segmentIds.slice(0, -1)}`;
        }

        if (productIds != "") {
          query = query + `&productIds=${productIds.slice(0, -1)}`;
        }

        if (familyFamilyIds != "") {
          query = query + `&familyFamilyIds=${familyFamilyIds.slice(0, -1)}`;
        }

        if (typeIds != "") {
          query = query + `&typeIds=${typeIds.slice(0, -1)}`;
        }

        const productListWrapper = $("#list-of-products");

        $.get(`${baseUrl}/api/Products?${query}`, function (resultado) {
          productListWrapper.html("");
          if (page == 1) {
            amount = resultado.data.length;
          } else {
            amount = (page - 1) * 12 + resultado.data.length;
          }
          $("#resultCounter").html(
            `${amount} <span class="d-none d-md-inline">resultados</span> de ${resultado.totalItems}`
          );
          resultado.data.forEach((item) => {
            productListWrapper.append(renderProductsView(item));
          });
          const navigator = $("#navigator");
          generatePagination(navigator, resultado.page, resultado.totalPages);
          $("#resultMax").html(
            `<strong> ${resultado.totalItems} </strong> Resultados`
          );
        }).then(function () {
          isLoading = false;
        });
      }

      function getFamilies(filters) {
        const familyFilters = $("#familyFilters");

        let familyIds = "";

        filters.forEach(function (item) {
          if ((item.type = "line")) {
            familyIds = familyIds + item.id + ",";
          }
        });

        let query = ``;

        const currentPath = location.host;

        if (currentPath != "www.sgpam.com.br") {
          query = query + "language=es";
        } else {
          query = query + "language=pt-br";
        }

        if (familyIds != "") {
          query = query + `&familyIds=${familyIds.slice(0, -1)}`;
        }

        $.get(`${baseUrl}/api/FamilyFamilies?${query}`, function (resultado) {
          familyFilters.html("");
          console.log(resultado);
          resultado.forEach((item) => {
            familyFilters.append(
              `<li>
                  <div class="custom-checkbox">
                    <span class="input">
                      <input value="${item.name}" type="checkbox" data-id="${item.id}" data-type="family"  />
                      <span></span>
                    </span>
                    <label>${item.name}</label>
                  </div>
                </li>`
            );
          });
        });
      }

      function getSegments(filters) {
        const segmentFilters = $("#segmentFilters");

        let familyIds = "";
        let familyFamilyIds = "";

        filters.forEach(function (item) {
          if (item.type == "line") {
            familyIds = familyIds + item.id + ",";
          }

          if (item.type == "family") {
            familyFamilyIds = familyFamilyIds + item.id + ",";
          }
        });

        let query = ``;

        const currentPath = location.host;

        if (currentPath != "www.sgpam.com.br") {
          query = query + "language=es";
        } else {
          query = query + "language=pt-br";
        }

        if (familyIds != "") {
          query = query + `&familyIds=${familyIds.slice(0, -1)}`;
        }

        if (familyFamilyIds != "") {
          query = query + `&familyFamilyIds=${familyFamilyIds.slice(0, -1)}`;
        }

        $.get(`${baseUrl}/api/Segments?${query}`, function (resultado) {
          segmentFilters.html("");
          console.log(resultado);
          resultado.forEach((item) => {
            segmentFilters.append(
              `<li>
                  <div class="custom-checkbox">
                    <span class="input">
                      <input value="${item.name}" type="checkbox" data-id="${item.id}" data-type="segment"  />
                      <span></span>
                    </span>
                    <label>${item.name}</label>
                  </div>
                </li>`
            );
          });
        });
      }

      function getApplication(filters) {
        const applicationFilters = $("#applicationFilters");

        let familyIds = "";
        let familyFamilyIds = "";
        let segmentIds = "";

        filters.forEach(function (item) {
          if (item.type == "line") {
            familyIds = familyIds + item.id + ",";
          }

          if (item.type == "family") {
            familyFamilyIds = familyFamilyIds + item.id + ",";
          }

          if (item.type == "segment") {
            segmentIds = segmentIds + item.id + ",";
          }
        });

        let query = ``;

        const currentPath = location.host;

        if (currentPath != "www.sgpam.com.br") {
          query = query + "language=es";
        } else {
          query = query + "language=pt-br";
        }

        if (familyIds != "") {
          query = query + `&familyIds=${familyIds.slice(0, -1)}`;
        }

        if (familyFamilyIds != "") {
          query = query + `&familyFamilyIds=${familyFamilyIds.slice(0, -1)}`;
        }

        if (segmentIds != "") {
          query = query + `&segmentIds=${segmentIds.slice(0, -1)}`;
        }

        $.get(`${baseUrl}/api/Applications?${query}`, function (resultado) {
          applicationFilters.html("");
          console.log(resultado);
          resultado.forEach((item) => {
            applicationFilters.append(
              `<li>
                  <div class="custom-checkbox">
                    <span class="input">
                      <input value="${item.name}" type="checkbox" data-id="${item.id}" data-type="application"  />
                      <span></span>
                    </span>
                    <label>${item.name}</label>
                  </div>
                </li>`
            );
          });
        });
      }

      function getTypes(filters) {
        const typeFilters = $("#typeFilters");

        let familyIds = "";
        let familyFamilyIds = "";
        let segmentIds = "";
        let applicationIds = "";

        filters.forEach(function (item) {
          if (item.type == "line") {
            familyIds = familyIds + item.id + ",";
          }

          if (item.type == "family") {
            familyFamilyIds = familyFamilyIds + item.id + ",";
          }

          if (item.type == "segment") {
            segmentIds = segmentIds + item.id + ",";
          }

          if (item.type == "application") {
            applicationIds = applicationIds + item.id + ",";
          }
        });

        let query = ``;

        const currentPath = location.host;

        if (currentPath != "www.sgpam.com.br") {
          query = query + "language=es";
        } else {
          query = query + "language=pt-br";
        }

        if (familyIds != "") {
          query = query + `&familyIds=${familyIds.slice(0, -1)}`;
        }

        if (familyFamilyIds != "") {
          query = query + `&familyFamilyIds=${familyFamilyIds.slice(0, -1)}`;
        }

        if (segmentIds != "") {
          query = query + `&segmentIds=${segmentIds.slice(0, -1)}`;
        }

        if (applicationIds != "") {
          query = query + `&applicationIds=${applicationIds.slice(0, -1)}`;
        }

        $.get(`${baseUrl}/api/Types?${query}`, function (resultado) {
          typeFilters.html("");
          console.log(resultado);
          resultado.forEach((item) => {
            typeFilters.append(
              `<li>
                  <div class="custom-checkbox">
                    <span class="input">
                      <input value="${item.name}" type="checkbox" data-id="${item.id}" data-type="type"  />
                      <span></span>
                    </span>
                    <label>${item.name}</label>
                  </div>
                </li>`
            );
          });
        });
      }

      $("#submit-search").on("click", function () {
        getItems();
      });

      $("#submit-filter-search").on("click", function () {
        getItems();
        $(".sidebar, body").toggleClass("is-filters-active");
        $(".sidebar, body").find(".products-filter").toggleClass("d-none");
        $(".sidebar, body")
          .find(".products-filter-container")
          .toggleClass("d-none");
      });

      function generatePagination(navigator, current, max) {
        let maxButton = 3;
        let startIndex = 1;

        if (max == 2) {
          maxButton = 1;
        }

        if (max == 3) {
          maxButton = 2;
        }

        if (max == 4) {
          maxButton = 3;
        }

        if (current > 2 && current < max) {
          if (current + 2 < max) {
            maxButton = current + 2;
          }

          if (current - 1 > 0) {
            startIndex = current;
          }
        }

        if (current + 1 == max && max > 3) {
          maxButton = current;

          startIndex = current - 2;
        }

        if (current + 2 == max && max > 3) {
          maxButton = current + 1;

          startIndex = current - 1;
        }

        if (current == max) {
          maxButton = max;
          startIndex = max - 3;
          if (max == 2) {
            startIndex = 2;
          }
          if (max == 3) {
            startIndex = 2;
          }
        }

        navigator.html("");
        if (max > 1) {
          if (max >= maxButton) {
            if (current > 1) {
              navigator.append(`
                <li>
                  <a rel="prev"  class="navigateItem" data-to="prev"  href="javascript:void(0)">
                    <i class="fa-solid fa-angle-left"></i>
                    Anterior
                  </a>
                </li>
              `);
            }

            if (current == max) {
              navigator.append(`
                <li>
                   <a class="navigateItem" data-to="1" href="javascript:void(0)">
                    1
                  </a>
                </li>
              `);
              if (max > 4) {
                navigator.append(`
                  <li>
                     <a  href="javascript:void(0)">
                      ...
                    </a>
                  </li>
                `);
              }
            }

            for (let index = startIndex; index <= maxButton; index++) {
              navigator.append(`
                <li>
                  <a class="${
                    index == current ? "active" : "navigateItem"
                  }" data-to="${index}" href="javascript:void(0)">
                    ${index}
                  </a>
                </li>
              `);
            }

            if (current < max) {
              if (current < max - 2) {
                navigator.append(`
                  <li>
                     <a  href="javascript:void(0)">
                      ...
                    </a>
                  </li>
                `);
              }
              navigator.append(`
                <li>
                   <a class="navigateItem" data-to="${max}" href="javascript:void(0)">
                    ${max}
                  </a>
                </li>
              `);
              navigator.append(`
                <li>
                  <a rel="next" class="navigateItem" data-to="next" href="javascript:void(0)">
                    Próximo
                    <i class="fa-solid fa-angle-right"></i>
                  </a>
                </li>
              `);
            }
          }
        }
      }

      generatePagination(navigator, current, max);

      $("#orderBy").on("change", function () {
        getItems(1, $(this).val());
      });

      $("body").on("click", ".navigateItem", function (e) {
        if (isLoading) {
          return;
        }
        const to = $(this).data("to");
        if (to == "next") {
          current = current + 1;
          getItems(current);
          // generatePagination(navigator, current, max);
          return;
        }
        if (to == "prev") {
          current = current - 1;
          getItems(current);
          // generatePagination(navigator, current, max);
          return;
        }
        current = to;
        getItems(current);
        // generatePagination(navigator, current, max);
        return;
      });

      const url = new URL(window.location.href);
      const paramFamilyIds = url.searchParams.get("familyIds");
      const paramFamilyFamilyIds = url.searchParams.get("familyFamilyIds");
      const paramApplicationIds = url.searchParams.get("applicationIds");
      const paramSegmentIds = url.searchParams.get("segmentIds");
      const paramTypeIds = url.searchParams.get("typeIds");

      if (paramFamilyIds) {
        paramFamilyIds.split(",").forEach(function (item) {
          $(`[data-id="${item}"][data-type="line"]`).click();
        });
      }

      if (paramFamilyFamilyIds) {
        paramFamilyFamilyIds.split(",").forEach(function (item) {
          $(`[data-id="${item}"][data-type="family"]`).click();
        });
      }

      if (paramSegmentIds) {
        paramSegmentIds.split(",").forEach(function (item) {
          $(`[data-id="${item}"][data-type="segment"]`).click();
        });
      }

      if (paramApplicationIds) {
        paramApplicationIds.split(",").forEach(function (item) {
          $(`[data-id="${item}"][data-type="application"]`).click();
        });
      }

      if (paramTypeIds) {
        paramTypeIds.split(",").forEach(function (item) {
          $(`[data-id="${item}"][data-type="type"]`).click();
        });
      }
    }
  });
})(jQuery, Drupal);
