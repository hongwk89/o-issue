<?php $type = 'four'?>
<?php
    $data = [
        ['day' => '2024-05-01', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-02', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-03', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-04', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-05', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-06', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-07', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-08', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-09', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-10', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-11', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-12', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
        ['day' => '2024-05-13', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-14', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-15', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-16', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
        ['day' => '2024-05-17', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-18', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-19', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
        ['day' => '2024-05-20', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-21', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-22', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-23', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-24', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
        ['day' => '2024-05-25', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-26', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-27', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-28', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-29', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
        ['day' => '2024-05-30', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ]
?>

<div id="reply">
    <div class="result_area">
        <h5>오늘의 이슈는<br/>대박칠 수 있을까?</h5>
        <?php if($type == 'two'){ ?>
            <div class="two">
                <div class="bar">
                    <span data-per="30"></span>
                    <span data-per="70"></span>
                </div>
                <div class="answer">
                    <span>응 / 30% / 3,000k</span>
                    <span>아니 / 70% / 7,000k</span>
                </div>
            </div>
        <?php }else{ ?>
            <div class="four">
                <div class="bar">
                    <span data-per="40"></span>
                    <span data-per="30"></span>
                    <span data-per="20"></span>
                    <span data-per="10"></span>
                </div>
                <div class="answer">
                    <span>40% / 30% /20% / 10%</span>
                    <span>3,000k</span>
                </div>
            </div>
        <?php } ?>
    </div>
    <div class="filter_area">
        <div class="sort">
            <button type="button">
                기본정렬
            </button>
            <ul>
                <li class="on">기본정렬</li>
                <li>좋아요 수</li>
                <?php if($type == 'two'){ ?>
                    <li>응</li>
                    <li>아니</li>
                <?php }else{ ?>
                    <li>첫번째</li>
                    <li>두번째</li>
                    <li>세번째</li>
                    <li>네번째</li>
                <?php }?>
            </ul>
        </div>
        <div class="sex">
            <button type="button">
                전 성별
            </button>
            <ul>
                <li class="on">전 성별</li>
                <li>남성</li>
                <li>여성</li>
            </ul>
        </div>
        <div class="age">
            <button type="button">
                전 연령
            </button>
            <ul>
                <li class="on">전 연령</li>
                <li>A(~2010)</li>
                <li>Z(09~95)</li>
                <li>M(94~80)</li>
                <li>X(1979~)</li>
            </ul>
        </div>
    </div>
    <div class="reply_area">
        <div class="scroll_area">
            <ul>
                <li>
                    <div class="user">
                        <span class="rank yellow">
                            <img src="/assets/dist/images/pig.png" alt=""/>
                        </span>
                        <span class="name">
                            카리나(22여)
                        </span>
                    </div>
                    <div class="text">
                        <p>
                        오이의 댓글 글자수는 공백 포함, 80자 이내로 제한합니다. 의견을 함축하고 전달을 높이는 것이 중요합니다. 건강한 인터넷 문화를 추구합니다.
                        </p>
                        <div class="oi">
                            <span class="count">0,000 oi</span>
                            <button type="button" class="like"></button>
                        </div>
                    </div>
                </li>
                <li class="right">
                    <div class="user">
                        <span class="name">
                            윈터(22여)
                        </span>
                        <span class="rank green">
                            <img src="/assets/dist/images/pig.png" alt=""/>
                        </span>
                    </div>
                    <div class="text">
                        <p>
                        오이의 댓글 글자수는 공백 포함, 80자 이내로 제한합니다. 의견을 함축하고 전달을 높이는 것이 중요합니다. 건강한 인터넷 문화를 추구합니다.
                        </p>
                        <div class="oi">
                            <span class="count">0,000 oi</span>
                            <button type="button" class="like"></button>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        <div class="bottom_buttons">
            <?php include $_SERVER['DOCUMENT_ROOT'].'/main/include/bottom.php'?>
        </div>
    </div>
</div>  