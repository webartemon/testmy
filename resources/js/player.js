export function initPlayer() {
    const $floatingBtn = $("#global-play-btn");
    const $footerPlayerContainer = $("#footer-player-container");


    if ($footerPlayerContainer.find("#footer-audio").length === 0) {
        $footerPlayerContainer.append('<audio id="footer-audio" preload="metadata"></audio>');
    }

    const footerAudio = $footerPlayerContainer.find("#footer-audio")[0];
    const $globalPrevBtn = $("#prev-track-btn");
    const $globalNextBtn = $("#next-track-btn");

    const isIOS = /iPad|iPhone|iPod|Macintosh/.test(navigator.userAgent) && !window.MSStream;
    if (isIOS) {
        $('.volume-slider').hide();
    }

    const restoredVol = parseFloat(getCookie("vol")) || 1;
    setVolume(restoredVol);

    const storageKey = "tracksList";

    function setVolume(vol) {
        footerAudio.volume = vol;
        footerAudio.muted = (vol == 0);

        $(".volume-slider").val(vol).each(function () {
            updateSliderBackground($(this));
        });

        if (vol == 0) {
            $(".volume-icon .icon-volume").css('background', `#f44336`);
        } else {
            $(".volume-icon .icon-volume").removeAttr('style');
        }

        setCookie("vol", vol, {expires: 365 * 86400});
    }

    $globalNextBtn.off("click").on("click", nextTrack);
    $globalPrevBtn.off("click").on("click", prevTrack);

    $floatingBtn.off("click").on("click", () => {
        if (footerAudio.paused) {
            footerAudio.play();
        } else {
            footerAudio.pause();
        }
    });

    footerAudio.onplay = () => {
        $floatingBtn.find(".icons").removeClass("icon-play").addClass("icon-pause");
        $(".track.active .play-btn .icons").removeClass("icon-play").addClass("icon-pause");
        $("#footer-player-container").addClass("active");
    };

    footerAudio.onpause = () => {
        $floatingBtn.find(".icons").removeClass("icon-pause").addClass("icon-play");
        $(".track.active .play-btn .icons").removeClass("icon-pause").addClass("icon-play");
    };

    $("#shuffle").off("click").on("click", randomTrack);


    $(document).off("click", ".track .play-btn").on("click", ".track .play-btn", function () {
        const $track = $(this).closest(".track");
        const $playBtn = $track.find(".play-btn");
        if ($track.hasClass("active") && !footerAudio.paused) {
            footerAudio.pause();
            setBtnPlay($track, $playBtn);
            return;
        }

        buildTracksList();

        playAudio($track, $playBtn);
    });

    $(".volume-slider").off("input").on("input", function () {
        const vol = parseFloat($(this).val());
        setVolume(vol);
    });

    $(".volume-icon").off("click").on("click", function () {
        if (footerAudio.muted || footerAudio.volume == 0) {
            const restoredVol = parseFloat(getCookie("vol_old")) || 1;
            footerAudio.muted = false;
            setVolume(restoredVol);
        } else {
            setCookie("vol_old", footerAudio.volume, {expires: 365 * 86400});
            footerAudio.muted = true;
            setVolume(0);
        }
    });

    // --- Следующий трек ---
    function nextTrack() {
        const list = JSON.parse(localStorage.getItem(storageKey) || "[]");
        const currentSrc = localStorage.getItem("currentPlayingSrc") || "";

        const currentIndex = list.findIndex(t => t.url === currentSrc);
        if (list.length === 0) return;

        const nextIndex = (currentIndex + 1) % list.length;
        const nextTrack = list[nextIndex];

        $('#footer-player-container .full-name b').html(nextTrack.artist);
        $('#footer-player-container .full-name span').html(nextTrack.title);
        $('#footer-player-container .rectangle-icon').attr('src', nextTrack.cover);
        $('#footer-player-container .full-time').html(nextTrack.time);
        $('#footer-player-container').attr('data-url-play', nextTrack.url);

        playFromList(nextTrack);
    }

    // --- Предыдущий трек ---
    function prevTrack() {
        const list = JSON.parse(localStorage.getItem(storageKey) || "[]");
        const currentSrc = localStorage.getItem("currentPlayingSrc") || "";
        const currentIndex = list.findIndex(t => t.url === currentSrc);
        if (list.length === 0) return;

        const prevIndex = (currentIndex - 1 + list.length) % list.length;
        const prevTrack = list[prevIndex];

        $('#footer-player-container .full-name b').html(prevTrack.artist);
        $('#footer-player-container .full-name span').html(prevTrack.title);
        $('#footer-player-container .rectangle-icon').attr('src', prevTrack.cover);
        $('#footer-player-container .full-time').html(prevTrack.time);
        $('#footer-player-container').attr('data-url-play', prevTrack.url);

        playFromList(prevTrack);
    }

    function randomTrack() {
        // очищаем старое
        localStorage.removeItem("tracksList");

        // собираем заново
        buildTracksList();

        const list = JSON.parse(localStorage.getItem("tracksList") || "[]");
        if (list.length === 0) return;

        const currentSrc = localStorage.getItem("currentPlayingSrc") || "";

        let randomIndex;
        do {
            randomIndex = Math.floor(Math.random() * list.length);
        } while (list[randomIndex].url === currentSrc && list.length > 1);

        const track = list[randomIndex];

        $('#footer-player-container .full-name b').html(track.artist);
        $('#footer-player-container .full-name span').html(track.title);
        $('#footer-player-container .rectangle-icon').attr('src', track.cover);
        $('#footer-player-container .full-time').html(track.time);
        $('#footer-player-container').attr('data-url-play', track.url);

        playFromList(track);
    }

    // --- Запуск трека из списка ---
    function playFromList(trackObj) {
        if (!trackObj || !trackObj.baseFile) return;

        pauseAllTracks();

        footerAudio.src = trackObj.baseFile;
        footerAudio.load();

        const volume = parseFloat(getCookie("vol")) || 1;
        setVolume(volume);

        localStorage.setItem("currentPlayingSrc", trackObj.url);
        footerAudio.play().catch(err => console.error("Play error", err));

        $(".track").removeClass("active");
        $(".track .play-btn .icons").removeClass("icon-pause").addClass("icon-play");

        const $track = $(`.track[data-base-file="${trackObj.baseFile}"]`);
        if ($track.length) {
            $track.addClass("active")
                .find(".play-btn .icons").removeClass("icon-play").addClass("icon-pause");
        }

        $floatingBtn.find(".icons").removeClass("icon-play").addClass("icon-pause");
    }

    function buildTracksList() {
        const pageTracks = [];

        $(".track").each(function () {
            const $t = $(this);
            const baseFile = $t.data("base-file");

            if (baseFile) {
                pageTracks.push({
                    baseFile,
                    artist: $t.data("base-artist") || "",
                    title: $t.data("base-title") || "",
                    cover: $t.data("base-cover") || "",
                    url: $t.data("base-url") || "",
                    id: $t.data("id") || "",
                    time: $t.data("base-duration") || "0:00",
                    name: $t.data("base-name") || "",
                    pageUrl: window.location.href
                });
            }
        });

        localStorage.setItem("tracksList", JSON.stringify(pageTracks));
    }
    // --- Запуск конкретного трека ---
    function playAudio($track, $playBtn) {
        pauseAllTracks();

        const baseFile = $track.data("base-file");
        const slugFile = $track.data("base-url");
        const timeFile = $track.data("base-duration");

        if (footerAudio.src !== baseFile) {
            footerAudio.src = baseFile;
            footerAudio.load();
        }

        localStorage.setItem("currentPlayingSrc", slugFile);

        const savedVol = parseFloat(getCookie("vol")) || 1;
        setVolume(savedVol);

        footerAudio.play();

        $(".track.active").removeClass("active");
        $track.addClass("active");

        $(".play-btn .icons.icon-pause").removeClass("icon-pause").addClass("icon-play");
        $playBtn.find(".icons").removeClass("icon-play").addClass("icon-pause");

        $('#footer-player-container .full-name b').html($track.data("base-artist"));
        $('#footer-player-container .full-name span').html($track.data("base-title"));
        $('#footer-player-container .rectangle-icon').attr('src', $track.data("base-cover"));
        $('#footer-player-container .full-time').html($track.data("base-duration"));
        $('#footer-player-container').attr('data-url-play', $track.data("base-url"));
    }

    function setBtnPlay($track, $playBtn) {
        $track.removeClass("active");
        $playBtn.find(".icons").removeClass("icon-pause").addClass("icon-play");
        $("#global-play-btn .icons").removeClass("icon-pause").addClass("icon-play");
    }

    function pauseAllTracks() {
        footerAudio.pause();
        $(".track.active").removeClass("active");
        $(".play-btn .icons.icon-pause").removeClass("icon-pause").addClass("icon-play");
    }

    footerAudio.ontimeupdate = () => {
        const percent = (footerAudio.currentTime / footerAudio.duration) * 100 || 0;
        const $activeTrack = $(".track.active");

        $activeTrack.find(".progress").css("width", percent + "%");
        $activeTrack.find(".current-time").text(formatTime(footerAudio.currentTime));

        $('#footer-player-container').find(".progress").css("width", percent + "%");
        $('#footer-player-container').find(".current-time").text(formatTime(footerAudio.currentTime));
    };

    footerAudio.onloadedmetadata = () => {
        const $activeTrack = $(".track.active");
        $activeTrack.find(".duration").text(formatTime(footerAudio.duration));
    };

    footerAudio.onended = () => {
        nextTrack();
    };

    footerAudio.onerror = () => {
        const $activeTrack = $(".track.active");
        $activeTrack.find(".track-error").fadeIn();
        pauseAllTracks();
    };

    $(".progress-bar").off("click").on("click", function (e) {
        const offset = $(this).offset();
        const width = $(this).width();
        const clickX = e.pageX - offset.left;
        const percent = clickX / width;

        if (!isNaN(percent) && footerAudio.duration) {
            footerAudio.currentTime = percent * footerAudio.duration;
        }
    });

    $(".close-player-btn").off("click").on("click", function () {
        $("#footer-player-container").removeClass('active');
        footerAudio.pause();
    });

    $("#start-playlist-btn").on("click", function () {
        const $btn = $(this);
        const targetId = $btn.data("target-id");

        const $track = $(`.track[data-id="${targetId}"]`);
        if (!$track.length) return;

        const $playBtn = $track.find(".play-btn");

        if ($track.hasClass("active") && !footerAudio.paused) {
            footerAudio.pause();

            $btn.find(".icons")
                .removeClass("icon-pause")
                .addClass("icon-play");

            $playBtn.find(".icons")
                .removeClass("icon-pause")
                .addClass("icon-play");

            $("#global-play-btn .icons")
                .removeClass("icon-pause")
                .addClass("icon-play");

            return;
        }

        pauseAllTracks();
        playAudio($track, $playBtn);

        $btn.find(".icons")
            .removeClass("icon-play")
            .addClass("icon-pause");

        $playBtn.find(".icons")
            .removeClass("icon-play")
            .addClass("icon-pause");

        $("#global-play-btn .icons")
            .removeClass("icon-play")
            .addClass("icon-pause");
    });

    function updateSliderBackground($slider) {
        const val = $slider.val();
        const percent = val * 100;
        $slider.css('background-image', `linear-gradient(to right, #9ca3af ${percent}%, rgb(0 0 0 / 3%) ${percent}%)`);
    }

    function getCookie(name) {
        const matches = document.cookie.match(new RegExp(
            "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
        ));
        return matches ? decodeURIComponent(matches[1]) : undefined;
    }

    function setCookie(name, value, options) {
        options = options || {};
        options.path = '/';
        if (typeof options.expires == "number") {
            const d = new Date();
            d.setTime(d.getTime() + options.expires * 1000);
            options.expires = d.toUTCString();
        }
        let updatedCookie = name + "=" + encodeURIComponent(value);
        for (let propName in options) {
            updatedCookie += "; " + propName;
            const propValue = options[propName];
            if (propValue !== true) {
                updatedCookie += "=" + propValue;
            }
        }
        document.cookie = updatedCookie;
    }

    function formatTime(seconds) {
        const min = Math.floor(seconds / 60);
        const sec = Math.floor(seconds % 60);
        return `${min}:${sec < 10 ? "0" + sec : sec}`;
    }

    return {initPlayer};
}
