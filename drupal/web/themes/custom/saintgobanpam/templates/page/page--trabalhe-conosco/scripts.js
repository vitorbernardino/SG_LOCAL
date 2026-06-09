/**
 * @file
 * Global utilities.
 *
 */

;(function ($, Drupal) {
    'use strict'
    jQuery(document).ready(function () {
        if($("#views-exposed-form-vagas-default").length) {
            let filters = [];

            $("#views-exposed-form-vagas-default #edit-reset").wrap( "<div class='filters d-flex align-items-center'></div>" ).parent().prepend(`<ul class="d-flex align-items-center" id="filters-choices" />`);

            $('#views-exposed-form-vagas-default').on('change', 'select', function (e) {
                let options = Array.from($(e.target)[0].options);
                let label = options.find(o => o.value === e.target.value).text;
                let filter = $( options.find(o => o.value === e.target.value) )[0].parentNode.id;

                if(e.target.value !== "All" && e.target.value != 'created_DESC' && e.target.value != 'created_ASC') {
                    let index = filters.indexOf(filters.find(o => o.filter === filter))

                    if(!filters.find(o => o.filter === filter)) {
                        filters.push({
                            filter: filter,
                            value: e.target.value,
                            label: label
                        })
                    } else {
                        filters[index] = {
                            filter: filter,
                            value: e.target.value,
                            label: label
                        }
                    }
                } else {
                    filters = filters.filter((o) => o.filter !== filter);
                }

                let html = filters.map(function(o){
                    return `<li class="filters-choice"><a class="filters-choice-link d-flex align-items-center" data-filter="${o.filter}" href="javascript:void(0)">${o.label} <i class="fa-solid fa-xmark"></i></a></li>`;
                }).join("");

                document.getElementById("filters-choices").innerHTML = html;
            })

            $('#filters-choices').on('click', '.filters-choice-link', function (e) {
              $(`#${e.target.dataset.filter}`).val("All").change();
            })

            $('#edit-reset').on('click', function(e) {
              e.preventDefault();
              $('#views-exposed-form-vagas-default').trigger("reset");
              document.getElementById("filters-choices").innerHTML = '';
            })
        }
    })
  })(jQuery, Drupal)
