$(document).ready(function () {
    // 메뉴 토글
    $('.toggleMenu').on('click', function () {
        const past_oi = $('#menu_content .past_oi').is(':visible');
        const basket_oi = $('#menu_content .oi_basket').is(':visible');
        if (past_oi) {
            $('#menu_content').removeClass('detail');
            $('#menu_content .main').show();
            $('#menu_content .past_oi').hide();
            $('#today').show();
            $('#leftTime').show();
            $('#past_text').hide();
            return;
        }
        if (basket_oi) {
            $('#menu_content').removeClass('detail');
            $('#menu_content .main').show();
            $('#menu_content .oi_basket').hide();
            $('#today').show();
            $('#leftTime').show();
            $('#basket_text').hide();
            return;
        }
        $(this).toggleClass('active');
        if ($(this).hasClass('active')) {
            $('body').css('overflow', 'hidden');
            $('#menu_content').animate(
                {
                    left: 0
                },
                300,
                function () {
                    $('.main nav').addClass('on');
                }
            );
        } else {
            $('body').css('overflow', 'auto');
            $('#menu_content').animate(
                {
                    left: '-100%'
                },
                300
            );
            $('.main nav').removeClass('on');
        }
    });

    // 지난 오이 보기
    $('.show_past_oi').on('click', function () {
        $('#menu_content').addClass('detail');
        $('#today').hide();
        $('#leftTime').hide();
        $('#past_text').show();
        $('#menu_content .main').hide();
        $('#menu_content .past_oi').show();
    });

    // 담아놓은 오이 보기
    $('.show_oi_basket').on('click', function () {
        $('#menu_content').addClass('detail');
        $('#today').hide();
        $('#leftTime').hide();
        $('#basket_text').show();
        $('#menu_content .main').hide();
        $('#menu_content .oi_basket').show();
    });

    // 시간 카운트다운
    setInterval(function time() {
        const date = new Date();
        let hour = 24 - date.getHours() - 1;
        let min = 60 - date.getMinutes() - 1;
        let sec = 60 - date.getSeconds() - 1;

        if (min == 60) min = 0;
        if (sec == 60) sec = 0;

        hour = hour.toString().padStart(2, 0);
        min = min.toString().padStart(2, 0);
        sec = sec.toString().padStart(2, 0);

        $('#leftTime').text(hour + ':' + min + ':' + sec);
    }, 1000);
});
