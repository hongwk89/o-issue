<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'include/head.php'?>
    <title>OI login</title>
</head>
<body>
    <div class="loginPage">
        <div class="logo">
            <img src="img/logo.png" alt="로고"/>
        </div>
        <div class="loginForm">
            <h1>SNS 간편로그인</h1>
            <p>오이에서는 SNS로 로그인하여 간편하게 
            서비스를 이용하실 수 있습니다.<br/><br/>

            원하시는 SNS를 선택하신 후 로그인해주세요.<br/><br/>

            다중이용 PC 환경에서 사용 후 반드시
            로그아웃 해주시기 바랍니다.</p>
        </div>
        <div class="loginButtons">
            <div class="naverLogin">
            <?php
            // 네이버 로그인 접근토큰 요청 예제
            $client_id = "h3HIWu1AnmjITXlZkkZ3";
            $redirectURI = urlencode("/naverCallback.php");
            $state = "RAMDOM_STATE";
            $apiURL = "https://nid.naver.com/oauth2.0/authorize?response_type=code&client_id=".$client_id."&redirect_uri=".$redirectURI."&state=".$state;
            ?><a href="<?php echo $apiURL ?>"><img height="50" src="http://static.nid.naver.com/oauth/small_g_in.PNG"/></a>
            <div id="naver_id_login"></div>
            </div>
            <div class="kakaoLogin">

            </div>
        </div>
    </div>
</body>
</html>