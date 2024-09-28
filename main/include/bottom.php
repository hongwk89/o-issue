<?php if($_SERVER['REQUEST_URI'] == '/reply/'){ ?>
<button href="/reply" type="button" class="reply">
    <img src="/assets/dist/images/reply.png" alt="답글"/>
    <span>의견 말하기</span>
</button>
<?php }else{ ?>
<a href="/reply" type="button" class="reply disabled">
    <img src="/assets/dist/images/reply.png" alt="답글"/>
    <span>0,000,000</span>
</a>
<?php } ?>
<div class="btns">
    <button type="button" id="share_btn">
        <img src="/assets/dist/images/share.png" alt="공유하기"/>
    </button>
    <button type="button">
        <?php if(true){?>
        <img src="/assets/dist/images/favorite_off.png" alt="즐겨찾기"/>
        <?php }else{?>
        <img src="/assets/dist/images/favorite_on.png" alt="즐겨찾기"/>
        <?php }?>
    </button>
</div>