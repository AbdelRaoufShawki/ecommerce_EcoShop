/**
 * Minimal UI helpers — mobile nav, simple validation, cart feedback.
 */
(function () {
  "use strict";

  /* Mobile navigation */
  var toggle = document.querySelector(".nav-toggle");
  var nav = document.querySelector(".main-nav");

  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        if (window.matchMedia("(max-width: 900px)").matches) {
          nav.classList.remove("is-open");
          toggle.setAttribute("aria-expanded", "false");
        }
      });
    });
  }

  /* Simple required-field validation */
  function showFormAlert(form, message, isError) {
    var box = form.querySelector(".form-alert");
    if (!box) return;
    box.textContent = message;
    box.classList.remove("form-alert-error", "form-alert-success");
    box.classList.add(isError ? "form-alert-error" : "form-alert-success");
    box.classList.add("is-visible");
  }

  function hideFormAlert(form) {
    var box = form.querySelector(".form-alert");
    if (box) {
      box.classList.remove("is-visible");
      box.textContent = "";
    }
  }

  document.querySelectorAll("form[data-validate]").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      hideFormAlert(form);

      var groups = form.querySelectorAll(".form-group[data-required]");
      var ok = true;

      groups.forEach(function (group) {
        var input = group.querySelector("input, select, textarea");
        if (!input) return;
        var val = (input.value || "").trim();
        if (!val) {
          group.classList.add("is-invalid");
          ok = false;
        } else {
          group.classList.remove("is-invalid");
        }
      });

      if (!ok) {
        showFormAlert(form, "Please fill in all required fields.", true);
        return;
      }

      showFormAlert(form, "Looks good — ready to connect to your backend.", false);
    });

    form.querySelectorAll(".form-group[data-required] input, .form-group[data-required] select, .form-group[data-required] textarea").forEach(function (el) {
      el.addEventListener("input", function () {
        el.closest(".form-group").classList.remove("is-invalid");
      });
      el.addEventListener("change", function () {
        el.closest(".form-group").classList.remove("is-invalid");
      });
    });
  });

  /* Add to cart — UI only */
  document.querySelectorAll("[data-add-to-cart]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var nameEl = document.querySelector("[data-product-name]");
      var name = nameEl ? nameEl.textContent.trim() : "Item";
      window.alert(name + " added to cart (demo only — connect Laravel later).");
    });
  });
})();
