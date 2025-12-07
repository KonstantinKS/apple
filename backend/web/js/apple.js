$(function () {
    $('.ajax').on('click', function () {
        $.ajax({
            url: $(this).attr('href'),
            success: function () {
                location.reload();
            },
            error: function (jqXHR) {
                console.log(jqXHR.responseText);
            },
        });

        return false;
    });
});