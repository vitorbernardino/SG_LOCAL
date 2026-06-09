/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    let position = 0;

    for (let index = 0; index < $(".paragraph--type--video-carousel .item").length; index++) {
      const element = $(".paragraph--type--video-carousel .item")[index];
      let vid = $(element).find(".yu2fvl")[0].dataset.id;

      $.get("https://www.googleapis.com/youtube/v3/videos?part=snippet&id=" + vid + "&key=" + "AIzaSyBfcE-uAJShsP-nw7_0ldiGtjuSyvUerNg", function(data) {
        let title = data.items[0].snippet.title;

        $(element).find(".title").html(title);
      });
    }
    
    $(".paragraph--type--video-carousel").on("click", ".navigator", function (e) {
        e.preventDefault();

        let limit = $(e.target).closest(".container").find(".video-carousel").outerWidth();
        let offset = $(e.target).closest(".container").find(".video-carousel").find(".item:not(:first-of-type)").outerWidth();

        $(e.target).closest(".container").find(".video-carousel").find(".item").first().css({
          marginLeft: `${ e.target.attributes.rel.value == 'next' && position <= limit ? (position > -limit ? position-=offset : position) : (position < 0 ? position+=offset : 0) }px`
        });              
    }); 
    
    $(".paragraph--type--video-carousel").on("click", ".yu2fvl-mobile", function (e) {
      e.preventDefault();
      $(e.target).closest(".video-carousel").prev().attr("data-id", e.target.dataset.id).find("img").attr("src", `https://img.youtube.com/vi/${e.target.dataset.id}/default.jpg`)
    });   
  });
})(jQuery, Drupal);
