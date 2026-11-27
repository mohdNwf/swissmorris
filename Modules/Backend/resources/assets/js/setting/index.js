$(function () {
    // Show / hide secret fields (SMTP password, reCAPTCHA secret)
    $(document).on('click', '.js-toggle-secret', function () {
        const $input = $($(this).data('target'));
        const show = $input.attr('type') === 'password';
        $input.attr('type', show ? 'text' : 'password');
        $(this).find('i').toggleClass('bi-eye', !show).toggleClass('bi-eye-slash', show);
    });

    // SMTP page: host / port / login only apply to the SMTP mailer
    const $protocol = $('#protocol');
    if ($protocol.length) {
        const sync = () => $('.smtp-only').toggleClass('d-none', $protocol.val() !== 'smtp');
        $protocol.on('change', sync);
        sync();

        // Suggest the usual port when the encryption changes
        $('#crypto').on('change', function () {
            const ports = { tls: 587, ssl: 465, none: 25 };
            if (ports[this.value]) $('#port').val(ports[this.value]);
        });
    }

    // System settings: live price preview for the chosen currency
    const $currency = $('#system_currency');
    if ($currency.length) {
        const preview = function () {
            const $opt = $currency.find(':selected');
            const symbol = String($opt.data('symbol') || '');
            const position = $('#currency_position').val() || $opt.data('position') || 'left';
            const decimals = parseInt($('#currency_decimals').val(), 10) || 0;
            const number = (1250).toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            const space = /^\p{L}|\p{L}$/u.test(symbol) ? ' ' : '';
            $('#currency_preview').text(position === 'right' ? number + space + symbol : symbol + space + number);
        };
        $('#system_currency, #currency_position, #currency_decimals').on('change', preview);
        preview();
    }
});
