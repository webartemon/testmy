export function showToast(type, message, duration = 2000) {
    const $toast = $('#'+type);

    $('#success, #error').removeClass('show');

    clearTimeout($toast.data('timeout'));

    $toast
        .text(message)
        .addClass('show');

    const timeout = setTimeout(() => {
        $toast.removeClass('show');
    }, duration);

    $toast.data('timeout', timeout);
}
