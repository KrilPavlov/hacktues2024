$("#filters").length > 0 && $("input[type=checkbox]:not(.smart-filter)").length > 0 && $("input[type=checkbox]:not(.smart-filter)").click(function () {
    var a = getCookie(this.name), b = [];
    if (a) {
        var c = a ? JSON.parse(a) : null;
        $.isArray(c) && (b = c)
    }
    if (this.checked) b.push(this.value); else for (var d = 0; d < b.length; d++) b[d] === this.value && b.splice(d, 1);
    setCookie(this.name, JSON.stringify(b)), window.location.reload(!0)
})

$("#filters").length > 0 && $("input[type=checkbox].smart-filter").length > 0 && $("input[type=checkbox].smart-filter").click(function () {
    window.location.href = $(this).data('brand')
})