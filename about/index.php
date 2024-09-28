<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel='stylesheet' href='/assets/dist/css/about.css'>
    <title>About OI</title>
</head>
<body>
    <div class="aboutOi">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="image">
                    <img src="/assets/dist/images/aboutOi_1.png" alt=""/>
                </div>
                <div class="text">
                    <h3>오이?</h3>
                    <p>오이는 오늘의 이슈에서 활동할 때 소비되는 화폐로<br/>
                    투표, 댓글, 좋아요(오이주기) 시 소진됩니다.<br/>
                    <span>*지급된 배급오이는 정오에 폐기됩니다.</span></p>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="image">
                    <img src="/assets/dist/images/aboutOi_2.png" alt=""/>
                </div>
                <div class="text">
                    <h3>오이가 쌓인다면</h3>
                    <p>‘좋아요(오이주기)'를 통해 받은 오이는 쌓이며<br/>
                    등급의 기준이 됩니다. 받은 오이는 좋아요에 <br/>
                    중복으로 사용할 수 있습니다.</p>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="image">
                    <img src="/assets/dist/images/aboutOi_3.png" alt=""/>
                </div>
                <div class="text">
                    <h3>오이는 희망합니다</h3>
                    <p>오늘의 이슈는 제한적인 온라인 환경을 통해<br/>
                    건강한 문화를 만들고, 개인의 의견을 제대로<br/>
                    표현할 수 있는 사회를 만듭니다.</p>
                </div>
                <a href="/" class="start_btn">오이 시작하기</a>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        let swiper = new Swiper(".aboutOi", {
            pagination: {
                el: ".swiper-pagination",
            },
        });
    </script>
</body>
</html>