<?php
$yoil = ['일','월','화','수','목','금','토'];
$month = [12,11,10,9,8,7,6,5,4,3,2,1];
$year_data = [2024,2023,2022];
$today_month = (int)date('m');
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

<div class="past_oi menu_pop_wrap">
    <div class="past_oi_year past_oi_date" dir="rtl">
        <div class="swiper-wrapper">
            <?php foreach($year_data as $key => $val){?>
                <div class="swiper-slide">
                    <span><?php echo $val?>년</span>
                </div>
            <?php }?>
        </div>
    </div>
    <div class="past_oi_month past_oi_date" dir="rtl">
        <div class="swiper-wrapper">
            <?php foreach($month as $key => $val){?>
                <div class="swiper-slide">
                    <span><?php echo $val?></span>
                </div>
            <?php }?>
        </div>
    </div>
    <div class="past_oi_list oi_list">
        <div class="swiper-wrapper">
            <?php foreach($data as $key => $val){
                $day = intval(explode("-",$val['day'])[2]);
                $day_yoil = ($yoil[date('w',strtotime($val['day']))]);
                ?>
                <div class="swiper-slide">
                    <span class="<?php echo ($day_yoil == '일' ? 'sunday' : '') ?>"><?php echo $day; ?>(<?php echo $day_yoil; ?>)</span>
                    <?php if($val['favorite']){?>
                        <img src="/assets/dist/images/favorite.png" alt="별"/>
                    <?php }?>
                    <p><?php echo $val['title']; ?></p>
                </div>
            <?php }?>
        </div>
    </div>
</div>

<script>
    const year_Swiper = new Swiper(".past_oi_year", {
        direction:'horizontal',
        slidesPerView:3,
        centeredSlides: true,
        on:{
            slideChange: function() {
                renewData();
            }
        }
    });
    
    const past_oi_month = new Swiper(".past_oi_month", {
        direction:'horizontal',
        slidesPerView:3,
        centeredSlides: true,
        on:{
            slidesUpdated: function(){
                const move_num = 12 - <?php echo $today_month?>;

                this.slideTo(4)
            },
            slideChange: function() {
                const prevSlide = this.slides[this.previousIndex];
                const prevText = parseInt(prevSlide.querySelector('span').textContent);
                const activeSlide = this.slides[this.activeIndex];
                const activeText = parseInt(activeSlide.querySelector('span').textContent);
                const direction = this.previousIndex - this.activeIndex > 0 ? 'right' : 'left';
                
                if(direction == 'left' && prevText - activeText < 0){
                    year_Swiper.slideNext();
                }
                if(direction == 'right' && prevText - activeText > 0){
                    year_Swiper.slidePrev();
                }

                renewData();
            }
        }
    });

    const past_oi_list = new Swiper(".past_oi_list", {
        direction: "vertical",
        slidesPerView:15,
        loop:true,
    });

    const renewData = () => {
        const year = $('.past_oi_year .swiper-slide-active span').text().replace('년','');
        const month = $('.past_oi_month .swiper-slide-active span').text();
        const past_oi_list_swiper = $('.past_oi_list .swiper-wrapper');

        past_oi_list_swiper.empty();

        const data = <?php echo json_encode($data); ?>;
        const yoil = <?php echo json_encode($yoil); ?>;

        data.forEach(item => {
            const itemDate = new Date(item.day);
            const itemDay = itemDate.getDate();
            const itemYoil = yoil[itemDate.getDay()];
            const swiperSlide = $('<div class="swiper-slide"></div>');            
            const daySpan = $('<span></span>').text(`${itemDay}(${itemYoil})`);

            if(itemYoil =='일'){
                daySpan.addClass('sunday');
            }

            swiperSlide.append(daySpan);

            if(item.favorite){
                swiperSlide.append('<img src="/assets/dist/images/favorite.png" alt="별"/>');
            }

            swiperSlide.append(`<p>${item.title}</p>`);
            past_oi_list_swiper.append(swiperSlide);
        })
        past_oi_list.update()
    }
</script>