/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    let block_media = $("[data-block-type='media-block']");

    for (let index = 0; index < block_media.length; index++) {
      const block = block_media[index];

      if ($(block).find(".grid-images")) {
        const grid = $(block).find(".grid-images");
        const items = $(block).find(".grid-images").children();
        const invert = $(block).find(".grid-images").data("invert");

        let baseHeight = null;

        if (items.length) {
          baseHeight = items[0].clientHeight;

          if (items.length > 1) {
            switch (items.length) {
              case 2:
                $(items[0]).css({
                  top: -baseHeight / items.length,
                });

                if ($(window).width() > 768) {
                  $(grid)
                    .parent()
                    .css({
                      paddingTop: baseHeight / items.length,
                    });
                } else {
                  $(grid).parent().css({
                    paddingTop: 24,
                  });
                }

                break;
              case 3:
                $(items[0]).css({
                  top: -baseHeight / items.length,
                });
                $(items[2]).css({
                  top: -baseHeight / items.length,
                });
                break;
              case 4:
                if ($(window).width() > 768) {
                  $(grid)
                    .parent()
                    .css({
                      paddingTop: baseHeight / items.length,
                    });
                } else {
                  $(grid).parent().css({
                    paddingTop: 24,
                  });
                }

                if (invert) {
                  $(items[1]).css({
                    top: -baseHeight / items.length,
                  });
                  $(items[3]).css({
                    top: -baseHeight / items.length,
                  });
                } else {
                  $(items[0]).css({
                    top: -baseHeight / items.length,
                  });
                  $(items[2]).css({
                    top: -baseHeight / items.length,
                  });
                }

                break;
              default:
                break;
            }
          }
        }
      }
    }
  });
})(jQuery, Drupal);
