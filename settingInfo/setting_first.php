<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
// phpinfo();
//                             exit;

$name = '홍원기야';
// $length = mb_strlen($name);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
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
                <?php if(isset($_GET['changeInfo'])){ ?>
                    <h2>정보 변경</h2>
                <?php }else{ ?>
                    <h2>준실명 설정 <img src="/assets/dist/images/info.png" alt=""></h2>
                <?php } ?>
                <p>실명을 입력해주세요.<br/> 최소 2자 ~ 최대 4자, 한글만 입력 가능합니다.</p>
            </div>
            <div class="settingName">
                <input class="name" type="text"/>
            </div>
            <div class="btn">
                <?php if(isset($_GET['changeInfo'])){ ?>
                    <a class="cancel" href="#" onclick="history.back(); return false;">취소</a>
                <?php } ?>
                <button onclick="next_page()">다음</button>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        function next_page(){
            const name = document.querySelector('.name').value;

            location.href = "/settingInfo/setting_second.php?name="+name
        }
    </script>
</body>
</html>

<template id="emoji_template">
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
</template>