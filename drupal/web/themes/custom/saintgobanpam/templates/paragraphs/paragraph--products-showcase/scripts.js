/**
 * @file
 * Global utilities.
 *
 */

import renderProductsView from "./view.js";

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    let segmentsId = [];
    let linesId = [];

    $("#clean-filter").on("click", function (e) {
      e.preventDefault();
      segmentsId = [];
      linesId = [];
      $("#filter-list").html("");
      $("#filter-one").val("");
      $("#filter-two").val("");
      $("#search-string").val("");
    });

    $("#filter-one").on("change", function () {
      const rawValue = $(this).val().split("-");

      if (rawValue[0] != "" && !segmentsId.includes(rawValue[0])) {
        segmentsId.push(rawValue[0]);
        $("#filter-list").append(
          `<span data-type="segments" data-id="${rawValue[0]}" class="filter-item">
                  ${rawValue[1]}
                  <svg
                      width="20"
                      height="20"
                      viewBox="0 0 20 20"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                  >
                      <path
                      d="M6.28015 5.22082C6.13798 5.08834 5.94993 5.01622 5.75563 5.01965C5.56133 5.02308 5.37594 5.10179 5.23853 5.2392C5.10112 5.37661 5.02241 5.562 5.01898 5.7563C5.01555 5.9506 5.08767 6.13865 5.22015 6.28082L8.94015 10.0008L5.22015 13.7208C5.14647 13.7895 5.08736 13.8723 5.04637 13.9643C5.00538 14.0563 4.98334 14.1556 4.98156 14.2563C4.97979 14.357 4.99831 14.457 5.03603 14.5504C5.07375 14.6438 5.1299 14.7286 5.20112 14.7999C5.27233 14.8711 5.35717 14.9272 5.45056 14.9649C5.54394 15.0027 5.64397 15.0212 5.74468 15.0194C5.84538 15.0176 5.94469 14.9956 6.03669 14.9546C6.12869 14.9136 6.21149 14.8545 6.28015 14.7808L10.0002 11.0608L13.7202 14.7808C13.7888 14.8545 13.8716 14.9136 13.9636 14.9546C14.0556 14.9956 14.1549 15.0176 14.2556 15.0194C14.3563 15.0212 14.4564 15.0027 14.5498 14.9649C14.6431 14.9272 14.728 14.8711 14.7992 14.7999C14.8704 14.7286 14.9266 14.6438 14.9643 14.5504C15.002 14.457 15.0205 14.357 15.0187 14.2563C15.017 14.1556 14.9949 14.0563 14.9539 13.9643C14.9129 13.8723 14.8538 13.7895 14.7802 13.7208L11.0602 10.0008L14.7802 6.28082C14.9126 6.13865 14.9848 5.9506 14.9813 5.7563C14.9779 5.562 14.8992 5.37661 14.7618 5.2392C14.6244 5.10179 14.439 5.02308 14.2447 5.01965C14.0504 5.01622 13.8623 5.08834 13.7202 5.22082L10.0002 8.94082L6.28015 5.22082Z"
                      fill="#00448A"
                      />
                  </svg>
                  </span>`
        );
        manageFilters();
      }
    });

    $("#filter-two").on("change", function () {
      const rawValue = $(this).val().split("-");

      if (rawValue[0] != "" && !linesId.includes(rawValue[0])) {
        linesId.push(rawValue[0]);
        $("#filter-list").append(
          `<span data-type="lines" data-id="${rawValue[0]}" class="filter-item">
          ${rawValue[1].replaceAll("_", " ")}
          <svg
              width="20"
              height="20"
              viewBox="0 0 20 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
          >
              <path
              d="M6.28015 5.22082C6.13798 5.08834 5.94993 5.01622 5.75563 5.01965C5.56133 5.02308 5.37594 5.10179 5.23853 5.2392C5.10112 5.37661 5.02241 5.562 5.01898 5.7563C5.01555 5.9506 5.08767 6.13865 5.22015 6.28082L8.94015 10.0008L5.22015 13.7208C5.14647 13.7895 5.08736 13.8723 5.04637 13.9643C5.00538 14.0563 4.98334 14.1556 4.98156 14.2563C4.97979 14.357 4.99831 14.457 5.03603 14.5504C5.07375 14.6438 5.1299 14.7286 5.20112 14.7999C5.27233 14.8711 5.35717 14.9272 5.45056 14.9649C5.54394 15.0027 5.64397 15.0212 5.74468 15.0194C5.84538 15.0176 5.94469 14.9956 6.03669 14.9546C6.12869 14.9136 6.21149 14.8545 6.28015 14.7808L10.0002 11.0608L13.7202 14.7808C13.7888 14.8545 13.8716 14.9136 13.9636 14.9546C14.0556 14.9956 14.1549 15.0176 14.2556 15.0194C14.3563 15.0212 14.4564 15.0027 14.5498 14.9649C14.6431 14.9272 14.728 14.8711 14.7992 14.7999C14.8704 14.7286 14.9266 14.6438 14.9643 14.5504C15.002 14.457 15.0205 14.357 15.0187 14.2563C15.017 14.1556 14.9949 14.0563 14.9539 13.9643C14.9129 13.8723 14.8538 13.7895 14.7802 13.7208L11.0602 10.0008L14.7802 6.28082C14.9126 6.13865 14.9848 5.9506 14.9813 5.7563C14.9779 5.562 14.8992 5.37661 14.7618 5.2392C14.6244 5.10179 14.439 5.02308 14.2447 5.01965C14.0504 5.01622 13.8623 5.08834 13.7202 5.22082L10.0002 8.94082L6.28015 5.22082Z"
              fill="#00448A"
              />
          </svg>
          </span>`
        );
        manageFilters();
      }
    });

    $("#filter-three").on("change", function () {
      const value = $(this).val();
      if (value != "") {
        $("#filter-list").append(
          `<span id="${value}" class="filter-item">
          ${value}
          <svg
              width="20"
              height="20"
              viewBox="0 0 20 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
          >
              <path
              d="M6.28015 5.22082C6.13798 5.08834 5.94993 5.01622 5.75563 5.01965C5.56133 5.02308 5.37594 5.10179 5.23853 5.2392C5.10112 5.37661 5.02241 5.562 5.01898 5.7563C5.01555 5.9506 5.08767 6.13865 5.22015 6.28082L8.94015 10.0008L5.22015 13.7208C5.14647 13.7895 5.08736 13.8723 5.04637 13.9643C5.00538 14.0563 4.98334 14.1556 4.98156 14.2563C4.97979 14.357 4.99831 14.457 5.03603 14.5504C5.07375 14.6438 5.1299 14.7286 5.20112 14.7999C5.27233 14.8711 5.35717 14.9272 5.45056 14.9649C5.54394 15.0027 5.64397 15.0212 5.74468 15.0194C5.84538 15.0176 5.94469 14.9956 6.03669 14.9546C6.12869 14.9136 6.21149 14.8545 6.28015 14.7808L10.0002 11.0608L13.7202 14.7808C13.7888 14.8545 13.8716 14.9136 13.9636 14.9546C14.0556 14.9956 14.1549 15.0176 14.2556 15.0194C14.3563 15.0212 14.4564 15.0027 14.5498 14.9649C14.6431 14.9272 14.728 14.8711 14.7992 14.7999C14.8704 14.7286 14.9266 14.6438 14.9643 14.5504C15.002 14.457 15.0205 14.357 15.0187 14.2563C15.017 14.1556 14.9949 14.0563 14.9539 13.9643C14.9129 13.8723 14.8538 13.7895 14.7802 13.7208L11.0602 10.0008L14.7802 6.28082C14.9126 6.13865 14.9848 5.9506 14.9813 5.7563C14.9779 5.562 14.8992 5.37661 14.7618 5.2392C14.6244 5.10179 14.439 5.02308 14.2447 5.01965C14.0504 5.01622 13.8623 5.08834 13.7202 5.22082L10.0002 8.94082L6.28015 5.22082Z"
              fill="#00448A"
              />
          </svg>
          </span>`
        );
        manageFilters();
      }
    });

    const navigator = $("#navigator");
    let current = navigator.data("current");
    const max = navigator.data("max");
    let amount = 0;

    function manageFilters() {
      $("#filter-list .filter-item").each(function (item) {
        $(this).on("click", function (item) {
          if ($(this).data("type") == "segments") {
            segmentsId = segmentsId.filter(
              (item) => item != $(this).data("id")
            );
          }
          if ($(this).data("type") == "lines") {
            linesId = linesId.filter((item) => item != $(this).data("id"));
          }
          $(this).remove();
          $("#filter-one").val("");
          $("#filter-two").val("");
        });
      });
    }

    function getItems(page = 1, segmentsId, linesId) {
      let normalizedFamilyIds = "";
      let normalizedSegmentIds = "";
      const string = $("#search-string").val();

      linesId.forEach(function (item) {
        normalizedFamilyIds = normalizedFamilyIds + item + ",";
      });

      segmentsId.forEach(function (item) {
        normalizedSegmentIds = normalizedSegmentIds + item + ",";
      });

      let query = `page=${page}&name=${string}&maxItems=12`;

      const currentPath = location.host;

      if (currentPath == "www.sgpam.com.ar") {
        query = query + "&countryId=0";
      } else {
        query = query + "&countryId=2";
      }

      if (normalizedFamilyIds != "") {
        query = query + `&familyIds=${normalizedFamilyIds.slice(0, -1)}`;
      }

      if (normalizedSegmentIds != "") {
        query = query + `&segmentIds=${normalizedSegmentIds.slice(0, -1)}`;
      }

      const productListWrapper = $("#list-of-products");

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
        if (page == 1) {
          amount = resultado.data.length;
        } else {
          amount = (page - 1) * 12 + resultado.data.length;
        }
        $("#resultCounter").html(
          `Mostrando ${amount} <span class="d-none d-md-inline">resultados</span> de ${resultado.totalItems}`
        );
        resultado.data.forEach((item) => {
          productListWrapper.append(renderProductsView(item));
        });
        generatePagination(navigator, resultado.page, resultado.totalPages);
        $("#resultMax").html(
          `<strong> ${resultado.totalItems} </strong> Resultados`
        );
      });
    }

    $("#submit-action").on("click", function () {
      getItems(1, segmentsId, linesId);
    });

    manageFilters();

    function generatePagination(navigator, current, max) {
      let maxButton = 3;
      let startIndex = 1;

      if (current > 2 && current < max) {
        if (current + 2 < max) {
          maxButton = current + 2;
        }

        if (current - 1 > 0) {
          startIndex = current;
        }
      }

      if (current + 1 == max) {
        maxButton = current;

        startIndex = current - 2;
      }

      if (current + 2 == max) {
        maxButton = current + 1;

        startIndex = current - 1;
      }

      if (current == max) {
        maxButton = max;
        startIndex = max - 3;
      }

      navigator.html("");

      if (max != 0) {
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
            navigator.append(`
                <li>
                   <a  href="javascript:void(0)">
                    ...
                  </a>
                </li>
              `);
          }

          for (let index = startIndex; index <= maxButton; index++) {
            navigator.append(`
                <li class="${index == current ? "active" : ""}">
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

    $("body").on("click", ".navigateItem", function (e) {
      const to = $(this).data("to");
      if (to == "next") {
        current = current + 1;
        getItems(current, segmentsId, linesId);
        generatePagination(navigator, current, max);
        return;
      }
      if (to == "prev") {
        current = current - 1;
        getItems(current, segmentsId, linesId);
        generatePagination(navigator, current, max);
        return;
      }
      current = to;
      getItems(current, segmentsId, linesId);
      generatePagination(navigator, current, max);
      return;
    });
  });
})(jQuery, Drupal);
