<?php
$data = [
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 1],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
    ['day' => '2(화)', 'title' => '오늘의 이슈는 대박칠 수 있을까?', 'favorite' => 0],
]
?>

<div id="menu_content">
    <div class="main">
        <div class="top">
            <button type="button" onclick="show_past_oi()">지난 오이 보기</button>
            <button type="button">담아놓은 오이</button>
        </div>
        <div class="bottom">
            <div>
                <img src="/images/pig.png" alt=""/>
                <span><strong>홍원기(남)</strong><img src="/images/setting.png" alt="설정"/></span>
                <p>보유한 오이 0,000 oi<br/>
                배급 오이 3 oi <span>(유통기한 00:00:00)</span></p>
            </div>
            <Footer>
                <ul>
                    <li><a href="/">이용약관</a></li>
                    <li><a href="/">개인정보처리 방침</a></li>
                    <li><a href="/">제휴안내</a></li>
                </ul>
                <p>©OIssue Corp.<p>
            </Footer>
        </div>
    </div>
    <div class="past_oi">
        <div class="swiper past_oi_list">
            <div class="swiper-wrapper">
                <?php foreach($data as $key => $val){?>
                    <div class="swiper-slide">
                        <span><?php echo $val['day']; ?></span>
                        <p>
                            <?php if($val['favorite']){?>
                                <img src="/images/favorite.png" alt="별"/>
                            <?php }?>
                            <?php echo $val['title']; ?>
                        </p>
                    </div>
                <?php }?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".past_oi_list", {
    direction: "vertical",
    slidesPerView:13,
    loop:false
    });

    const show_past_oi = () => {
        document.querySelector('#menu_content .main').style.display = 'none';
        document.querySelector('#menu_content .past_oi').style.display = 'block';
    }
</script>