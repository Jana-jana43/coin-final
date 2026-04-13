(function ($) {
    $(window).on("load", function () {
        // Fade out the preloader
        $(".preloader-area").delay(500).animate({
            "opacity": "0"
        }, 500, function () {
            $(".preloader-area").css("display", "none");
        });

        // Set background images from data attribute
        $(".bg_img").each(function () {
            var background = $(this).data("background");
            if (background) {
                $(this).css("background-image", "url(" + background + ")");
            }
        });

        // Initialize WOW.js if elements with .wow class exist
        if ($(".wow").length) {
            new WOW({
                boxClass: "wow",
                animateClass: "animated",
                offset: 0,
                mobile: false,
                live: true
            }).init();
        }
    });

    // ========================= Header Hide Click On Body Js Start =====================
    function closeAllMenus() {
        $('.body-overlay').removeClass('show');
        $('.navbar-collapse').removeClass('show');
        $('.dashboard-menu').removeClass('show');
        $('.primary-menu-button').attr('aria-expanded', false);
    }

    $('.primary-menu-button.header-button').on('click', function () {
        $('.body-overlay').toggleClass('show');
    });

    $('.body-overlay').on('click', closeAllMenus);

    $('.dashboard-section .primary-menu-button').on('click', function () {
        $('.dashboard-menu').toggleClass('show');
        $('.body-overlay').addClass('show');
    });

    // Close dashboard menu and overlay
    $('.dashboard-menu .close-btn').on('click', closeAllMenus);

    var i = $(".scrollToTop");
    $(window).on("scroll", (function () {
        $(this).scrollTop() < 500 ? i.removeClass("active") : i.addClass("active")
    })), $(".faq-wrapper .faq-title").on("click", (function (e) {
        var i = $(this).parent(".faq-item");
        i.hasClass("open") ? (i.removeClass("open"), i.find(".faq-content").removeClass("open"), i.find(".faq-content").slideUp(300, "swing")) : (i.addClass("open"), i.children(".faq-content").slideDown(300, "swing"), i.siblings(".faq-item").children(".faq-content").slideUp(300, "swing"), i.siblings(".faq-item").removeClass("open"), i.siblings(".faq-item").find(".faq-title").removeClass("open"), i.siblings(".taq-item").find(".faq-content").slideUp(300, "swing"))
    }))

    Array.from(document.querySelectorAll('table')).forEach(table => {
        let heading = table.querySelectorAll('thead tr th');
        Array.from(table.querySelectorAll('tbody tr')).forEach((row) => {
            Array.from(row.querySelectorAll('td')).forEach((colum, i) => {
                colum.setAttribute('data-label', heading[i]?.innerText)
            });
        });
    });

    // ========================= Header Sticky Js Start =====================

    // ========================= Header Sticky Js End=====================

    $('.showFilterBtn').on('click', function () {
        if ($('.responsive-filter-card').css('display') === 'block') {
            $('.responsive-filter-card').css({ display: 'none', transition: "0.3s linear" });
        } else {
            $('.responsive-filter-card').css({ display: 'block', transition: "0.3s linear" });
        }
    });

    $.each($('input, select, textarea'), function (i, element) {
        if (element.hasAttribute('required')) {
            $(element).siblings('label').not('.register-icon').addClass('required');
        }
    });

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title], [data-title], [data-bs-title]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    $('#confirmationModal').find('.btn--primary').addClass('btn--base').removeClass('btn--primary');

    // ============================ Dashboard Sidebar Menu List Slide Toggle Js ====================
    $('.menu_has_children').on('click', function () {
        $(this).find('.sub-menu').slideToggle()
    });

    $('.menu_has_children').on('focusout', function () {
        $(this).find('.sub-menu').slideToggle()
    });

    // ============================ Dashboard Sidebar Menu List Slide Toggle Js ====================
    const $mainlangList = $(".langList");
    const $langBtn = $(".language-content");
    const $langListItem = $mainlangList.children();

    $langListItem.each(function () {
        const $innerItem = $(this);
        const $languageText = $innerItem.find(".language_text");
        const $languageFlag = $innerItem.find(".language_flag");

        $innerItem.on("click", function (e) {
            e.preventDefault();
            $langBtn.find(".language_text_select").text($languageText.text());
            $langBtn.find(".language_flag").html($languageFlag.html());
            var location = $innerItem.find('a').attr('href');
            window.location.href = location;
        });
    });
})(jQuery)
