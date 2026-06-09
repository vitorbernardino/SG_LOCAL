;(function ($, Drupal) {
  'use strict'
  jQuery(document).ready(function () {
    if($(".webform-submission-newsletter-form")) {
      let fields = $(".webform-submission-newsletter-form .form-control");

      for (let index = 0; index < fields.length; index++) {
        const field = fields[index];
        const classList = Array.from(field.classList);
        const attributes = Array.from(field.attributes);

        if(classList.includes("is-invalid")) {
          let errors = [];
          let html = `<div class="errors d-flex flex-column flex-lg-row flex-wrap">`;

          for (let index = 0; index < attributes.length; index++) {
            const attr = attributes[index];

            if(attr.name == 'data-webform-required-error' || attr.name == 'data-webform-pattern-error') {
              errors[attr.name] = attr.value;
              
              html += `<p class="error">${attr.value}.</p>`;
            }
          }

          html += `</div>`;

          if(errors) {
            $(field).closest(".webform-submission-newsletter-form").addClass("is-invalid"),
            $(field).parent().append(html);
          }
        }
      }
    }   
  })
})(jQuery, Drupal)