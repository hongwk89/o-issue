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