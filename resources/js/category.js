var filters = {};

// Parse URL parameters, handling nested arrays like manufacturer[0][0]=2
let params = new URLSearchParams(window.location.search);
params.forEach((value, key) => {
    // Skip 'page' parameter as it should reset when filters change
    if (key === 'page') {
        return;
    }
    
    // Extract base filter name (remove array indices like [0][0] or [0][])
    // Examples: 'manufacturer[0][0]' -> 'manufacturer', 'brand[]' -> 'brand'
    const baseKey = key.replace(/\[\d*\](\[\d*\])*$/, '').replace(/\[\]$/, '');
    const normalizedKey = baseKey + '[]';
    
    if (!filters[normalizedKey]) {
        filters[normalizedKey] = [];
    }
    
    // Only add if value is not already in the array
    if (!filters[normalizedKey].includes(value)) {
        filters[normalizedKey].push(value);
    }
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
            const filterKey = this.name + "[]";
            
            if (!filters.hasOwnProperty(filterKey)) {
                filters[filterKey] = [];
            }

            if (this.checked) {
                if (!filters[filterKey].includes(this.value)) {
                    filters[filterKey].push(this.value);
                }
            } else {
                filters[filterKey] = filters[filterKey].filter(
                    (val) => val !== this.value
                );
                // Remove the filter key from filters object if array becomes empty
                if (filters[filterKey].length === 0) {
                    delete filters[filterKey];
                }
            }

            // Build new URL params only with non-empty filters
            params = new URLSearchParams();

            for (let filterName in filters) {
                // Skip 'page' parameter - filters should always start from page 1
                if (filterName === 'page') {
                    continue;
                }
                // Only add filters that have values
                if (filters[filterName] && filters[filterName].length > 0) {
                    filters[filterName].forEach((value) => {
                        params.append(filterName, value);
                    });
                }
            }
            
            // Update URL - if no filters, just remove search params
            const newSearch = params.toString();
            if (newSearch) {
                window.location.search = newSearch;
            } else {
                // If no filters left, remove all query parameters
                window.location.search = '';
            }
        }
    );

    $("#filters input[type=checkbox].smart-filter").click(function (e) {
        e.preventDefault();
        e.stopPropagation();
        if ($(this).hasClass("uncheck")) {
            // When unchecking, go to root URL (removes the filter completely)
            const rootUrl = $(this).data("root-url");
            // Use replace to avoid adding to browser history
            window.location.replace(rootUrl);
        } else {
            const brandUrl = $(this).data("brand");
            window.location.href = brandUrl;
        }
        return false;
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
