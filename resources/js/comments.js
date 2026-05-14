export function initComments(showToast) {
    $(document).ready(function () {

        const trackId = $('.comments').data('track-id');

        const nameInput = $('#commentName');
        if (nameInput.length) {
            const savedName = localStorage.getItem('comment_name');
            if (savedName) {
                nameInput.val(savedName);
            }
        }

        let currentPage = 1;

        function loadComments(page = 1) {
            const trackId = $('.comments-container').data('track-id');

            $.get('/comments/' + trackId + '/?page=' + page, function (response) {
                let html = '';


                response.data.forEach(function (comment) {
                    html += `
                <div class="comment-card" data-id="${comment.id}">
                    <div class="comment-header">
                        <div class="comment-name">${comment.name}</div>
                        <div class="comment-date">${new Date(comment.created_at).toLocaleString()}</div>
                        ${window.isAuthenticated ? `<a href="#" class="delete-comment" style="color:red; margin-left:10px;">Видалити</a>` : ''}
                    </div>
                    <div class="comment-text">${comment.text}</div>
                </div>
            `;
                });

                if(html.length == ''){
                    html += `<div class="comment-error">Немає коментарів</div>`;
                }

                $('#commentsList').html(html);

                // Построение пагинации
                let pagination = '';
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination += `<a href="#" class="comment-page ${i === response.current_page ? 'active' : ''}" data-page="${i}">${i}</a>`;
                    }
                }

                $('#commentsPagination').html(pagination);
            });
        }

        $(document).on('click', '.comment-page', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            currentPage = page;
            loadComments(page);
        });

        loadComments();

        $("body").off("submit", "#commentForm").on("submit", "#commentForm", function (e) {
            e.preventDefault();

            const nameVal = $('#commentName').val();

            $.ajax({
                url: '/comments/',
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {


                    if (nameInput.length) {
                        localStorage.setItem('comment_name', nameInput.val());
                    }
                    $('#commentForm')[0].reset();
                    loadComments();

                    if ($('#commentName').length) {
                        $('#commentName').val(nameVal);
                    }

                    showToast("Коментар доданий", {type: "success", timeout: 3000});
                },
                error: function (error) {
                    console.error(error.status);
                    if (error.status === 422) {
                        var errors = error.responseJSON.errors;

                        for (var field in errors) {
                            showToast(errors[field][0], {type: "error", timeout: 3000});
                        }
                    } else {
                        showToast("Виникла помилка :(", {type: "error", timeout: 3000});
                        console.error(error);
                    }
                }
            });
        });

    });
}