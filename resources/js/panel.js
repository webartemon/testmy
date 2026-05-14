import $ from 'jquery';
import 'bootstrap';
window.$ = window.jQuery = $;

$('body').off('click', '.btn-send').on('click', '.btn-send', function () {
    let $this = $(this);
    let $form = $this.parents('form');

    $('.alert-danger').remove();
    $('.alert-success').fadeOut();
    $('.form-control').removeAttr('style');

    $.ajax({
        url: $form.attr('action'),
        method: 'POST',
        data: new FormData($form[0]),
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (data) {
            if (data.status == 'success') {
                $('.alert-success').text(data.text).fadeIn();

                if(data.reset == true){
                    $($form).trigger('reset');
                }
            }
            window.scrollTo({top: 0, behavior: 'smooth'});
        },
        error: function (error) {
            if (error.status === 422) {
                var errors = error.responseJSON.errors;

                $('.alert-danger').remove();
                for (var field in errors) {

                    var fieldName = field.replace(/\.(\w+)/g, '[$1]');
                    var $input = $('[name="' + fieldName + '"]');
                    if ($input.length) {
                        $input.closest('.form-group').append('<div class="alert-danger mb-2">' + errors[field][0] + '</div>');
                        $input.css('border', '1px solid #F44336');
                    }
                }
            } else {
                console.error(error);
            }
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

    });

    return false;
});

$(document).ready(function () {
    function toggleFtpCard() {
        if ($('select[name="settings[method]"]').val() === 'ftp') {
            $('.card-ftp').show();
        } else {
            $('.card-ftp').hide();
        }
    }

    $('select[name="settings[method]"]').on('change', toggleFtpCard);

    toggleFtpCard();
});
$(document).on('click', '.btn-delete', function(e) {
    e.preventDefault(); // отменяем переход по ссылке

    if (confirm('Вы действительно хотите удалить?')) {

        // Если нужно отправить запрос на сервер:
         window.location.href = $(this).attr('href');
    }
});
$(function () {
    $('#start-btn').on('click', function () {
        $('#start-btn').hide();
        $('#stop-btn').show();
        $('.upload-status').show();

        $.ajax({
            url: $(this).data('route'),
            data: {
                categories: $(".select-categories").val(),
                genres: $(".select-genres").val(),
                pages: $(".select-pages").val()
            },
            method: "POST",
            headers: { "X-CSRF-TOKEN": $("meta[name=\"csrf-token\"]").attr("content") },
            success: function (data) {
                $('#status').text("Статус: " + data.status);
            }
        });
    });

    $('#stop-btn').on('click', function () {
        $('#start-btn').show();
        $('#stop-btn').hide();

        $.ajax({
            url:$(this).data('route'),
            method: "POST",
            headers: { "X-CSRF-TOKEN": $("meta[name=\"csrf-token\"]").attr("content") },
            success: function (data) {
                $('#status').text("Статус: " + data.status);
            }
        });
    });
    if ($(".upload-info").length > 0) {
        setInterval(function () {
            $.get($('.upload-info').data('route'), function (data) {
                $('#status').text("Статус: " + data.status);

                if (data.total > 0) {
                    $('#start-btn').hide();
                    $('#stop-btn').show();
                    $('.upload-status').show();

                    let percent = Math.round((data.current / data.total) * 100);

                    $('#progress-bar').css('width', percent + '%');
                    $('#progress-text').text(`${data.current} / ${data.total} файлов (${percent}%)`);

                    if (data.errors.length > 0) {
                        $('#error-list').html("Ошибки:<br>" + data.errors.join("<br>"));
                    }

                    if (data.status === 'done') {
                        $('#start-btn').show();
                        $('#stop-btn').hide();

                        $('#progress-text').append(" ✅ Завершено");
                    }
                    if (data.status === 'stopped') {
                        $('#start-btn').show();
                        $('#stop-btn').hide();
                    }
                }
            });
        }, 2000);
    }
});
