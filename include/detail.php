<?php
    $type = 'four';
    $color = ['#39c449','#ffb700','#54c2ff','#ff5e8e']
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
    <div class="filter_area v2">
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
    <div>
        
    </div>
</div>