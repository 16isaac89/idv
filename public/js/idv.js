/* PROJECT ONE IDV — UI JavaScript */
(function () {
  'use strict';

  /* ---- Sidebar Toggle ---- */
  function initSidebar() {
    var sidebar  = document.getElementById('idvSidebar');
    var main     = document.getElementById('idvMain');
    var toggle   = document.getElementById('sidebarToggle');
    var overlay  = document.getElementById('idvOverlay');
    var isMobile = function () { return window.innerWidth < 768; };
    var STORAGE_KEY = 'idv_sidebar_collapsed';

    if (!sidebar || !toggle) return;

    // Restore saved state (desktop only)
    if (!isMobile() && localStorage.getItem(STORAGE_KEY) === '1') {
      sidebar.classList.add('is-collapsed');
    }

    toggle.addEventListener('click', function () {
      if (isMobile()) {
        sidebar.classList.toggle('is-mobile-open');
        if (overlay) overlay.classList.toggle('is-visible');
      } else {
        sidebar.classList.toggle('is-collapsed');
        var collapsed = sidebar.classList.contains('is-collapsed');
        localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
        // Let DataTables recalculate columns after transition
        setTimeout(function () {
          if (window.$.fn && window.$.fn.dataTable) {
            window.$(window.$.fn.dataTable.tables(true)).DataTable().columns.adjust();
          }
        }, 280);
      }
    });

    if (overlay) {
      overlay.addEventListener('click', function () {
        sidebar.classList.remove('is-mobile-open');
        overlay.classList.remove('is-visible');
      });
    }
  }

  /* ---- User Menu Dropdown ---- */
  function initUserMenu() {
    var menuTrigger  = document.getElementById('userMenuTrigger');
    var menuDropdown = document.getElementById('userMenuDropdown');
    if (!menuTrigger || !menuDropdown) return;

    menuTrigger.addEventListener('click', function (e) {
      e.stopPropagation();
      menuDropdown.classList.toggle('is-open');
    });

    document.addEventListener('click', function () {
      menuDropdown.classList.remove('is-open');
    });
  }

  /* ---- Toast System ---- */
  var container;
  function getContainer() {
    if (!container) {
      container = document.getElementById('idv-toast-container');
      if (!container) {
        container = document.createElement('div');
        container.id = 'idv-toast-container';
        document.body.appendChild(container);
      }
    }
    return container;
  }

  var ICONS = {
    success: '✓',
    error:   '✕',
    warning: '⚠',
    info:    'ℹ',
  };

  window.idvToast = function (type, title, message, duration) {
    var dur = duration || 4000;
    var c   = getContainer();
    var el  = document.createElement('div');
    el.className = 'idv-toast idv-toast-' + type;
    el.innerHTML =
      '<span class="idv-toast-icon ' + type + '">' + (ICONS[type] || 'ℹ') + '</span>' +
      '<div class="idv-toast-body">' +
        '<div class="idv-toast-title">' + title + '</div>' +
        (message ? '<div class="idv-toast-message">' + message + '</div>' : '') +
      '</div>' +
      '<button class="idv-toast-close" aria-label="Close">×</button>';

    c.appendChild(el);

    var close = function () {
      el.classList.add('is-closing');
      setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 260);
    };

    el.querySelector('.idv-toast-close').addEventListener('click', close);
    setTimeout(close, dur);
  };

  /* ---- Flash message → Toast ---- */
  function flashToToast() {
    var flash = document.getElementById('idvFlashSuccess');
    if (flash) {
      window.idvToast('success', 'Success', flash.dataset.msg || flash.textContent.trim());
    }
    var flashErr = document.getElementById('idvFlashError');
    if (flashErr) {
      window.idvToast('error', 'Error', flashErr.dataset.msg || flashErr.textContent.trim());
    }
  }

  /* ---- Init ---- */
  document.addEventListener('DOMContentLoaded', function () {
    initSidebar();
    initUserMenu();
    flashToToast();
  });
})();
