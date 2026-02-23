$(document).ready(function () {
  // ヘッダー要素の取得
  const $header = $("header");
  const $main = $("main");
  const $catchcopy = $(".catchcopy");
  const btnMenu = $("#js-btn-menu");
  const gnav = $(".gnav");

  // ヘッダーの固定処理
  function updateHeaderState() {
    const headerHeight = $header.outerHeight();

    if ($catchcopy.length === 0) {
      $header.addClass("fixed");
    } else {
      const rect = $catchcopy[0].getBoundingClientRect();
      const isVisible = rect.top < window.innerHeight && rect.bottom > 0;

      if (isVisible) {
        $header.removeClass("fixed");
      } else {
        $header.addClass("fixed");
      }
    }

    if ($header.hasClass("fixed")) {
      $main.css("padding-top", `${headerHeight}px`);
    } else {
      $main.css("padding-top", "0px");
    }
  }

  function initHeaderFixed() {
    updateHeaderState();
    $(window).on("scroll resize", updateHeaderState);
  }
  // グローバルメニューの開閉処理
  function initGlobalMenu() {
    btnMenu.on("click", function () {
      btnMenu.toggleClass("active");
      gnav.toggleClass("show");
    });

    $(document).on("click", function (e) {
      if (!gnav.is(e.target) && !btnMenu.is(e.target) && gnav.has(e.target).length === 0) {
        if (gnav.hasClass("show")) {
          gnav.removeClass("show");
          btnMenu.toggleClass("active");
        }
      }
    });
  }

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

  // トップへ戻るボタンの処理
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

  // アコーディオン（写真の撮り方）
  const accordionTitleClass = ".js-accordion-title";
  const accordionContentClass = ".js-accordion-content";
  const toggleMarkClass = ".js-toggle-mark";
  const openClass = "open";

  function updateAccordion() {
    const isWide = $(window).width() >= 901;

    $(accordionContentClass).each(function () {
      const $content = $(this);
      const $mark = $content.prev(accordionTitleClass).find(toggleMarkClass);

      if (isWide) {
        $content.show();
        $mark.hide();
      } else {
        $content.toggle($content.hasClass(openClass));
        $mark.text($content.hasClass(openClass) ? "－" : "＋").show();
      }
    });
  }

  $(accordionTitleClass).click(function () {
    if ($(window).width() < 901) {
      const $content = $(this).next(accordionContentClass);
      const $mark = $(this).find(toggleMarkClass);

      $content.toggleClass(openClass).slideToggle();
      $mark.text($content.hasClass(openClass) ? "－" : "＋");

      $(accordionContentClass).not($content).removeClass(openClass).slideUp();
      $(toggleMarkClass).not($mark).text("＋");
    }
  });

  // 各機能の初期化
  initHeaderFixed();
  initGlobalMenu();
  initSmoothScroll();
  initPageTopButton();
  updateAccordion();
  $(window).on("resize", updateAccordion);
});

// アコーディオン（追加工事詳細）
function toggleAccordion(element) {
  if ($(window).width() < 901) {
    const $element = $(element);
    const $content = $element.prev();
    const $toggleText = $element.find(".js-toggle-text");
    const $toggleSymbol = $element.find(".js-toggle-symbol");
    const isOpen = $content.hasClass("--open");
    const openText = "閉じる";
    const closeText = "詳細をみる";
    const openSymbol = "－";
    const closeSymbol = "＋";

    if (isOpen) {
      $content.removeClass("--open");
      $toggleText.text(closeText);
      $toggleSymbol.text(closeSymbol);
    } else {
      $content.addClass("--open");
      $toggleText.text(openText);
      $toggleSymbol.text(openSymbol);
    }
  }
}

// ページ読み込み後、ハッシュがある場合にスクロール（ヘッダー分補正）
$(window).on("load", function () {
  const hash = window.location.hash;
  if (hash) {
    setTimeout(() => {
      const $target = $(hash);
      if ($target.length) {
        const headerHeight = $("header").outerHeight() || 0;
        const position = $target.offset().top - headerHeight;

        window.scrollTo({
          top: position,
          behavior: "smooth",
        });
      }
    }, 100);
  }
});
// ▼▼▼ 以下を script.js の末尾に追記 ▼▼▼

// 追従CTAの表示・非表示制御
$(function() {
    if (window.matchMedia('(max-width: 767px)').matches) {
        var fcta = $('.floating-cta');
        if (!fcta.length) return; // CTAがなければ何もしない
        
        var lastScrollTop = 0;
        var scrollThreshold = 200; // 200pxスクロールしたら表示/非表示を判断

        $(window).on('scroll', function() {
            var st = $(this).scrollTop();
            
            // 200px以上スクロールしている場合のみ処理
            if (Math.abs(lastScrollTop - st) <= 5) return;

            // 下にスクロールした場合
            if (st > lastScrollTop && st > scrollThreshold) {
                fcta.addClass('is-hidden');
            } else {
            // 上にスクロールした場合
                if (st + $(window).height() < $(document).height()) {
                    fcta.removeClass('is-hidden');
                }
            }
            lastScrollTop = st;
        });
    }
});
