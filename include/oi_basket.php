<?php
$yoil = ['일','월','화','수','목','금','토'];
$month_data = [['year' => '2024','month' => [6,5,4,3,2,1]],['year' => '2023', 'month' => [12,11,10,9,8,7,6,5,4,3,2,1]]];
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

<div class="oi_basket menu_pop_wrap">
    <div class="oi_basket_icon">
        <img src="/assets/dist/images/oi_basket.png" alt="오이바구니"/>
    </div>
    <div class="oi_basket_list oi_list">
        <div class="swiper-wrapper">
            <?php foreach($data as $key => $val){
                $date = str_replace('-','',$val['day']);
                $day = intval(explode("-",$val['day'])[2]);
                $day_yoil = ($yoil[date('w',strtotime($val['day']))]);
                ?>
                <div class="swiper-slide">
                    <a href="/pastoi?date=<?php echo $date ?>">
                        <span class="<?php echo ($day_yoil == '일' ? 'sunday' : '') ?>"><?php echo $day; ?>(<?php echo $day_yoil; ?>)</span>
                        <?php if($val['favorite']){?>
                            <img src="/assets/dist/images/favorite.png" alt="별"/>
                        <?php }?>
                        <p><?php echo $val['title']; ?></p>
                    </a>
                </div>
            <?php }?>
        </div>
    </div>
</div>

<script>
    new Swiper(".oi_basket_list", {
        direction: "vertical",
        slidesPerView:15,
        loop:true,
    });
</script>