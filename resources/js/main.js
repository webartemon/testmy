import $ from "jquery";
import Swiper from "swiper";
import "swiper/css";
import {Navigation} from "swiper/modules";
import "swiper/css/navigation";

export function initMain(showToast, loadPage, initPlayer) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $("meta[name=\"csrf-token\"]").attr("content")
        }
    });

    $('body').off('click', 'a').on('click', ' a', function () {
        $(".drawer-overlay").removeClass("open");
        $("body").removeAttr('style');
    });

    if ($(".swiper").length > 0) {
        const swiper = new Swiper(".swiper", {
            modules: [Navigation],
            slidesPerView: 3,
            spaceBetween: 10,
            breakpoints: {
                768: {
                    slidesPerView: 6
                },
                570: {
                    slidesPerView: 5
                },
                480: {
                    slidesPerView: 4
                },
                360: {
                    slidesPerView: 3
                },
                250: {
                    slidesPerView: 1
                }
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            }
        });
    }

    $("body").off("click", ".btn-send").on("click", ".btn-send", function () {
        const $this = $(this);
        const $form = $this.parents("form");


        $(".alert-danger").remove();
        $(".form-row input, .form-row textarea, .form-row select").removeAttr("style");

        $.ajax({
            url: $form.attr("action"),
            method: "POST",
            data: new FormData($form[0]),
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $("meta[name=\"csrf-token\"]").attr("content")
            },
            success: function (data) {
                if (data.status == "success") {
                    showToast('success', '✓ ' + data.text, 3000);

                    $form[0].reset();
                }
            },
            error: function (error) {
                if (error.status === 422) {
                    var errors = error.responseJSON.errors;

                    $(".alert-danger").remove();
                    for (var field in errors) {
                        $("[name=\"" + field + "\"]").closest(".form-row").append("<div class=\"alert-danger mb-2\">" + errors[field][0] + "</div>");
                        $("[name=\"" + field + "\"]").css("border", "1px solid #F44336");
                    }
                } else {
                    showToast('error', 'Возникла ошибка :(', 3000);
                    console.error(error);
                }
            }
        });

        return false;
    });

    $('#searchForm, #mobileSearch').submit(function (event) {
        event.preventDefault();

        const formData = $(this).serialize();
        const $form = $(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function (response) {
                loadPage(response.redirect);
                $form[0].reset();
            },
            error: function (error) {
               
            }
        });
    });

    $(document).off("click", ".tabs .tab").on("click", ".tabs .tab", function () {
        let tab = $(this).data('tab');

        if ($(this).hasClass('active')) return;

        $('.tabs .tab').removeClass('active');
        $(this).addClass('active');


        $.post('/api/home/' + tab + '/', function (data) {
            $('#popList').html(data.html);
        });

        if (typeof initDynamicScripts === 'function') {
            initDynamicScripts();
        } else {
            initPlayer();
        }
    });
}
