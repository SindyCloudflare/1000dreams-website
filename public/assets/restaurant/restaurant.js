(() => {
  "use strict";

  const toggle = document.getElementById("menuToggle");
  const nav = document.getElementById("mainNav");

  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const isOpen = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(isOpen));
    });

    nav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        nav.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
      });
    });

    document.addEventListener("click", (event) => {
      if (!nav.contains(event.target) && !toggle.contains(event.target)) {
        nav.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
      }
    });
  }

  const galleryImages = document.querySelectorAll(".restaurant-gallery .gallery-item img");

  function closeLightbox() {
    const current = document.querySelector(".restaurant-lightbox");
    if (current) current.remove();
    document.body.classList.remove("lightbox-open");
  }

  galleryImages.forEach((img) => {
    img.addEventListener("click", () => {
      closeLightbox();

      const overlay = document.createElement("div");
      overlay.className = "restaurant-lightbox";
      overlay.setAttribute("role", "dialog");
      overlay.setAttribute("aria-modal", "true");
      overlay.setAttribute("aria-label", "Image preview");

      const closeButton = document.createElement("button");
      closeButton.type = "button";
      closeButton.className = "lightbox-close";
      closeButton.setAttribute("aria-label", "Close image preview");
      closeButton.textContent = "×";

      const largeImage = document.createElement("img");
      largeImage.src = img.currentSrc || img.src;
      largeImage.alt = img.alt;

      overlay.append(closeButton, largeImage);
      document.body.appendChild(overlay);
      document.body.classList.add("lightbox-open");
      closeButton.focus();

      overlay.addEventListener("click", (event) => {
        if (event.target === overlay || event.target === closeButton) closeLightbox();
      });
    });
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") closeLightbox();
  });

  // Story photo slider ("A place around the table") with auto-slide
  document.querySelectorAll("[data-story-slider]").forEach((slider) => {
    const slides = Array.from(slider.querySelectorAll("[data-story-slide]"));
    if (slides.length <= 1) return;

    const prevBtn = slider.querySelector("[data-story-prev]");
    const nextBtn = slider.querySelector("[data-story-next]");
    const dots = Array.from(slider.querySelectorAll("[data-story-dot]"));
    const intervalMs = Number(slider.getAttribute("data-autoplay-interval")) || 4800;
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    let currentIndex = 0;
    let autoplayTimer = null;
    let touchStartX = null;

    function goToSlide(index) {
      currentIndex = (index + slides.length) % slides.length;

      slides.forEach((slide, idx) => {
        const isActive = idx === currentIndex;
        slide.classList.toggle("is-active", isActive);
        slide.setAttribute("aria-hidden", isActive ? "false" : "true");
      });

      dots.forEach((dot, idx) => {
        const isActive = idx === currentIndex;
        dot.classList.toggle("is-active", isActive);
        dot.setAttribute("aria-selected", isActive ? "true" : "false");
      });
    }

    function stopAutoplay() {
      if (autoplayTimer !== null) {
        window.clearInterval(autoplayTimer);
        autoplayTimer = null;
      }
    }

    function startAutoplay() {
      if (prefersReducedMotion || document.hidden) return;
      stopAutoplay();
      autoplayTimer = window.setInterval(() => {
        goToSlide(currentIndex + 1);
      }, intervalMs);
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", () => {
        goToSlide(currentIndex - 1);
        startAutoplay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", () => {
        goToSlide(currentIndex + 1);
        startAutoplay();
      });
    }

    dots.forEach((dot, idx) => {
      dot.addEventListener("click", () => {
        goToSlide(idx);
        startAutoplay();
      });
    });

    slider.addEventListener("mouseenter", stopAutoplay);
    slider.addEventListener("mouseleave", startAutoplay);
    slider.addEventListener("focusin", stopAutoplay);
    slider.addEventListener("focusout", startAutoplay);

    slider.addEventListener("keydown", (event) => {
      if (event.key === "ArrowLeft") {
        goToSlide(currentIndex - 1);
        startAutoplay();
      } else if (event.key === "ArrowRight") {
        goToSlide(currentIndex + 1);
        startAutoplay();
      }
    });

    slider.addEventListener("touchstart", (event) => {
      touchStartX = event.changedTouches[0].clientX;
      stopAutoplay();
    }, { passive: true });

    slider.addEventListener("touchend", (event) => {
      if (touchStartX === null) return;
      const deltaX = event.changedTouches[0].clientX - touchStartX;
      touchStartX = null;
      if (Math.abs(deltaX) > 40) {
        goToSlide(deltaX < 0 ? currentIndex + 1 : currentIndex - 1);
      }
      startAutoplay();
    }, { passive: true });

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        stopAutoplay();
      } else {
        startAutoplay();
      }
    });

    startAutoplay();
  });

  // Menu dish variant selector ("From our kitchen")
  document.querySelectorAll("[data-dish-card]").forEach((card) => {
    const variantButtons = Array.from(card.querySelectorAll("[data-variant-btn]"));
    const priceEl = card.querySelector("[data-dish-price]");
    if (!variantButtons.length || !priceEl) return;

    variantButtons.forEach((button) => {
      button.addEventListener("click", () => {
        variantButtons.forEach((btn) => {
          const isSelected = btn === button;
          btn.classList.toggle("is-active", isSelected);
          btn.setAttribute("aria-pressed", isSelected ? "true" : "false");
        });

        const nextPrice = button.getAttribute("data-variant-price");
        if (nextPrice) {
          priceEl.textContent = nextPrice;
        }
      });
    });
  });
})();
