(function ($) {
    'use strict';

    var MENU_BTN_SELECTOR = [
        '[class*="-action-menu-btn"]:not(.product-card-action-menu-btn)',
        '[class*="-category-action-btn"]'
    ].join(', ');

    var MENU_DROPDOWN_SELECTOR = '[class*="-action-menu-dropdown"], [class*="-category-action-dropdown"]';
    var MENU_CONTAINER_SELECTOR = '[class*="-action-menu-container"], [class*="-category-action-menu-container"]';
    var ROW_ELEVATION_SELECTOR = 'tr, .department-card, .invoice-template-card';

    function findMenu($btn) {
        var $menu = $btn.siblings(MENU_DROPDOWN_SELECTOR);
        if (!$menu.length) {
            $menu = $btn.next(MENU_DROPDOWN_SELECTOR);
        }
        return $menu.first();
    }

    function findContainer($btn) {
        var $container = $btn.closest(MENU_CONTAINER_SELECTOR);
        return $container.length ? $container : $btn.parent();
    }

    function closeAll() {
        $(MENU_DROPDOWN_SELECTOR).removeClass('show').css({
            visibility: '',
            top: '',
            left: '',
            right: '',
            bottom: ''
        });
        $(MENU_CONTAINER_SELECTOR).removeClass('is-open');
        $(ROW_ELEVATION_SELECTOR).removeClass('action-menu-open active-menu');
    }

    function positionMenu($btn, $menu) {
        var gap = 4;
        var margin = 8;
        var rect = $btn[0].getBoundingClientRect();
        var menuWidth = $menu.outerWidth() || parseInt($menu.css('width'), 10) || 202;

        var leftPos = rect.right - menuWidth;
        if (leftPos < margin) {
            leftPos = margin;
        }
        if (leftPos + menuWidth > window.innerWidth - margin) {
            leftPos = window.innerWidth - menuWidth - margin;
        }

        $menu.css({
            position: 'fixed',
            top: (rect.bottom + gap) + 'px',
            left: leftPos + 'px',
            right: 'auto',
            bottom: 'auto',
            visibility: 'hidden'
        }).addClass('show');

        var menuHeight = $menu.outerHeight();
        var topPos = rect.bottom + gap;
        if (topPos + menuHeight > window.innerHeight - margin) {
            topPos = rect.top - gap - menuHeight;
            if (topPos < margin) {
                topPos = margin;
            }
        }

        $menu.css({
            top: topPos + 'px',
            visibility: 'visible'
        });
    }

    function openMenu($btn, $menu) {
        closeAll();
        findContainer($btn).addClass('is-open');
        $btn.closest(ROW_ELEVATION_SELECTOR).addClass('action-menu-open');
        $btn.closest('.department-card').addClass('active-menu');
        positionMenu($btn, $menu);
    }

    $(document).on('click', MENU_DROPDOWN_SELECTOR + ' > *', function () {
        setTimeout(closeAll, 0);
    });

    $(document).on('click', MENU_BTN_SELECTOR, function (e) {
        e.stopPropagation();
        var $btn = $(this);
        var $menu = findMenu($btn);
        if (!$menu.length) {
            return;
        }

        if ($menu.hasClass('show')) {
            closeAll();
            return;
        }

        openMenu($btn, $menu);
    });

    $(document).on('click', function (e) {
        if ($(e.target).closest(MENU_DROPDOWN_SELECTOR).length) {
            return;
        }
        if ($(e.target).closest(MENU_BTN_SELECTOR).length) {
            return;
        }
        if ($(MENU_DROPDOWN_SELECTOR + '.show').length) {
            closeAll();
        }
    });

    document.addEventListener('scroll', function () {
        if ($(MENU_DROPDOWN_SELECTOR + '.show').length) {
            closeAll();
        }
    }, true);

    window.TableActionMenu = {
        closeAll: closeAll,
        open: openMenu,
        position: positionMenu
    };
})(jQuery);
