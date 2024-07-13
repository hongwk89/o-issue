<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
// phpinfo();
//                             exit;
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
                <h2>준실명 설정 <img src="./images/info.png" alt=""></h2>
                <p>이름을 설정해주세요(1/2)</p>
            </div>
            <div class="settingName">
                <div class="inputBox">
                    <input type="text" value="홍" readonly>
                </div>
                <div class="emoji">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <?php
                            
                                function getEmoji(){
                                    $url = 'https://emoji-api.com/categories/smileys-emotion?access_key=5eb5759c695c93fcf9c36eb150fa3195c35c9efc';
                                    $ch = curl_init();
                                    curl_setopt($ch,CURLOPT_URL,$url);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    $response = curl_exec($ch);
                                    $json = json_decode($response,true); 
                                    return $json;
                                }
                                $emoji_list = getEmoji();

                                foreach($emoji_list as $key => $val){?>
                                <?php if($val['codePoint'] !== '1FAE1'){?>
                                    <div class="swiper-slide"><?php 
                                    echo $val['character']?></div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="inputBox">
                    <input type="text" value="기" readonly>
                </div>
            </div>
            <div class="btn">
                <a href="/settingInfo/setting_second.php">다음</a>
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