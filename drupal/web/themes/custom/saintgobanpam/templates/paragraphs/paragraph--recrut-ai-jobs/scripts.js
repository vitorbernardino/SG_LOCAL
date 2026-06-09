/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $("#vacancy-action").on("click", function () {
      const string = $("#vacancy-string").val();
      const city = $("#vacancy-city").val();
      const state = $("#vacancy-state").val();
      const country = $("#vacancy-country").val();

      $(".paragraph--type--recrut-ai-jobs__jobitem").each(function () {
        if (string == "" && state == "" && city == "" && country == "") {
          $(this).show();
          return;
        }

        if (
          ($(this).data("title").includes(string) || string == "") &&
          ($(this).data("city") == city || city == "") &&
          ($(this).data("state") == state || state == "") &&
          ($(this).data("country") == country || country == "")
        ) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });
    });

    let filterList = [];

    $("#vacancy-city").on("change", function () {
      const normalizedFilter = filterList.filter((item) => {
        if (item.type != "city") {
          return item;
        }
      });

      if ($(this).val() != "") {
        filterList = normalizedFilter;
        filterList.push({ data: $(this).val(), type: "city" });
      } else {
        filterList = normalizedFilter;
      }

      $("#filter-list").html("");

      filterList.forEach((item) => {
        addFilter(item.data, item.type);
      });

      $(".paragraph--type--recrut-ai-jobs__filter-list--item").on(
        "click",
        function () {
          removeOne($(this).data("type"));
        }
      );
    });

    $("#vacancy-state").on("change", function () {
      const normalizedFilter = filterList.filter((item) => {
        if (item.type != "state") {
          return item;
        }
      });

      if ($(this).val() != "") {
        filterList = normalizedFilter;
        filterList.push({ data: $(this).val(), type: "state" });
      } else {
        filterList = normalizedFilter;
      }

      $("#filter-list").html("");

      filterList.forEach((item) => {
        addFilter(item.data, item.type);
      });

      $(".paragraph--type--recrut-ai-jobs__filter-list--item").on(
        "click",
        function () {
          removeOne($(this).data("type"));
        }
      );
    });

    $("#vacancy-country").on("change", function () {
      const normalizedFilter = filterList.filter((item) => {
        if (item.type != "country") {
          return item;
        }
      });

      if ($(this).val() != "") {
        filterList = normalizedFilter;
        filterList.push({ data: $(this).val(), type: "country" });
      } else {
        filterList = normalizedFilter;
      }

      $("#filter-list").html("");

      filterList.forEach((item) => {
        addFilter(item.data, item.type);
      });

      $(".paragraph--type--recrut-ai-jobs__filter-list--item").on(
        "click",
        function () {
          removeOne($(this).data("type"));
        }
      );
    });

    function removeOne(type) {
      const normalizedFilter = filterList.filter((item) => {
        if (item.type != type) {
          return item;
        }
      });

      filterList = normalizedFilter;

      $("#filter-list").html("");

      filterList.forEach((item) => {
        addFilter(item.data, item.type);
      });

      $(".paragraph--type--recrut-ai-jobs__filter-list--item").on(
        "click",
        function () {
          removeOne($(this).data("type"));
        }
      );

      $(`#vacancy-${type}`).val("");
    }

    function removeAll() {
      $("#vacancy-string").val("");
      $("#vacancy-city").val("");
      $("#vacancy-state").val("");
      $("#vacancy-country").val("");
      filterList = [];
      $("#filter-list").html("");
    }

    function addFilter(data, type) {
      $("#filter-list").prepend(`
          <span data-type="${type}" class="paragraph--type--recrut-ai-jobs__filter-list--item">
            ${data}
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.28015 5.22082C6.13798 5.08834 5.94993 5.01622 5.75563 5.01965C5.56133 5.02308 5.37594 5.10179 5.23853 5.2392C5.10112 5.37661 5.02241 5.562 5.01898 5.7563C5.01555 5.9506 5.08767 6.13865 5.22015 6.28082L8.94015 10.0008L5.22015 13.7208C5.14647 13.7895 5.08736 13.8723 5.04637 13.9643C5.00538 14.0563 4.98334 14.1556 4.98156 14.2563C4.97979 14.357 4.99831 14.457 5.03603 14.5504C5.07375 14.6438 5.1299 14.7286 5.20112 14.7999C5.27233 14.8711 5.35717 14.9272 5.45056 14.9649C5.54394 15.0027 5.64397 15.0212 5.74468 15.0194C5.84538 15.0176 5.94469 14.9956 6.03669 14.9546C6.12869 14.9136 6.21149 14.8545 6.28015 14.7808L10.0002 11.0608L13.7202 14.7808C13.7888 14.8545 13.8716 14.9136 13.9636 14.9546C14.0556 14.9956 14.1549 15.0176 14.2556 15.0194C14.3563 15.0212 14.4564 15.0027 14.5498 14.9649C14.6431 14.9272 14.728 14.8711 14.7992 14.7999C14.8704 14.7286 14.9266 14.6438 14.9643 14.5504C15.002 14.457 15.0205 14.357 15.0187 14.2563C15.017 14.1556 14.9949 14.0563 14.9539 13.9643C14.9129 13.8723 14.8538 13.7895 14.7802 13.7208L11.0602 10.0008L14.7802 6.28082C14.9126 6.13865 14.9848 5.9506 14.9813 5.7563C14.9779 5.562 14.8992 5.37661 14.7618 5.2392C14.6244 5.10179 14.439 5.02308 14.2447 5.01965C14.0504 5.01622 13.8623 5.08834 13.7202 5.22082L10.0002 8.94082L6.28015 5.22082Z" fill="#00448A"/>
            </svg>
          </span>
        `);
    }

    $("#clear-filter").on("click", function (e) {
      e.preventDefault();
      removeAll();
    });
  });
})(jQuery, Drupal);
