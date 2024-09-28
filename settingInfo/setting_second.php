<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
// phpinfo();
//                             exit;

$name = $_POST['name'];
$length = mb_strlen($name);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel='stylesheet' href='/assets/dist/css/settingInfo.css'>
    <title>OI login</title>
</head>
<body>
    <div class="settingInfoPage">
        <div class="logo">
            <img src="/assets/dist/images/logo2.png" alt="로고"/>
        </div>
        <div class="content">
            <div class="title">
                <h2>준실명 설정 <img src="/assets/dist/images/info.png" alt=""></h2>
                <p>이모지로 숨기고 싶은 글자를 설정해주세요.</p>
            </div>
            <div class="settingName <?php echo 'len'.$length ?>">
                <?php 
                for($i = 0; $i < $length; $i++){?>
                    <div class="inputArea">
                        <input type="radio" name="name" />
                        <div class="inputBox">
                            <input type="text" value="<?php echo mb_substr($name,$i,1,'UTF-8')?>" readonly>
                        </div>
                    </div>
                <?php }?>
            </div>
            <div class="btn">
                <?php if(isset($_GET['changeInfo'])){ ?>
                    <a class="cancel" href="#" onclick="history.back(); return false;">취소</a>
                <?php } ?>
                <button onclick="next_page()">다음</button>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        let swiper;
        let prev_emoji = 99;
        let name = '<?php echo $name; ?>';

        function initializeSwiper() {
            swiper = new Swiper(".mySwiper", {
                direction: "vertical",
                slidesPerView: 3,
                centeredSlides: true,
                loop: true
            });
        }
        
        $('.inputArea > input').on('change',function(){
            let index = $(this).parent().index();
            let inputField = `
                <div class="inputBox">
                    <input type="text" value="`+name.charAt(prev_emoji)+`" readonly>
                </div>
            `;

            if(prev_emoji != 99){
                $('.inputArea').eq(prev_emoji).find('input').next().remove()
                $('.inputArea').eq(prev_emoji).append(inputField)
            }

            $(this).next().remove();
            $(this).parent().append($('#emoji_template').html());
            
            if (swiper) {
                swiper.destroy(); // Swiper 파괴
            }
            initializeSwiper();

            prev_emoji = index;
        })

        function next_page(){
            if(!$('input[name=name]').is(':checked')){
                alert('이모지로 숨기고 싶은 글자를 설정해주세요.')
                return;
            }
            location.href="/settingInfo/setting_third.php"
        }
    </script>
</body>
</html>

<template id="emoji_template">
    <div class="emoji">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php
                    function getEmoji(){
                        $url = 'https://emoji-api.com/categories/smileys-emotion?access_key=5eb5759c695c93fcf9c36eb150fa3195c35c9efc';
                        $ch = curl_init();
                        curl_setopt($ch,CURLOPT_URL,$url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $response = curl_exec($ch);
                        $json = json_decode($response,true); 
                        return $json;
                    }
                    $emoji_list = getEmoji();

                    foreach($emoji_list as $key => $val){?>
                    <?php if($val['codePoint'] !== '1FAE1'){?>
                        <div class="swiper-slide"><?php 
                        echo $val['character']?></div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
</template>