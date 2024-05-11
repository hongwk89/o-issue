function toggleMenu(_this) {
  $(_this).toggleClass("active");

  if ($(_this).hasClass("active")) {
    $("#menu_content").animate({ left: 0 }, 300, function () {
      $(".main nav").addClass("on");
    });
  } else {
    $("#menu_content").animate({ left: "-100%" }, 300);
    $(".main nav").removeClass("on");
  }
}
