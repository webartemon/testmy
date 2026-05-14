export function initFavorite(showToast, loadPage) {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $("meta[name=\"csrf-token\"]").attr("content")
        }
    });


    if ($(".add-favorite").length > 0) {
        const itemsList = $(".add-favorite[data-id]")
            .map((_, el) => el.dataset.id)
            .get();

        $.ajax({
            url: "/favorite/check/",
            type: "POST",
            data: {list: itemsList},
            dataType: "json",
            success(response) {
                if (response.success) {
                    response.success.forEach(id => {
                        $(`#${id} .add-favorite`).addClass("active");
                    });
                }
            },
            error(xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    Object.values(xhr.responseJSON.errors).forEach(msgArr => {

                    });
                } else {
                    console.error(xhr);
                }
            }
        });
    }

    $("body").off("click", ".add-favorite").on("click", ".add-favorite", function (event) {
        event.preventDefault();

        const id = $(this).data("id");
        const $item = $(`#${id} .add-favorite`);

        $.ajax({
            url: "/favorite/set/",
            type: "POST",
            data: {id},
            dataType: "json",
            success(response) {
                if (response.error) {
                    console.log(response.type);
                    return;
                }

                $item.toggleClass("active");

                if ($item.hasClass("active")) {
                    showToast('success', `✓ Добавлено в избранное`, 2000);
                } else {
                    showToast('error', `✓ Удалено с избранного`, 2000);

                    if ($(".favorite-list").length > 0) {
                        loadPage(location.href);
                    }
                }

            },
            error(xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    Object.values(xhr.responseJSON.errors).forEach(msgArr => {

                    });
                } else {
                    console.error(xhr);
                }
            }
        });
        return false;
    });
}