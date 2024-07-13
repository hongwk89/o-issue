<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <link rel='stylesheet' href='/assets/dist/css/main.css'>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src='/assets/dist/js/main.js'></script>
    <title>OI</title>
</head>
<body>
    <div class="main">
        <nav>
            <div>
                <a href="/"><img src="/assets/dist/images/logo.png" alt="oi"/></a>
                <span id="leftTime">00:00:00</span>
                <span id="past_text">지난 오이</span>
                <span id="basket_text">담아놓은 오이</span>
            </div>
            <div>
                <span id="today"><?php echo date('Y')?>년 <?php echo date('m')?>월 <?php echo date('d')?>일</span>
                <div class="menu" onclick="toggleMenu(this)">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
        <div class="content">
            <div class="title">
                <p>오늘의 이슈</p>
                <h3>오늘의 이슈는<br/>
                대박칠 수 있을까?</h3>
                <img src="/assets/dist/images/image.png" alt=""/>
            </div> 
            <div class="select">
                <div class="ox" style="display:none">
                    <input type="radio" name="ox_select" id="o_select"/>
                    <label for="o_select">
                        <span>
                            <img src="/assets/dist/images/o_icon.png" alt="o"/>
                            <span>응</span>
                        </span>
                    </label>
                    <input type="radio" name="ox_select" id="x_select"/>
                    <label for="x_select">
                        <span>
                            <img src="/assets/dist/images/x_icon.png" alt="x"/>
                            <span>아니</span>
                        </span>
                    </label>
                </div>
                <div class="multiple">
                    <input type="radio" name="multiple_select" id="select1"/>
                    <label for="select1">
                        첫번째 선택지
                    </label>
                    <input type="radio" name="multiple_select" id="select2"/>
                    <label for="select2">
                        두번째 선택지
                    </label>
                    <input type="radio" name="multiple_select" id="select3"/>
                    <label for="select3">
                        세번째 선택지
                    </label>
                    <input type="radio" name="multiple_select" id="select4"/>
                    <label for="select4">
                        네번째 선택지
                    </label>
                </div>
            </div>
        </div>
        <div class="bottom">
            <button type="button" class="reply">
                <img src="/assets/dist/images/reply.png" alt="답글"/>
                <span>0,000,000</span>
            </button>
            <div class="btns">
                <button type="button">
                    <img src="/assets/dist/images/share.png" alt="공유하기"/>
                </button>
                <button type="button">
                    <img src="/assets/dist/images/favorite_off.png" alt="공유하기"/>
                </button>
            </div>
        </div>
    </div>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/main/include/menu.php'?>
</body>
</html>