define(['jquery'], function ($) {
    'use strict';

    return function (config) {
        const isFullScreenEnabled = !!config.isFullScreenEnabled;

        if (isFullScreenEnabled && $('.search-toggle-icon').is(':visible')) {
            $('.page-wrapper').find('header').removeClass('amsearch-full-width');
        }
    };
});
