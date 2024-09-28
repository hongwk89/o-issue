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
                <h2>변경 완료!</h2>
            </div>
            <div class="completeInfo">
                <img src="/assets/dist/images/oi_icon.png" alt="오이"/>
                <p><strong><?php echo '홍원기(남)'?></strong>님<br/>
                정보변겨잉 완료되었습니다.</p>
            </div>
            <div class="btn goback">
                <a href="/">돌아가기</a>
            </div>
        </div>
    </div>
</body>
</html>