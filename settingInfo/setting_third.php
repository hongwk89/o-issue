<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel='stylesheet' href='/assets/dist/css/settingInfo.css'>
    <title>OI login</title>
</head>
<body>
    <div class="settingInfoPage">
        <div class="logo">
            <img src="/assets/dist/images/logo2.png" alt="로고"/>
        </div>
        <div class="content">
            <div class="title">
                <h2>준실명 설정 <img src="/assets/dist/images/info.png" alt=""></h2>
                <p>태어난해와 성별을 설정해주세요</p>
            </div>
            <div class="settingInfo">
                <div class="set_year">
                    <span>생년</span>
                    <div class="year">
                        <div class="swiper mySwiper">
                            <div class="swiper-wrapper">
                            <?php foreach(range(date('Y'), 1920) as $year) {?>
                                <div class="swiper-slide"><?php echo $year ?></div>
                            <?php }?> 
                            </div>
                        </div>
                    </div>
                </div>
                <div class="set_sex">
                    <span>성별</span>
                    <div>
                        <span>
                            <label for="man">남</label>
                            <input type="radio" id="man" name="sex"/>
                        </span>
                        <span>
                            <label for="man">여</label>
                            <input type="radio" id="woman" name="sex"/>
                        </span>
                    </div>
                </div>
            </div>
            <div class="btn">
                <a href="/settingInfo/setting_complete.php">완료</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
        direction: "vertical",
        slidesPerView:3,
        centeredSlides: true,
        loop:true
        });
    </script>
</body>
</html>