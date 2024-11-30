<?php
    $type = 'four';
    $rank = [
        'pig',
        'dog',
        'human',
        'farmer',
        '3',
        '2',
        '1'
    ];
    $data = ["color" => ['#6dcc4a','#ffe500','#00D656','#54c2ff'],
        "data" => [
            [
                "answer_type" => 1,
                "color" => "#3535ff",
                "user" => [
                    "rank" => 1,
                    "name" => "카리나"
                ],
                "text" => "aaaaaaaa",
                "oi" => 2323,
                "like" => 0
            ],
            [
                "answer_type" => 2,
                "color" => "#ffe500",
                "user" => [
                    "rank" => 1,
                    "name" => "윈터"
                ],
                "text" => "ㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠ",
                "oi" => 2323,
                "like" => 1
            ],
            [
                "answer_type" => 3,
                "color" => "#00D656",
                "user" => [
                    "rank" => 2,
                    "name" => "장원영"
                ],
                "text" => "bbbbbbbbbbbb",
                "oi" => 2323,
                "like" => 0
            ],
            [
                "answer_type" => 4,
                "color" => "#54c2ff",
                "user" => [
                    "rank" => 3,
                    "name" => "안유진"
                ],
                "text" => "ccccccccccccccccccccccc",
                "oi" => 2323,
                "like" => 1
            ],
            [
                "answer_type" => 1,
                "color" => "#ff5e8e",
                "user" => [
                    "rank" => 4,
                    "name" => "강해린"
                ],
                "text" => "ddddddddddddddddddddddddddddd",
                "oi" => 2323,
                "like" => 0
            ],
            [
                "answer_type" => 2,
                "color" => "#6dcc4a",
                "user" => [
                    "rank" => 4,
                    "name" => "팜하니"
                ],
                "text" => "ㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷ",
                "oi" => 2323,
                "like" => 1
            ]
        ]
    ];
    $user = [
        "answer_type" => 2,
        "color" => "#6dcc4a",
        "rank" => 4,
        "name" => "홍원기"
    ]
?>

<div id="reply">
    <div class="result_area">
        <h5>오늘의 이슈는<br/>대박칠 수 있을까?</h5>
        <?php if($type == 'two'){ ?>
            <div class="two">
                <div class="bar">
                    <span data-per="30" style="background:<?php echo $data['color'][0]?>"></span>
                    <span data-per="70" style="background:<?php echo $data['color'][1]?>"></span>
                </div>
                <div class="answer">
                    <span>응 / 30% / 3,000k</span>
                    <span>아니 / 70% / 7,000k</span>
                </div>
            </div>
        <?php }else{ ?>
            <div class="four">
                <div class="bar">
                    <span data-per="40" style="background:<?php echo $data['color'][0]?>"></span>
                    <span data-per="30" style="background:<?php echo $data['color'][1]?>"></span>
                    <span data-per="20" style="background:<?php echo $data['color'][2]?>"></span>
                    <span data-per="10" style="background:<?php echo $data['color'][3]?>"></span>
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
            <?php foreach($data['data'] as $key => $val){?>
                <li data-type="<?php echo $val['answer_type']?>">
                    <div class="user">
                        <span class="rank" style="background:<?php echo $val['color'] ?>">
                            <img src="/assets/dist/images/<?php echo $rank[$val['user']['rank'] - 1]?>.png" alt=""/>
                        </span>
                        <span class="name">
                            <?php echo $val['user']['name']?>
                        </span>
                    </div>
                    <div class="text">
                        <p>
                        <?php echo $val['text']?>
                        </p>
                        <div class="oi">
                            <span class="count"><?php echo number_format($val['oi'])?> oi</span>
                            <button type="button" class="like <?php echo $val['like'] == 1 ? 'on': '' ?>"></button>
                        </div>
                    </div>
                </li>
            <?php }?>
            </ul>
        </div>
        <div class="bottom_buttons">
            <button type="button" class="reply disabled">
                <img src="/assets/dist/images/reply.png" alt="답글"/>
                <span class="speak" onclick="reply()">의견 말히기</span>
            </button>
            <div class="btns">
                <button type="button" class="share_btn">
                    <img src="/assets/dist/images/share.png" alt="공유하기"/>
                </button>
                <button type="button" class="favorite">
                </button>
            </div>
        </div>
    </div>
</div>

<template>
<li id="user_reply" data-type="<?php echo $user['answer_type']?>" class="right">
    <div class="user">
        <span class="rank" style="background:<?php echo $user['color'] ?>">
            <img src="/assets/dist/images/<?php echo $rank[$user['rank'] - 1]?>.png" alt=""/>
        </span>
        <span class="name">
            <?php echo $user['name']?>
        </span>
    </div>
    <div class="text">
        <form id="reply_form" onsubmit="reply_submit(event)">
            <input type="text" />
        </form>
        <p style="display: none">
        </p>
        <div style="display: none" class="oi">
            <span class="count">0 oi</span>
        </div>
    </div>
</li>
</template>

<script>
    function reply(){
        $('.bottom_buttons .reply').addClass('disabled')

        $('.reply_area .scroll_area').animate({
            scrollTop: $('.reply_area .scroll_area')[0].scrollHeight
        }, 500);

        const template = $('template')[0].content.cloneNode(true);

        $('.scroll_area ul').append(template)

        $('#user_reply input').focus();
    }
    function reply_submit(e){
        e.preventDefault();

        const value = $('#user_reply input').val();

        $('#user_reply input').hide()
        $('#user_reply p').text(value);
        $('#user_reply p').show();
        $('#user_reply .oi').show();
    }
</script>