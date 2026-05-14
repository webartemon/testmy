<div id="footer-player-container" class="player-container">
    <audio id="footer-audio" preload="metadata"></audio>

    <div class="center">
        <div class="footer-player-left">
            <img class="rectangle-icon" src="/images/default-mini.webp" title="Популярна музика">
            <div class="full-name">
                <b>Популярна музика</b>
                <span>Музика онлайн</span>
            </div>
        </div>

        <div id="player-controls" class="player-controls">
            <div class="player-controls__btns">
                <div id="prev-track-btn"><span class="icons icon-prev"></span></div>
                <div id="global-play-btn" class="play-btn__footer"><span class="icons icon-play"></span></div>
                <div id="next-track-btn"><span class="icons icon-next"></span></div>
            </div>
        </div>

        <div class="progress-container">
            <div class="time current-time">0:00</div>
            <div class="progress-bar" id="progress-bar">
                <div class="progress"></div>
            </div>
            <div class="time full-time">0:00</div>
        </div>

        <div class="right-controls">
            <div class="volume-control">
                <div class="volume-icon">
                    <i class="icons icon-volume"></i>
                </div>
                <input type="range" class="volume-slider" min="0" max="1" step="0.01" value="1" style="background-image: linear-gradient(to right, rgb(255, 255, 255) 76%, rgba(0, 0, 0, 0.03) 76%);">
            </div>
            <div class="close-player-btn" onclick="document.getElementById('footer-player-container').classList.remove('active')">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
            </div>
        </div>
    </div>
</div>