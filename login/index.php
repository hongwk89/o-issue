<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <link rel='stylesheet' href='/assets/dist/css/login.css'>
    <title>OI login</title>
</head>
<body>
    <div class="loginPage">
        <div class="logo">
            <img src="/assets/dist/images/logo.png" alt="로고"/>
        </div>
        <div class="content">
            <div class="loginNotice">
                <h1>SNS 간편로그인</h1>
                <p>오이에서는 SNS로 로그인하여 간편하게 
                서비스를 이용하실 수 있습니다.<br/><br/>

                원하시는 SNS를 선택하신 후 로그인해주세요.<br/><br/>

                다중이용 PC 환경에서 사용 후 반드시
                로그아웃 해주시기 바랍니다.</p>
            </div>
            <div class="loginButtons">
                <button type="button" class="googleLogin">
                    <img src="/assets/dist/images/google_icon.png" alt="구글 아이콘"/>
                    <span>구글 아이디로 로그인</span>
                </button>
                <button type="button" class="naverLogin">
                    <img src="/assets/dist/images/kakao_icon.png" alt="구글 아이콘"/>
                    <span>카카오 아이디로 로그인</span>
                </button>
                <button type="button" class="kakaoLogin">
                    <img src="/assets/dist/images/naver_icon.png" alt="구글 아이콘"/>
                    <span>네이버 아이디로 로그인</span>
                </button>
            </div>
        </div>
    </div>
</body>
</html>