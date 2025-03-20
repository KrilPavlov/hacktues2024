var filters = {};

let params = new URLSearchParams(window.location.search);
params.forEach((value, key) => {
    if (!filters[key]) {
        filters[key] = [];
    }
    filters[key].push(value);
});

console.log("Initial filters:", filters);

function setCookie(a, b, c) {
    "use strict";
    ("" == c || null == c || void 0 == c || "undefined" == c) && (c = 365);
    var d = new Date();
    // console.log(escape(b))
    d.setDate(d.getDate() + c),
        (document.cookie =
            a +
            "=" +
            escape(b) +
            (null === c ? "" : "; expires=" + d.toUTCString()) +
            ";path=/");
}

function getCookie(a) {
    "use strict";
    var b,
        c,
        d,
        e = document.cookie.split(";");
    for (b = 0; b < e.length; b++)
        if (
            ((c = e[b].substr(0, e[b].indexOf("="))),
            (d = e[b].substr(e[b].indexOf("=") + 1)),
            (c = c.replace(/^\s+|\s+$/g, "")),
            c === a)
        )
            return unescape(d);
}

function deleteCookie(a) {
    "use strict";
    getCookie(a) &&
        (document.cookie =
            a +
            "=;path=/;Max-Age=-99999999;expires=Thu, 01 Jan 1970 00:00:01 GMT");
}

$(document).ready(function () {

    $("a.shows").click(function (event) {
        event.preventDefault();

        "null" == $(this).attr("dir")
            ? deleteCookie("shows")
            : setCookie("shows", encodeURIComponent($(this).attr("dir"))),
            window.location.reload(!0);
    });

    $("#order").length > 0 &&
        $(document).on("change", "#order", function () {
            var a = $(this).val();
            0 == a ? deleteCookie("order") : setCookie("order", a),
                window.location.reload(!0);
        });

    $("a.types").click(function (event) {
        event.preventDefault();

        "null" == $(this).attr("dir")
            ? deleteCookie("types")
            : setCookie("types", encodeURIComponent($(this).attr("dir"))),
            window.location.reload(!0);
    });

    $("#filters input[type=checkbox]:not(.smart-filter):not(.no-filter)").click(
        function () {
            if (!filters.hasOwnProperty(this.name + "[]")) {
                filters[this.name + "[]"] = [];
            }

            if (this.checked) {
                if (!filters[this.name + "[]"].includes(this.value)) {
                    filters[this.name + "[]"].push(this.value);
                }
            } else {
                filters[this.name + "[]"] = filters[this.name + "[]"].filter(
                    (val) => val !== this.value
                );
            }

            params = new URLSearchParams();

            for (let filterName in filters) {
                if (filters[filterName].length > 0) {
                    filters[filterName].forEach((value) => {
                        params.append(filterName, value);
                    });
                } else {
                    params.delete(filterName);
                }
            }
            window.location.search = params.toString();
        }
    );

    $("#filters input[type=checkbox].smart-filter").click(function () {
        if ($(this).hasClass("uncheck")) {
            window.location.href = $(this).data("root-url");
        } else {
            window.location.href = $(this).data("brand");
        }
    });

    if ($("#fprice").length > 0 || $("#tprice").length > 0) {
        $(document).on("click", "#go", function () {
            console.log("clicked");
            $("#fprice").val() <= 0
                ? deleteCookie("fprice")
                : setCookie("fprice", encodeURIComponent($("#fprice").val())),
                $("#tprice").val() <= 0
                    ? deleteCookie("tprice")
                    : setCookie(
                          "tprice",
                          encodeURIComponent($("#tprice").val())
                      ),
                window.location.reload(!0);
        }),
            $("#fprice").keypress(function (a) {
                13 == a.which &&
                    ($("#fprice").val() <= 0
                        ? deleteCookie("fprice")
                        : setCookie(
                              "fprice",
                              encodeURIComponent($("#fprice").val())
                          ),
                    window.location.reload(!0));
            }),
            $("#tprice").keypress(function (a) {
                13 == a.which &&
                    ($("#tprice").val() <= 0
                        ? deleteCookie("tprice")
                        : setCookie(
                              "tprice",
                              encodeURIComponent($("#tprice").val())
                          ),
                    window.location.reload(!0));
            });
    }
});

$(document).ready(function () {
    $("input#b2b-price").on("change", function () {
        if ($(this).is(":checked")) {
            $(".price").removeClass("active");
            $(".b2b-price").addClass("active");

            // set back-end cookie
            $.ajax("/b2b/prices-cookie", {
                method: "POST",
            })
                .done(function (res) {
                    location.reload();
                })
                .fail(function (err) {
                    console.log(err);
                });
        } else {
            $(".price").addClass("active");
            $(".b2b-price").removeClass("active");

            $.ajax("/b2b/remove-prices-cookie", {
                method: "POST",
            })
                .done(function (res) {
                    location.reload();
                })
                .fail(function (err) {
                    console.log(err);
                });
        }
    });
});
