document.addEventListener("DOMContentLoaded", function () {
  // User dropdown toggle
  const userTrigger = document.getElementById("userTrigger");
  const userMenu = document.getElementById("userMenu");
  if (userTrigger && userMenu) {
    userTrigger.addEventListener("click", function (e) {
      e.stopPropagation();
      const open = userMenu.classList.toggle("is-open");
      userTrigger.setAttribute("aria-expanded", open ? "true" : "false");
    });
    document.addEventListener("click", function (e) {
      if (!userMenu.contains(e.target) && !userTrigger.contains(e.target)) {
        userMenu.classList.remove("is-open");
        userTrigger.setAttribute("aria-expanded", "false");
      }
    });
  }

  // Mobile nav toggle
  const mobileToggle = document.getElementById("mobileToggle");
  const siteNav = document.getElementById("siteNav");
  if (mobileToggle && siteNav) {
    mobileToggle.addEventListener("click", function () {
      siteNav.classList.toggle("is-open");
    });
  }

  // Auto-dismiss toasts
  const toasts = document.querySelectorAll(".toast");
  toasts.forEach(function (t) {
    setTimeout(function () {
      t.style.opacity = "0";
      t.style.transition = "opacity 0.35s ease";
      setTimeout(function () { t.remove(); }, 350);
    }, 4500);
  });

  // Quantity stepper buttons
  document.querySelectorAll("[data-qty-step]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const targetId = btn.getAttribute("data-target");
      const input = targetId ? document.getElementById(targetId) : btn.parentElement.querySelector("input[type='number']");
      if (!input) return;
      const step = parseInt(btn.getAttribute("data-qty-step"), 10) || 1;
      const min = parseInt(input.getAttribute("min"), 10) || 1;
      const max = parseInt(input.getAttribute("max"), 10) || 99;
      const val = (parseInt(input.value, 10) || 1) + step;
      input.value = Math.min(max, Math.max(min, val));
      input.dispatchEvent(new Event("change", { bubbles: true }));
    });
  });

  // Live size + topping price update on product detail page
  const priceDisplay = document.getElementById("liveProductPrice");
  if (priceDisplay) {
    const basePrice = parseInt(priceDisplay.getAttribute("data-base-price"), 10) || 0;
    const sizeInputs = document.querySelectorAll("input[name='size']");
    const toppingInputs = document.querySelectorAll("input[name='toppings[]']");
    const qtyInput = document.querySelector("input[name='quantity']");
    const unitNote = document.getElementById("unitPriceNote");
    const formatVnd = (n) => n.toLocaleString("vi-VN") + "đ";
    const updatePrice = () => {
      const checkedSize = document.querySelector("input[name='size']:checked");
      const sizeDelta = checkedSize ? parseInt(checkedSize.getAttribute("data-delta"), 10) || 0 : 0;
      let toppingDelta = 0;
      toppingInputs.forEach((tp) => {
        if (tp.checked) toppingDelta += parseInt(tp.getAttribute("data-delta"), 10) || 0;
      });
      const unit = Math.max(1000, basePrice + sizeDelta + toppingDelta);
      const qty = Math.max(1, parseInt(qtyInput?.value, 10) || 1);
      priceDisplay.textContent = formatVnd(unit * qty);
      if (unitNote) {
        unitNote.textContent = qty > 1 ? formatVnd(unit) + " / ly × " + qty : "Giá cho 1 ly đã chọn";
      }
    };
    sizeInputs.forEach((inp) => inp.addEventListener("change", updatePrice));
    toppingInputs.forEach((inp) => inp.addEventListener("change", updatePrice));
    if (qtyInput) qtyInput.addEventListener("change", updatePrice);
    updatePrice();
  }

  // Reviews Carousel smooth side arrows + mouse drag + edge hover
  const carousel = document.getElementById("reviewCarousel");
  const prevBtn = document.getElementById("revPrev");
  const nextBtn = document.getElementById("revNext");
  if (carousel && prevBtn && nextBtn) {
    const getStep = () => {
      const card = carousel.querySelector(".review-card");
      return card ? card.offsetWidth + 20 : 340;
    };
    prevBtn.addEventListener("click", () => {
      if (carousel.scrollLeft <= 4) {
        carousel.scrollTo({ left: carousel.scrollWidth, behavior: "smooth" });
      } else {
        carousel.scrollBy({ left: -getStep(), behavior: "smooth" });
      }
    });
    nextBtn.addEventListener("click", () => {
      if (carousel.scrollLeft + carousel.clientWidth >= carousel.scrollWidth - 4) {
        carousel.scrollTo({ left: 0, behavior: "smooth" });
      } else {
        carousel.scrollBy({ left: getStep(), behavior: "smooth" });
      }
    });

    // Drag left/right with mouse
    let isDown = false;
    let startX = 0;
    let scrollStart = 0;
    carousel.addEventListener("mousedown", (e) => {
      isDown = true;
      carousel.classList.add("is-dragging");
      startX = e.pageX - carousel.offsetLeft;
      scrollStart = carousel.scrollLeft;
    });
    const endDrag = () => {
      if (!isDown) return;
      isDown = false;
      carousel.classList.remove("is-dragging");
    };
    carousel.addEventListener("mouseleave", endDrag);
    carousel.addEventListener("mouseup", endDrag);
    carousel.addEventListener("mousemove", (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - carousel.offsetLeft;
      carousel.scrollLeft = scrollStart - (x - startX) * 1.4;
    });

    // Gentle hover scroll on left/right zones (desktop only)
    let hoverTimer = null;
    const stopHover = () => {
      if (hoverTimer) {
        clearInterval(hoverTimer);
        hoverTimer = null;
      }
    };
    prevBtn.addEventListener("mouseenter", () => {
      stopHover();
      hoverTimer = setInterval(() => { carousel.scrollLeft -= 3; }, 16);
    });
    nextBtn.addEventListener("mouseenter", () => {
      stopHover();
      hoverTimer = setInterval(() => { carousel.scrollLeft += 3; }, 16);
    });
    prevBtn.addEventListener("mouseleave", stopHover);
    nextBtn.addEventListener("mouseleave", stopHover);
  }

  // Toggle bank transfer details on checkout
  const paymentRadios = document.querySelectorAll("input[name='payment_method']");
  const bankDetails = document.getElementById("bankTransferBox");
  if (paymentRadios.length && bankDetails) {
    const syncPaymentUI = () => {
      const checked = document.querySelector("input[name='payment_method']:checked");
      const isBank = checked && checked.value === "Chuyển khoản";
      bankDetails.style.display = isBank ? "block" : "none";
    };
    paymentRadios.forEach((r) => r.addEventListener("change", syncPaymentUI));
    syncPaymentUI();
  }

  // Homepage interactive menu category tabs
  const homeTabs = document.querySelectorAll("[data-home-tab]");
  const homePanes = document.querySelectorAll(".home-menu-pane");
  if (homeTabs.length && homePanes.length) {
    homeTabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        const target = tab.getAttribute("data-home-tab");
        homeTabs.forEach((t) => t.classList.toggle("is-active", t === tab));
        homePanes.forEach((p) => p.classList.toggle("is-active", p.id === "pane-" + target));
      });
    });
  }
});
