export function initLikes() {
    $(document).ready(function () {
        var $postBlock = $('#post-like');

        if ($postBlock.length) {


            var postId = $postBlock.data('post-id');
            var $btn = $('#like-button');
            var $count = $('#like-count');

            $.ajax({
                url: '/posts/' + postId + '/like-status',
                type: 'GET',
                success: function (response) {
                    $btn.toggleClass('liked', response.liked);
                    $count.text(response.likes_count);
                }
            });
        }

        $postBlock.click(function (e) {
            $.ajax({
                url: '/posts/' + postId + '/like',
                type: 'POST',

                success: function (response) {
                    $btn.toggleClass('liked', response.liked);

                    $count.text(response.likes_count).addClass('increase');
                    setTimeout(function () {
                        $count.removeClass('increase');
                    }, 200);
                }
            });
        });
    });
}