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

  // アコーディオンメニューの処理
  function initAccordion() {
    const accTitle = ".js-accordion-title";
    const accContent = ".js-accordion-content";
    const clsOpen = "open";

    function updateAccordion() {
      const isWide = $(window).width() >= 768;
      $(accContent).each(function () {
        const $content = $(this);
        const $title = $content.prev(accTitle);
        $content.toggle(isWide || $content.hasClass(clsOpen));
        $title.find(".js-toggle-mark").toggle(!isWide);
      });
    }

    $(accTitle).click(function () {
      if ($(window).width() < 768) {
        $(this).next(accContent).toggleClass(clsOpen).slideToggle();
        $(this).toggleClass(clsOpen);
      }
    });

    $(window).resize(updateAccordion);
    updateAccordion();
  }

  // フッターのリンクスライドアウト処理
  function initFooterLinkSlideOut() {
    const $contactLink = $(".contact-links");
    const $mail = $(".mail-form");
    const $footer = $(".footer");

    // 対象となる判定要素（mail-formがなければfooter）
    const $target = $mail.length ? $mail : $footer;

    if ($target.length) {
      $(window).on("scroll", function () {
        const scrollPosition = $(window).scrollTop() + $(window).height();
        const targetOffsetTop = $target.offset().top;

        if (scrollPosition >= targetOffsetTop) {
          $contactLink.addClass("slide-out");
        } else {
          $contactLink.removeClass("slide-out");
        }
      });
    }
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

  // 各機能の初期化
  initHeaderFixed();
  initGlobalMenu();
  initSmoothScroll();
  initAccordion();
  initFooterLinkSlideOut();
  initPageTopButton();
});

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

// テーブルヒント表示の制御：オーバーフロー時のみ表示し、タップ/スクロールで消す
(function () {
  const wraps = document.querySelectorAll(".table-wrap");

  function update(wrap) {
    // 本当に横オーバーフローしているか判定
    const hasOverflow = wrap.scrollWidth - wrap.clientWidth > 1;
    wrap.classList.toggle("has-overflow", hasOverflow);
    if (!hasOverflow) wrap.classList.remove("scrolled");
  }

  wraps.forEach((wrap) => {
    update(wrap);
    // スクロール or タップで消す
    const mark = () => wrap.classList.add("scrolled");
    wrap.addEventListener("scroll", mark, {
      passive: true,
    });
    wrap.addEventListener("pointerdown", mark, {
      passive: true,
    });
    // ウィンドウサイズ変化で再判定
    window.addEventListener("resize", () => update(wrap));
  });
})();
