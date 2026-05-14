import $ from 'jquery';
window.$ = window.jQuery = $;
import '@tabler/icons-webfont/dist/tabler-icons.min.css';

import { showToast } from './toast';
import { initPlayer } from './player';
import { initNavigation } from './navigation';
import { initMain } from './main';
import { initFavorite } from './favorite';
//import { initComments } from './comments';
//import { initLikes } from './likes';
import { initShare } from './share-buttons.jquery';

let navigationInstance;

function initDynamicScripts() {

    initMain(showToast, navigationInstance.loadPage, initPlayer);
   // initComments(showToast);
    initPlayer();
    initFavorite(showToast, navigationInstance.loadPage);
    initShare();
}

$(document).ready(function () {
    navigationInstance = initNavigation(initDynamicScripts);
    initDynamicScripts();
});


