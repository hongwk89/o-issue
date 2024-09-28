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
            <form action="/settingInfo/setting_second.php" method="POST" onsubmit="handleFormSubmit(event)">
                <div class="title">
                    <h2>준실명 설정 <img src="/assets/dist/images/info.png" alt=""></h2>
                    <p>실명을 입력해주세요.<br/> 최소 2자 ~ 최대 4자, 한글만 입력 가능합니다.</p>
                </div>
                <div class="settingName">
                    <input class="name" type="text" name="name"/>
                </div>
                <div class="btn">
                    <?php if(isset($_GET['changeInfo'])){ ?>
                        <a class="cancel" href="#" onclick="history.back(); return false;">취소</a>
                    <?php } ?>
                    <button>다음</button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        function handleFormSubmit(e){
            e.preventDefault();

            let name = document.querySelector('.name').value;
            let regexp = /^[가-힣]+$/;

            if(name.length < 2 || name.length > 4 || !regexp.test(name)){
                alert('이름은 최소 2자 ~ 최대 4자, 한글만 입력 가능합니다.');
                return false;
            }

            document.querySelector('form').submit();
        }
    </script>
</body>
</html>