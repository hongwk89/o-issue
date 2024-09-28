<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel='stylesheet' href='/assets/dist/css/guide.css'>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>Guide OI</title>
</head>
<body>
    <div class="guideOI">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="/assets/dist/images/guide_1.png" alt=""/>
            </div>
            <div class="swiper-slide">
                <img src="/assets/dist/images/guide_2.png" alt=""/>
            </div>
            <div class="swiper-slide">
                <img src="/assets/dist/images/guide_3.png" alt=""/>
            </div>
            <div class="swiper-slide">
                <img src="/assets/dist/images/guide_4.png" alt=""/>
            </div>
            <div class="swiper-slide">
                <img src="/assets/dist/images/guide_5.png" alt=""/>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        let swiper = new Swiper(".guideOI", {
            pagination: {
                el: ".swiper-pagination",
            },
        });
    </script>
</body>
</html>