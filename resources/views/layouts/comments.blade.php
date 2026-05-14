<div class="comments-container" data-track-id="{{ $track->id }}">
    <h3 class="comments-title">Коментарии</h3>

    <form id="commentForm" class="comment-form">
        <input type="hidden" name="post_id" value="{{ $track->id }}">

        <div class="form-group">
            <input type="text" id="commentName" name="name" placeholder="Ваше имя" required>
        </div>

        <div class="form-group">
            <textarea name="text" placeholder="Ваш комментарий" rows="3" required></textarea>
        </div>

        <button type="submit" class="submit-btn">Отправить</button>
    </form>

    <div id="commentsList" class="comments-list"></div>

    <div id="commentsPagination" class="comments-pagination"></div>
</div>
