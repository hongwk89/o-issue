<?php
    $color = ['#39c449','#ffb700','#54c2ff','#ff5e8e']
?>

<div class="inner_wrap">
    <div class="title">
        <p>오늘의 이슈</p>
        <h3>오늘의 이슈는<br/>
        대박칠 수 있을까?</h3>
        <img src="/assets/dist/images/image.png" alt=""/>
    </div> 
    <div class="select">
        <div class="ox">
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
            <label for="select1" style="background:<?php echo $color[0] ?>">
                첫번째 선택지
            </label>
            <input type="radio" name="multiple_select" id="select2"/>
            <label for="select2" style="background:<?php echo $color[1] ?>">
                두번째 선택지
            </label>
            <input type="radio" name="multiple_select" id="select3"/>
            <label for="select3" style="background:<?php echo $color[2] ?>">
                세번째 선택지
            </label>
            <input type="radio" name="multiple_select" id="select4"/>
            <label for="select4" style="background:<?php echo $color[3] ?>">
                네번째 선택지
            </label>
        </div>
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
                    <span data-num="70">50</span>
                    <span data-num="7000000">0</span>
                </div>
                <div>
                    <span data-num="30">50</span>
                    <span data-num="3000000">0</span>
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
    <button type="button" class="reply disabled">
        <img src="/assets/dist/images/reply.png" alt="답글"/>
        <span class="reply_count">0,000,000</span>
    </button>
    <div class="btns">
        <button type="button" class="share_btn">
            <img src="/assets/dist/images/share.png" alt="공유하기"/>
        </button>
        <button type="button" class="favorite">
        </button>
    </div>
</div>