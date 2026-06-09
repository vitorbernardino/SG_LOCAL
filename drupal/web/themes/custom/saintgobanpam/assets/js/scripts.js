/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    $("header").on("click", ".hamburger", function (e) {
      $("[data-link='login']").toggleClass("d-block d-none"),
        $(".hamburger, .header-bottom").toggleClass("is-active-menu");

      if ($(".hamburger, .header-bottom").hasClass("is-active-menu")) {
        $("body").addClass("fixed-position");
      } else {
        $("body").removeClass("fixed-position");
      }
    });

    // $(".upload").fileUpload();

    // $(".scrollbar").mCustomScrollbar({
    //   axis:"x" // vertical and horizontal scrollbar
    // });

    let links = $("header .menu-item-link");

    for (let index = 0; index < links.length; index++) {
      const element = links[index];

      if ($(element).is(".btn") && !$(element).parent().is(".level-0")) {
        $(element).parent().addClass("w-100");
      }

      if ($(element).next().length) {
        let classes = Array.from($(element).next()[0].classList);

        if ($(element).next()) {
          $(element)
            .addClass("has-children")
            .append(
              `<i class="d-block fa-solid ms-2 ${
                $(element).parent().is(".level-0")
                  ? "fa-angle-down"
                  : "fa-angle-right"
              }"></i>`
            );
        }
      }
    }

    $(".header").on("click", ".level-0 .menu-item-link ", function (e) {
      if (!$(e.target).attr("href") || $(e.target).attr("href") == "#") {
        e.preventDefault();

        $(".header .header-main-navigation .is-active")
          .not($(e.target).next())
          .not($(e.target))
          .removeClass("is-active");

        if ($(e.target).next().length) {
          $(e.target).toggleClass("is-active");
          $(e.target).parent().toggleClass("is-active");
          $(e.target).next().toggleClass("is-active");
        }
      }
    });

    $("header").before($("header").clone(true).addClass("sticky"));

    let events = ["scroll", "resize"];

    events.forEach((event) => {
      $(window).on(event, function () {
        $(".sticky").toggleClass(
          "stuck",
          $(window).scrollTop() > $("header").outerHeight()
        );
        $("header:not(.sticky)").toggleClass(
          "opacity-0",
          $(window).scrollTop() > $("header").outerHeight()
        );
        $("[data-link='login']").removeClass("d-none").addClass("d-block");
        $(".is-active").removeClass("is-active");
      });
    });

    $(document).on("click", function (e) {
      if (
        $(e.target).is(
          ".header-main-navigation, .header-main-navigation *:not(.menu-item)"
        ) !== true
      ) {
        $(".header-main-navigation .is-active").removeClass("is-active");
      } else if ($(e.target).is(".submenu-panel") == true) {
        $(".header-main-navigation .is-active").removeClass("is-active");
      }
    });

    // $('.menu-destaques').slick({
    //     dots: false,
    //     arrows: false,
    //     infinite: true,
    //     autoplay: true,
    //     autoplaySpeed: 2000,
    //     speed: 300,
    //     slidesToScroll: 1,
    //     slidesToShow: 2,
    //     centerMode: true,
    //     adaptiveHeight: true
    // });

    $("body").on("click", ".yu2fvl", function (e) {
      e.preventDefault();
      $.yu2fvl({ vid: e.target.dataset.id, open: true });
    });

    $(
      ".menu-item-link, .nav-link, .paragraph--type--media-block__cta, .paragraph--type--tabbed-section__tabitem--cta, .cta-item, .paragraph--type--shortcut-card__item--cta, .paragraph--type--slider-hero__cta, .paragraph--type--categories-tab__section-cta, [rel='home'], .read-more > a, .paragraph--type--single-card-panel-block__cta, .paragraph--type--suspended-banner__card--cta, .paragraph--type--header-with-slider__cta > a, .pam-modules__link, .paragraph--type--overflowing-section__card--cta"
    )
      .not(
        ".has-children, [download], [target='_blank'], [href*='#'], .no-loader"
      )
      .on("click", function () {
        $(".default__loader").removeClass("inactive");

        setTimeout(() => {
          $(".default__loader").addClass("inactive");
        }, 7000);
      });
  });
})(jQuery, Drupal);
