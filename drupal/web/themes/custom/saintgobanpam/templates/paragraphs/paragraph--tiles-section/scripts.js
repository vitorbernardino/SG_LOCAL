/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {

        var slideIndex = 1;

        $("#closeModal").on('click', function() {
          closeModal()
        })

        function openModal() {
          $("#myModal").addClass('active');
        }

        function closeModal() {
          $("#myModal").removeClass('active');
        }

        function plusSlides(n) {
          showSlides(slideIndex += n);
        }

        showSlides(slideIndex);

        function showSlides(n) {
          var i;
          var slides = document.getElementsByClassName("mySlides");
          // var dots = document.getElementsByClassName("demo");
          // var captionText = document.getElementById("caption");
          if (n > slides.length) {slideIndex = 1}
          if (n < 1) {slideIndex = slides.length}
          for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
          }
          // for (i = 0; i < dots.length; i++) {
          //   dots[i].className = dots[i].className.replace(" active", "");
          // }
          slides[slideIndex-1].style.display = "block";
          // dots[slideIndex-1].className += " active";
          // captionText.innerHTML = dots[slideIndex-1].alt;
        }

        const sliderList = $(".slide-item")

        sliderList.each(function() {
          $(this).on('click', function () {
            openModal()
            showSlides(slideIndex = $(this).data("slide"))
          })
        })

        $("#next").on('click', function() {
          plusSlides(1)
        })

        $("#prev").on('click', function() {
          plusSlides(-1)
        })

  });
})(jQuery, Drupal);



// // Open the Modal
// function openModal() {
//   document.getElementById("myModal").style.display = "block";
// }

// // Close the Modal
// function closeModal() {
//   document.getElementById("myModal").style.display = "none";
// }

// var slideIndex = 1;
// showSlides(slideIndex);

// // Next/previous controls
// function plusSlides(n) {
//   showSlides(slideIndex += n);
// }

// // Thumbnail image controls
// function currentSlide(n) {
//   showSlides(slideIndex = n);
// }

// function showSlides(n) {
//   var i;
//   var slides = document.getElementsByClassName("mySlides");
//   var dots = document.getElementsByClassName("demo");
//   var captionText = document.getElementById("caption");
//   if (n > slides.length) {slideIndex = 1}
//   if (n < 1) {slideIndex = slides.length}
//   for (i = 0; i < slides.length; i++) {
//     slides[i].style.display = "none";
//   }
//   for (i = 0; i < dots.length; i++) {
//     dots[i].className = dots[i].className.replace(" active", "");
//   }
//   slides[slideIndex-1].style.display = "block";
//   dots[slideIndex-1].className += " active";
//   captionText.innerHTML = dots[slideIndex-1].alt;
// }
