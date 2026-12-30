$(function () {
    const thisYear = new Date().getFullYear();
    [thisYear, thisYear + 1, thisYear + 2].forEach(function (year) {
        $('#year').append($('<option>').val(year).text(year));
    });

    function showMessage(type, text) {
        $('#message').attr('class', 'alert alert-' + type).text(text);
    }

    function nextText(data) {
        if (!data.next) {
            return 'No more holidays in ' + data.country + ' in ' + data.year + '.';
        }
        const days = data.next.daysLeft;
        const when = days === 0 ? 'today' : days === 1 ? 'tomorrow' : 'in ' + days + ' days';
        return 'Next holiday in ' + data.country + ': ' + data.next.name + ', ' + when + '.';
    }

    let request = null;

    function load() {
        if (request) {
            request.abort(); // the user changed the selection before the answer came
        }
        showMessage('secondary', 'Loading...');
        $('#table').addClass('d-none');

        // Our own endpoint, with a relative URL. The browser never calls Nager.Date.
        request = $.ajax({
            url: 'api/holidays.php',
            data: { country: $('#country').val(), year: $('#year').val() },
            dataType: 'json'
        }).done(function (data) {
            showMessage('success', nextText(data));
            $('#rows').empty();
            data.holidays.forEach(function (h) {
                $('<tr>').append(
                    $('<td>').text(h.date),
                    $('<td>').text(h.weekday),
                    $('<td>').text(h.name),
                    $('<td>').text(h.localName)
                ).appendTo('#rows');
            });
            $('#table').toggleClass('d-none', data.holidays.length === 0);
        }).fail(function (xhr, status) {
            if (status !== 'abort') {
                showMessage('danger', xhr.responseJSON?.error || 'Something went wrong.');
            }
        });
    }

    $('#country, #year').on('change', load);
    load();

    $.getJSON('api/health.php', function (health) {
        $('#version').text(health.commit); // the commit that is live
    });
});
