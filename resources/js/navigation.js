export function initNavigation(initDynamicScripts) {
    const loading = document.querySelector('#loading-indicator');
    setActiveNavLink(location.href);

    function loadPage(url, push = true) {
        if (loading) loading.style.display = 'flex';

        fetch(url)
            .then(res => res.text())
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');

                const newContent = doc.querySelector('#content-ajax')?.innerHTML;
                const newTitle = doc.querySelector('title')?.innerText;
                const newDescription = doc.querySelector('meta[name="description"]')?.getAttribute('content');
                const newKeywords = doc.querySelector('meta[name="keywords"]')?.getAttribute('content');

                if (newContent) {
                    document.querySelector('#content-ajax').innerHTML = newContent;
                    initDynamicScripts();

                    const footerAudio = $("#footer-audio")[0];
                    syncActiveTrack(footerAudio);

                    setActiveNavLink(url);

                    window.scrollTo({top: 0, behavior: 'smooth'});

                    if($(window).width() <= 1024){
                        $(".sidebar-hidden").slideUp(300);
                    }

                    $(".burger").removeClass("active");
                    $("#offcavnas").hide();

                    setTimeout(() => {
                        if (document.activeElement) document.activeElement.blur();

                        const body = document.body;
                        body.style.pointerEvents = 'none';

                        setTimeout(() => {
                            body.style.pointerEvents = '';
                        }, 50);
                    }, 50);
                }

                if (newTitle) document.title = newTitle;
                if (newDescription) document.querySelector('meta[name="description"]').setAttribute('content', newDescription);
                if (newKeywords) document.querySelector('meta[name="keywords"]').setAttribute('content', newKeywords);

                if (push) history.pushState(null, newTitle || '', url);

                if (loading) loading.style.display = 'none';
            })
            .catch(err => {
                console.error('Ошибка загрузки:', err);
                if (loading) loading.style.display = 'none';
            });
    }

    function syncActiveTrack(footerAudio) {
        const currentSrc = localStorage.getItem("currentPlayingSrc");
        if (!currentSrc) return;

        if (footerAudio.paused) {
            $(".track.active").removeClass("active");
            $(".track .play-btn .icons").removeClass("icon-pause").addClass("icon-play");
            return;
        }

        $(".track.active").removeClass("active");
        $(".track .play-btn .icons").removeClass("icon-pause").addClass("icon-play");

        $(".track").each(function () {
            const $track = $(this);
            const baseFile = $track.data("base-url");

            if (baseFile === currentSrc) {
                $track.addClass("active");
                $track.find(".play-btn .icons").removeClass("icon-play").addClass("icon-pause");
            }
        });
    }

    document.addEventListener('click', function (e) {
        const link = e.target.closest('a');
        if (!link) return;

        const isExternal = link.hostname !== location.hostname;
        const isAnchor = link.href.includes('#');
        const isNoAjax = link.classList.contains('noajax');

        if (isExternal || isAnchor || isNoAjax) return;

        e.preventDefault();
        loadPage(link.href);
    });

    window.addEventListener('popstate', function () {
        loadPage(location.href, false);
    });

    function setActiveNavLink(url) {
        const current = new URL(url, location.origin);
        let currentPath = current.pathname.replace(/\/+$/, "") || "/";

        // Определяем префикс локали (ru)
        const localeMatch = currentPath.match(/^\/(ru|uk|kz)(\/|$)/);
        let localePrefix = "";
        if (localeMatch) {
            localePrefix = `/${localeMatch[1]}`;
            currentPath = currentPath.replace(localePrefix, "") || "/";
        }

        function processBlock(selector) {
            const links = document.querySelectorAll(selector);
            let matched = false;
            let homeLink = null;

            links.forEach(link => {
                let linkPath = new URL(link.href, location.origin).pathname.replace(/\/+$/, "") || "/";

                // Убираем префикс локали из ссылки, если есть
                if (localePrefix && linkPath.startsWith(localePrefix)) {
                    linkPath = linkPath.replace(localePrefix, "") || "/";
                }

                if (linkPath === "/") {
                    homeLink = link;
                }

                if (linkPath === "/") {
                    link.classList.remove("active");
                    return;
                }

                const isActive = currentPath === linkPath || currentPath.startsWith(linkPath + "/");

                if (isActive) {
                    matched = true;
                    link.classList.add("active");
                } else {
                    link.classList.remove("active");
                }
            });

            if (!matched && homeLink) {
                homeLink.classList.add("active");
            }
        }

        processBlock('.sidebar a');
        processBlock('.nav-links a');
        processBlock('.nav-links-sidebar a');
    }

    return {
        loadPage, syncActiveTrack
    };
}
