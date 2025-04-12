<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
$color = ['#39c449','#ffb700','#54c2ff','#ff5e8e'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <link rel='stylesheet' href='/assets/dist/css/main.css'>
    <title>OI</title>
</head>
<body>
    <main>
        <?php include $_SERVER['DOCUMENT_ROOT'].'/include/nav.php'?>
        <div id="content">
            <div class="inner_wrap past_result">
                <div class="title">
                    <p>오늘의 이슈</p>
                    <h3>오늘의 이슈는<br/>
                    대박칠 수 있을까?</h3>
                    <img src="/assets/dist/images/image.png" alt=""/>
                </div> 
                <div class="result">
                    <div class="two_options">
                        <p>
                            <span>응</span>
                            <span>아니</span>
                        </p>
                        <div class="progress_bar" style="background:<?php echo $color[0] ?>">
                            <div class="fill" data-num="70" style="background:<?php echo $color[1] ?>"></div>
                        </div>
                        <div class="numbers">
                            <div>
                                <span data-num="70"></span>
                                <span data-num="7000000"></span>
                            </div>
                            <div>
                                <span data-num="30"></span>
                                <span data-num="3000000"></span>
                            </div>
                        </div>
                    </div>
                    <div class="four_options">
                        <div class="chart">
                            <canvas id="pieChart"></canvas>
                        </div>
                        <ul>
                            <li>
                                <span class="name"><span style="background:<?php echo $color[0] ?>"></span>첫번째 선택지</span> 
                                <p><span class="percent"></span><span class="count" data-num="300"></span></p>
                            </li>
                            <li>
                                <span class="name"><span style="background:<?php echo $color[1] ?>"></span>두번째 선택지</span> 
                                <p><span class="percent"></span><span class="count" data-num="500"></span></p>
                            </li>
                            <li>
                                <span class="name"><span style="background:<?php echo $color[2] ?>"></span>세번째 선택지</span> 
                                <p><span class="percent"></span><span class="count" data-num="400"></span></p>
                            </li>
                            <li>
                                <span class="name"><span style="background:<?php echo $color[3] ?>"></span>네번째 선택지</span> 
                                <p><span class="percent"></span><span class="count" data-num="200"></span></p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bottom_buttons">
                <button type="button" class="reply">
                    <img src="/assets/dist/images/magnifier.png" alt="돋보기"/>
                    <span class="reply_count">자세히 보기</span>
                </button>
                <div class="btns">
                    <button type="button" class="share_btn">
                        <img src="/assets/dist/images/share.png" alt="공유하기"/>
                    </button>
                    <button type="button" class="favorite">
                    </button>
                </div>
            </div>
            <?php include $_SERVER['DOCUMENT_ROOT'].'/include/detail.php'?>
        </div>
    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/menu.php'?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src='/assets/dist/js/main.js'></script>
</body>
</html>