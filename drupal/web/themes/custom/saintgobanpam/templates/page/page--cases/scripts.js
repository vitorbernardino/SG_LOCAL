/**
 * @file
 * Global utilities.
 *
 */

;(function ($, Drupal) {
    'use strict'
    jQuery(document).ready(function () {
        if($("#edit-sort-bef-combine").length) {
            $('#views-exposed-form-cases-block-1').on('change', '#edit-sort-bef-combine', function (e) {
                $(this).closest("form").submit()
            })   
        }
    })
  })(jQuery, Drupal)
  