/**
 * @file
 * Global utilities.
 *
 */

(function ($, Drupal) {
  "use strict";
  jQuery(document).ready(function () {
    const events = JSON.parse(document.getElementById('eventsData').dataset.events);

    var currentDate = new Date();
    var today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();

    function generateCalendar(d) {
      function monthDays(month, year) {
        var result = [];
        var days = new Date(year, month, 0).getDate();
        for (var i = 1; i <= days; i++) {
          result.push(i);
        }
        return result;
      }

      Date.prototype.monthDays = function () {
        var d = new Date(this.getFullYear(), this.getMonth() + 1, 0);
        return d.getDate();
      };

      var details = {
        totalDays: monthDays(d.getMonth(), d.getFullYear()),
        totalDays: d.monthDays(),
        weekDays: ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sab"],
        months: [
          "JANEIRO",
          "FEVEREIRO",
          "MARÇO",
          "ABRIL",
          "MAIO",
          "JUNHO",
          "JULHO",
          "AGOSTO",
          "SETEMBRO",
          "OUTUBRO",
          "NOVEMBRO",
          "DEZEMBRO",
        ],
      };

      var start = new Date(d.getFullYear(), d.getMonth()).getDay();
      var cal = [];
      var day = 1;

      for (var i = 0; i <= 6; i++) {
        cal.push(["<tr>"]);
        for (var j = 0; j < 7; j++) {
          if (i === 0) {
            cal[i].push(
              "<td class='week-day'>" + details.weekDays[j] + "</td>"
            );
          } else if (day > details.totalDays) {
            cal[i].push("<td>&nbsp;</td>");
          } else {
            if (i === 1 && j < start) {
              cal[i].push("<td>&nbsp;</td>");
            } else {
              const eventsToday = events.filter(function (item) {
                if (
                  item.day == day &&
                  item.month == currentDate.getUTCMonth() + 1
                ) {
                  return item;
                }
              });

              if (
                day == today.getUTCDate() &&
                today.getUTCMonth() == currentDate.getUTCMonth()
              ) {
                if (eventsToday.length > 0) {
                  cal[i].push(
                    `<td class="day eventDay" data-id="${
                      eventsToday[0].id
                    }" data-day="${day}" data-week="${
                      details.weekDays[j]
                    }" data-month="${details.months[d.getMonth()]}">` +
                      day +
                      "</td>"
                  );
                } else {
                  cal[i].push(
                    `<td class="day today" data-day="${day}" data-week="${
                      details.weekDays[j]
                    }" data-month="${
                      details.months[d.getMonth()]
                    }"><span class="number">` +
                      day +
                      "</span></td>"
                  );
                }
                day++;
              } else {
                if (eventsToday.length > 0) {
                  cal[i].push(
                    `<td class="day eventDay" data-event="${
                      eventsToday[0].id
                    }" data-day="${day}" data-week="${
                      details.weekDays[j]
                    }" data-month="${
                      details.months[d.getMonth()]
                    }"><span class="number">` +
                      day +
                      "</span></td>"
                  );
                } else {
                  if (day > today.getUTCDate()) {
                    cal[i].push(
                      `<td class="day clicable" data-day="${day}" data-week="${
                        details.weekDays[j]
                      }" data-month="${
                        details.months[d.getMonth()]
                      }"><span class="number" >` +
                        day +
                        "</span></td>"
                    );
                  } else {
                    cal[i].push(
                      '<td class="day"><span class="number">' +
                        day +
                        "</span></td>"
                    );
                  }
                }

                day++;
              }
            }
          }
        }
        cal[i].push("</tr>");
      }

      cal = cal
        .reduce(function (a, b) {
          return a.concat(b);
        }, [])
        .join("");
      jQuery("#calendar").html(cal);
      jQuery("#month").text(details.months[d.getMonth()]);
      // jQuery('#year').text(d.getFullYear());

      const days = document.querySelectorAll(".clicable");

      Array.prototype.forEach.call(days, function (element) {
        element.addEventListener("click", function (element) {
          eventDay.innerHTML = this.dataset.day;
          eventMonth.innerHTML = "de " + this.dataset.month.toLowerCase();
          eventWeek.innerHTML = this.dataset.week;
          if (this.dataset.event) {
            axios({
              method: "get",
              url: `/wp-json/api/events/${this.dataset.event}`,
            }).then(function (response) {
              console.log();
              eventTitle.innerHTML = response.data.title;
              eventText.innerHTML = response.data.body;
              eventLink.style.display = "flex";
              eventLink.innerHTML = "link do evento";
            });
          } else {
            eventTitle.innerHTML = "Não existem eventos para esse dia!";
            eventText.innerHTML =
              "desculpe, tente um outro dia ou volte mais tarde!";
            eventLink.style.display = "none";
          }
        });
      });
    }

    generateCalendar(currentDate);

    $("#next").on("click", function () {
      currentMonth = currentMonth + 1;

      if (currentMonth > 0 || currentMonth < 11) {
        currentDate = new Date(currentYear, currentMonth, new Date().getDate());
        generateCalendar(currentDate);
      }
    });

    $("#prev").on("click", function () {
      currentMonth = currentMonth - 1;

      if (currentMonth > 0 || currentMonth < 11) {
        currentDate = new Date(currentYear, currentMonth, new Date().getDate());
        generateCalendar(currentDate);
      }
    });

    $("#calendar-mask").on("click", function () {
      $("#calendar-body").removeClass("active");
      $("#calendar-mask").removeClass("active");
    });
    $("#calendar-caller").on("click", function () {
      $("#calendar-body").addClass("active");
      $("#calendar-mask").addClass("active");
    });
  });
})(jQuery, Drupal);
