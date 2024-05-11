function toggleMenu(_this) {
  $(_this).toggleClass("active");

  if ($(_this).hasClass("active")) {
    $("#menu_content").animate({ left: 0 }, 300);
  } else {
    $("#menu_content").animate({ left: "-100%" }, 300);
  }
}
