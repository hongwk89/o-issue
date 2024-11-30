import Chart from 'chart.js/auto';

$(document).ready(function () {
    // 컨텐츠 사이즈
    setContentHeight();

    // 메뉴 토글
    $('#toggleMenu').on('click', function () {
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
    if ($('#leftTime').length > 0) {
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
    }

    // 공유하기 버튼
    $('.share_btn').on('click', async () => {
        const url = window.location.href;

        if (navigator.share) {
            try {
                await navigator.share({
                    title: '오늘의 이슈',
                    text: $('.title h3').text(),
                    url: url
                });
                console.log('공유가 성공적으로 이루어졌습니다.');
            } catch (error) {
                console.error('공유에 실패했습니다:', error);
            }
        } else if (navigator.clipboard) {
            try {
                await navigator.clipboard.writeText(url);
                alert('URL이 클립보드에 복사되었습니다: ' + url);
            } catch (error) {
                console.error('클립보드에 복사하는 데 실패했습니다:', error);
            }
        } else {
            // 폴백 방법: 텍스트 영역을 사용하여 클립보드에 복사
            const $tempInput = $('<input>');
            $('body').append($tempInput);
            $tempInput.val(url).select();
            document.execCommand('copy');
            $tempInput.remove();
            alert('URL이 클립보드에 복사되었습니다: ' + url);
        }
    });

    // 문제 선택
    $('.select input').on('change', function () {
        const index = $(this).index() / 2 + 1;

        $('.select').hide();
        $('.result').fadeIn();
        $('a.reply').removeClass('disabled');

        if ($(this).parent().hasClass('ox')) {
            // 이지선다
            // 숫자들 카운팅
            $('.result .numbers span').each((idx, el) => {
                const startNum = $(el).text();
                const endNum = $(el).data('num');

                countNumber($(el), startNum, endNum);
            });

            // progress바
            const el = '.result .progress_bar .fill';
            const num = $(el).data('num');

            countNumber($(el), 50, num);
        }

        if ($(this).parent().hasClass('multiple')) {
            // 사지선다
            const ctx = document.getElementById('pieChart');
            const first_val = $('.four_options ul li:nth-child(1)')
                .find('.count')
                .data('num');
            const second_val = $('.four_options ul li:nth-child(2)')
                .find('.count')
                .data('num');
            const third_val = $('.four_options ul li:nth-child(3)')
                .find('.count')
                .data('num');
            const fourth_val = $('.four_options ul li:nth-child(4)')
                .find('.count')
                .data('num');
            const val_arr = [first_val, second_val, third_val, fourth_val];

            setResultVal(val_arr);

            new Chart(ctx, {
                type: 'pie',
                data: {
                    datasets: [
                        {
                            data: [
                                first_val,
                                second_val,
                                third_val,
                                fourth_val
                            ],
                            backgroundColor: [
                                'rgb(0, 214, 86)',
                                'rgb(255, 183, 0)',
                                'rgb(84, 194, 255)',
                                'rgb(255, 94, 142)'
                            ],
                            hoverOffset: 4
                        }
                    ]
                },
                options: {
                    animation: {
                        duration: 2000, // 애니메이션 지속 시간 (밀리초)
                        easing: 'easeOutBounce' // 애니메이션 이징
                    }
                }
            });
        }

        $('.bottom_buttons .reply').removeClass('disabled');

        $('#reply .reply_area ul li').each(function (idx, el) {
            if ($(el).data('type') == index) {
                $(el).addClass('right');
            }
        });
    });

    // 댓글창 슬라이드
    $('main .bottom_buttons .reply').on('click', function () {
        $('#reply').addClass('on');
    });

    // 댓글
    $('#reply .bar span').each(function (idx, el) {
        $(el).css('width', $(el).data('per') + '%');
    });
    $('#reply .filter_area button').on('click', function () {
        $(this).toggleClass('on');
        $(this).next().toggle();
    });

    // 댓글창 높이
    const body_height = $('body').innerHeight();
    const reply_position = $('#reply .reply_area').position().top;
    const button_height = $('.bottom_buttons').innerHeight();
    $('#reply .reply_area .scroll_area').height(
        body_height - reply_position - button_height
    );

    // like, favorite 버튼
    $('.like, .favorite').on('click', function () {
        $(this).toggleClass('on');
    });

    // 댓글 필터
    $('#reply .filter_area ul li').on('click', function () {
        const val = $(this).text();

        $(this).parent().prev().text(val);
        $(this).parent().hide();
    });
});

function countNumber(el, startNum, endNum) {
    el.prop('Counter', startNum).animate(
        {
            Counter: endNum
        },
        {
            duration: 2000, // svg 라인 애니메이션 시간 - 탭 fadein 시간
            easing: 'swing',
            step: function (now) {
                if ($(el).hasClass('fill')) {
                    $(el).width(now + '%');
                } else {
                    $(el).text(Math.ceil(now));
                }
                $(el).attr('data-num', Math.ceil(now));
            }
        }
    );
}

function setContentHeight() {
    const nav = $('nav');
    const content = $('#content');
    const bottom = $('.bottom_buttons');

    if (nav.length > 0 && content.length > 0 && bottom.length > 0) {
        const window_height = $(window).height();
        const nav_height = nav.height();
        const bottom_height = bottom.height();

        $('content').height(window_height - nav_height - bottom_height);
    }
}

function setResultVal(val_arr) {
    const total_val = val_arr.reduce((acc, cur) => acc + cur, 0);

    $('.four_options ul li').each((idx, el) => {
        countNumber(
            $(el).find('.percent'),
            0,
            Math.round((val_arr[idx] / total_val) * 100)
        );
        countNumber($(el).find('.count'), 0, val_arr[idx]);
    });
}
