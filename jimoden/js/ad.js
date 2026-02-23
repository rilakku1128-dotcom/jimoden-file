// スムーススクロールの処理
function initSmoothScroll() {
  $('a[href^="#"]').click(function (e) {
    const href = $(this).attr("href");

    // 無効な href 対策（例：href="#"）
    if (href === "#" || href === "") {
      e.preventDefault();
      return;
    }

    const $target = $(href);
    if ($target.length === 0) {
      console.warn("スクロール先が見つかりません:", href);
      e.preventDefault();
      return;
    }

    const headerHeight = $("header").outerHeight() || 0;
    const position = $target.offset().top - headerHeight;

    $("html, body").animate({ scrollTop: position }, 600, "swing");
    e.preventDefault();
  });
}

// トップへ戻る
function initPageTopButton() {
  var $pagetop = $("#page_top");
  $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
      $pagetop.addClass("show");
    } else {
      $pagetop.removeClass("show");
    }
  });
  $pagetop.click(function () {
    $("html, body").animate({ scrollTop: 0 }, 500);
    return false;
  });
}

// FAQアコーディオン
function initFaqAccordion() {
  document.querySelectorAll(".faq-question").forEach((question) => {
    question.addEventListener("click", () => {
      const item = question.closest(".faq-item");
      const answer = item?.querySelector(".faq-answer");
      if (!item || !answer) return;

      if (item.classList.contains("open")) {
        answer.style.maxHeight = answer.scrollHeight + "px";
        answer.offsetHeight;
        answer.style.maxHeight = "0";
        item.classList.remove("open");
      } else {
        answer.style.maxHeight = "0";
        item.classList.add("open");
        requestAnimationFrame(() => {
          answer.style.maxHeight = answer.scrollHeight + "px";
        });

        answer.addEventListener("transitionend", function handler() {
          if (item.classList.contains("open")) {
            answer.style.maxHeight = "none";
          }
          answer.removeEventListener("transitionend", handler);
        });
      }
    });
  });
}

$(function () {
  initSmoothScroll();
  initPageTopButton();
  initFaqAccordion();
});
