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
                <h2>가입완료!</h2>
            </div>
            <div class="completeInfo">
                <img src="/assets/dist/images/oi_icon.png" alt="오이"/>
                <p><strong><?php echo '홍원기(남)'?></strong>님<br/>
                오이에 가입을 축하드립니다<br/>
                웰컴 오이 3개를 선물드릴게요!<br/>
                (유통기한 00:00:00)</p>
            </div>
            <div class="btn two">
                <a href="/settingInfo/setting_complete.php">오이?</a>
                <a href="/settingInfo/setting_complete.php">고마워요!</a>
            </div>
        </div>
    </div>
</body>
</html>