"use strict";
$(document).ready(function () {
    if (typeof Pusher === 'undefined' || typeof pusherAppKey === 'undefined' || typeof pusherCluster === 'undefined' || pusherAppKey === '' || pusherCluster === '') {
        return;
    }

    // LIve Order Notification
    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = false;

    var pusher = new Pusher(pusherAppKey, {
        cluster: pusherCluster
    });

    var channel = pusher.subscribe('order-placed-channel');
    channel.bind('order-placed-event', function (data) {
        if ($("#refreshOrder").length > 0) {
            $(".request-loader").addClass("show");
            $("#refreshOrder").load(location.href + " #refreshOrder", function () {
                $(".request-loader").removeClass("show");
            });
        }

        audio.play();

        // show notification
        let content = {};

        content.message = 'New Order Received!';
        content.title = 'Success';
        content.icon = 'fa fa-bell';

        $.notify(content, {
            type: 'success',
            placement: {
                from: 'top',
                align: 'right'
            },
            showProgressbar: true,
            time: 1000,
            delay: 2000,
        });
    });

    var songChannel = pusher.subscribe('song-requested-channel');
    songChannel.bind('song-requested-event', function (data) {
        if ($("#refreshSongRequest").length > 0) {
            $(".request-loader").addClass("show");
            $("#refreshSongRequest").load(location.href + " #refreshSongRequest > *", function () {
                $(".request-loader").removeClass("show");
            });
        }

        if ($("#refreshSongQueue").length > 0) {
            $(".request-loader").addClass("show");
            $("#refreshSongQueue").load(location.href + " #refreshSongQueue > *", function () {
                $(".request-loader").removeClass("show");
            });
        }

        waiterCallAudio.play();

        let content = {};
        content.message = 'Request lagu baru dari ' + (data.customerName || 'pengunjung') + ' untuk "' + (data.songTitle || '-') + '"';
        content.title = 'Request Lagu Baru';
        content.icon = 'fa fa-music';

        $.notify(content, {
            type: 'info',
            placement: {
                from: 'top',
                align: 'right'
            },
            showProgressbar: true,
            time: 1000,
            delay: 3000,
        });
    });

});
