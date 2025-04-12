<?php
    $type = 'four';
    $color = ['#39c449','#ffb700','#54c2ff','#ff5e8e'];
    $color2 = ['#ffffff','#FFE500','#18ACFF','#FF749E'];
    $rank = [
        'pig',
        'dog',
        'human',
        'farmer',
        '3',
        '2',
        '1'
    ];
    $data = [
            [
                "color" => "#3535ff",
                "user" => [
                    "rank" => 1,
                    "name" => "카리나"
                ],
                "text" => "aaaaaaaa",
                "oi" => 2323,
            ],
            [
                "color" => "#ffe500",
                "user" => [
                    "rank" => 1,
                    "name" => "윈터"
                ],
                "text" => "ㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠ",
                "oi" => 2323,
            ],
            [
                "color" => "#00D656",
                "user" => [
                    "rank" => 2,
                    "name" => "장원영"
                ],
                "text" => "bbbbbbbbbbbb",
                "oi" => 2323,
            ],
            [
                "color" => "#54c2ff",
                "user" => [
                    "rank" => 3,
                    "name" => "안유진"
                ],
                "text" => "ccccccccccccccccccccccc",
                "oi" => 2323,
            ],
            [
                "color" => "#ff5e8e",
                "user" => [
                    "rank" => 4,
                    "name" => "강해린"
                ],
                "text" => "ddddddddddddddddddddddddddddd",
                "oi" => 2323,
            ],
            [
                "color" => "#6dcc4a",
                "user" => [
                    "rank" => 4,
                    "name" => "팜하니"
                ],
                "text" => "ㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷ",
                "oi" => 2323,
            ]
    ];
?>
<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
?>
<div id="reply">
    <div class="result_area">
        <h5>오늘의 이슈는<br/>대박칠 수 있을까?</h5>
        <?php if($type == 'two'){ ?>
            <div class="two">
                <div class="bar">
                    <span data-per="30" style="background:<?php echo $color[0]?>"></span>
                    <span data-per="70" style="background:<?php echo $color[1]?>"></span>
                </div>
                <div class="answer">
                    <span>응 / 30% / 3,000k</span>
                    <span>아니 / 70% / 7,000k</span>
                </div>
            </div>
        <?php }else{ ?>
            <div class="four">
                <div class="bar">
                    <span data-per="40" style="background:<?php echo $color[0]?>"></span>
                    <span data-per="30" style="background:<?php echo $color[1]?>"></span>
                    <span data-per="20" style="background:<?php echo $color[2]?>"></span>
                    <span data-per="10" style="background:<?php echo $color[3]?>"></span>
                </div>
                <div class="answer">
                    <span>40% / 30% /20% / 10%</span>
                    <span>3,000k</span>
                </div>
            </div>
        <?php } ?>
    </div>
    <div class="filter_area_wrap">
        <div class="filter_area">
            <p>세부설정</p>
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
        <div class="filter_result">
            <h5>94년~80년생 남성</h5>
            <p>(전체의 0%)</p>
            <p>전체 투표 1,000,000 중 200,000</p>
            <div class="result">
                <!-- <div class="two_options">
                    <p>
                        <span>응</span>
                        <span>아니</span>
                    </p>
                    <div class="progress_bar" style="background:<?php echo $color2[1] ?>">
                        <div class="fill" data-num="70" style="background:<?php echo $color2[0] ?>"></div>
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
                </div> -->
                <div class="four_options">
                    <div class="bar">
                        <span data-per="40" style="background:<?php echo $color2[0]?>"></span>
                        <span data-per="30" style="background:<?php echo $color2[1]?>"></span>
                        <span data-per="20" style="background:<?php echo $color2[2]?>"></span>
                        <span data-per="10" style="background:<?php echo $color2[3]?>"></span>
                    </div>
                    <ul class="answer">
                        <li><span>첫번째 선택지</span><span>40% (10,000,000)</span></li>
                        <li><span>두번째 선택지</span><span>30% (10,000,000)</span></li>
                        <li><span>세번째 선택지</span><span>20% (10,000,000)</span></li>
                        <li><span>네번째 선택지</span><span>10% (10,000,000)</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="reply_area past">
        <p class="reply_title">공감 의견 10선</p>
        <div class="scroll_area">
            <ul>
            <?php foreach($data as $key => $val){?>
                <li data-type="<?php echo $val['answer_type']?>">
                    <div class="user">
                        <span class="rank" style="background:<?php echo $val['color'] ?>">
                            <img src="/assets/dist/images/<?php echo $rank[$val['user']['rank'] - 1]?>.png" alt=""/>
                        </span>
                        <span class="name">
                            <?php echo $val['user']['name']?>
                        </span>
                        <div class="oi">
                            <span class="count"><?php echo number_format($val['oi'])?> oi</span>
                        </div>
                    </div>
                    <div class="text">
                        <p>
                        <?php echo $val['text']?>
                        </p>
                    </div>
                </li>
            <?php }?>
            </ul>
        </div>
        <div class="bottom_buttons">
            <button type="button" class="reply tell share_btn">
                <span class="speak">공유 하기</span>
            </button>
            <div class="btns">
                <button type="button" class="favorite">
                </button>
            </div>
        </div>
    </div>
</div>