/**
 * Dark Mode Switcher — two states (light/dark), persisted in localStorage.
 * The inline head script applies the saved state before paint; this file
 * only wires up the toggle button and keeps its label in sync.
 */
(function () {
  "use strict";

  var STORAGE_KEY = "sejas-theme";

  function isDark() {
    return document.documentElement.classList.contains("dark");
  }

  function syncButton(button) {
    var dark = isDark();
    button.setAttribute(
      "aria-label",
      dark ? button.dataset.labelToLight : button.dataset.labelToDark,
    );
    button.setAttribute("aria-pressed", dark ? "true" : "false");
  }

  function init() {
    var button = document.getElementById("dark-mode-toggle");
    if (!button) {
      return;
    }

    syncButton(button);

    button.addEventListener("click", function () {
      var dark = document.documentElement.classList.toggle("dark");
      try {
        localStorage.setItem(STORAGE_KEY, dark ? "dark" : "light");
      } catch (e) {
        // Private browsing or storage disabled — toggle still works for this page view.
      }
      syncButton(button);
    });
  }

  if ("loading" === document.readyState) {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
