(function () {
  "use strict";

  function getPageKey() {
    var path = window.location.pathname || "";
    var file = path.split("/").pop() || "";
    if (!file || file === "") return "dashboard";
    var base = file.replace(/\.html$/i, "").toLowerCase();
    var map = {
      "vendor-dashboard": "dashboard",
      dashboard: "dashboard",
      "add-product": "add-product",
      "my-products": "my-products",
      orders: "orders",
      earnings: "earnings",
    };
    return map[base] || base;
  }

  function setActiveNav() {
    var key = getPageKey();
    var links = document.querySelectorAll(".sidebar-nav a[data-nav]");
    links.forEach(function (a) {
      if (a.getAttribute("data-nav") === key) {
        a.classList.add("is-active");
      } else {
        a.classList.remove("is-active");
      }
    });
  }

  function initSidebarToggle() {
    var toggle = document.querySelector("[data-sidebar-toggle]");
    var sidebar = document.querySelector("[data-sidebar]");
    var overlay = document.querySelector("[data-sidebar-overlay]");
    if (!toggle || !sidebar) return;

    function setExpanded(open) {
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    }

    function close() {
      sidebar.classList.remove("is-open");
      if (overlay) {
        overlay.classList.remove("is-visible");
      }
      document.body.style.overflow = "";
      setExpanded(false);
    }

    function open() {
      sidebar.classList.add("is-open");
      if (overlay) {
        overlay.classList.add("is-visible");
      }
      document.body.style.overflow = "hidden";
      setExpanded(true);
    }

    setExpanded(false);

    toggle.addEventListener("click", function () {
      if (sidebar.classList.contains("is-open")) {
        close();
      } else {
        open();
      }
    });

    if (overlay) {
      overlay.addEventListener("click", close);
    }

    window.addEventListener("resize", function () {
      if (window.innerWidth > 900) {
        close();
      }
    });
  }

  function initAddProductForm() {
    var form = document.querySelector("[data-add-product-form]");
    if (!form) return;

    var nameInput = form.querySelector('[name="product_name"]');
    var priceInput = form.querySelector('[name="price"]');
    var categorySelect = form.querySelector('[name="category"]');
    var descInput = form.querySelector('[name="description"]');

    function clearErrors() {
      form.querySelectorAll(".form-group.has-error").forEach(function (g) {
        g.classList.remove("has-error");
      });
    }

    function showError(inputWrapper, message) {
      if (!inputWrapper) return;
      inputWrapper.classList.add("has-error");
      var err = inputWrapper.querySelector(".form-error");
      if (err && message) err.textContent = message;
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      clearErrors();
      var valid = true;

      var nameWrap = nameInput ? nameInput.closest(".form-group") : null;
      var priceWrap = priceInput ? priceInput.closest(".form-group") : null;
      var catWrap = categorySelect ? categorySelect.closest(".form-group") : null;
      var descWrap = descInput ? descInput.closest(".form-group") : null;

      if (!nameInput || !nameInput.value.trim()) {
        showError(nameWrap, "Please enter a product name.");
        valid = false;
      }

      if (!priceInput || priceInput.value.trim() === "" || isNaN(Number(priceInput.value)) || Number(priceInput.value) < 0) {
        showError(priceWrap, "Please enter a valid price.");
        valid = false;
      }

      if (!categorySelect || !categorySelect.value) {
        showError(catWrap, "Please select a category.");
        valid = false;
      }

      if (!descInput || !descInput.value.trim()) {
        showError(descWrap, "Please enter a description.");
        valid = false;
      }

      if (!valid) return;

      window.alert("Product saved (demo). Connect your backend to persist data.");
      form.reset();
    });
  }

  function initActionButtons() {
    document.body.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-action-alert]");
      if (!btn) return;
      var msg = btn.getAttribute("data-action-alert") || "Action recorded (UI only).";
      window.alert(msg);
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    setActiveNav();
    initSidebarToggle();
    initAddProductForm();
    initActionButtons();
  });
})();
