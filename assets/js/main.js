document.addEventListener("DOMContentLoaded", () => {
  const mobileToggle = document.getElementById("mobileMenuToggle");
  const mobileDrawer = document.getElementById("mobileNavDrawer");

  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener("click", () => {
      mobileDrawer.classList.toggle("hidden");
    });
  }

  const focusSearchBtn = document.getElementById("focusSearchBtn");
  const searchInput = document.getElementById("pelatihanSearchInput");

  if (focusSearchBtn) {
    focusSearchBtn.addEventListener("click", () => {
      if (searchInput) {
        searchInput.scrollIntoView({ behavior: "smooth", block: "center" });
        setTimeout(() => searchInput.focus(), 300);
      } else {
        window.location.href = "/#katalog-pelatihan";
      }
    });
  }

  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      const keyword = e.target.value.trim().toLowerCase();
      const cards = document.querySelectorAll(
        "#katalogPelatihanGrid .pelatihan-card",
      );

      cards.forEach((card) => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(keyword) ? "" : "none";
      });
    });
  }

  const form = document.getElementById("pendaftaranMultiStepForm");
  if (!form) {
    return;
  }

  const panels = form.querySelectorAll(".fc-step-panel");
  const indicators = document.querySelectorAll(".fc-step-indicator");
  const feedbackEl = document.getElementById("pendaftaranFeedback");
  const submitBtn = document.getElementById("submitPendaftaranBtn");

  const updateSummary = () => {
    const setText = (id, val) => {
      const el = document.getElementById(id);
      if (el) {
        el.textContent = val || "-";
      }
    };

    setText(
      "ringkasanNama",
      document.getElementById("nama_lengkap")?.value.trim(),
    );
    setText(
      "ringkasanEmail",
      document.getElementById("email_peserta")?.value.trim(),
    );
    setText(
      "ringkasanTelepon",
      document.getElementById("telepon_peserta")?.value.trim(),
    );
    setText(
      "ringkasanPerusahaan",
      document.getElementById("nama_perusahaan")?.value.trim() ||
        "Peserta Mandiri",
    );
    setText(
      "ringkasanProgram",
      document.getElementById("program_pelatihan")?.value.trim(),
    );
    setText(
      "ringkasanJumlah",
      `${document.getElementById("jumlah_peserta")?.value || 1} orang`,
    );
  };

  const showFeedback = (message, isSuccess) => {
    if (!feedbackEl) {
      return;
    }
    feedbackEl.classList.remove(
      "hidden",
      "bg-emerald-50",
      "text-emerald-800",
      "border",
      "border-emerald-200",
      "bg-rose-50",
      "text-rose-800",
      "border-rose-200",
    );
    feedbackEl.classList.add(
      "border",
      ...(isSuccess
        ? ["bg-emerald-50", "text-emerald-800", "border-emerald-200"]
        : ["bg-rose-50", "text-rose-800", "border-rose-200"]),
    );
    feedbackEl.textContent = message;
  };

  const validateCurrentPanel = (stepNumber) => {
    const currentPanel = form.querySelector(
      `.fc-step-panel[data-step-panel="${stepNumber}"]`,
    );
    if (!currentPanel) {
      return true;
    }

    const requiredInputs = currentPanel.querySelectorAll(
      "input[required], select[required], textarea[required]",
    );
    for (const input of requiredInputs) {
      if (!input.value.trim()) {
        input.focus();
        showFeedback(
          "Mohon lengkapi kolom wajib (*) sebelum melanjutkan.",
          false,
        );
        return false;
      }
      if (input.type === "email" && !input.checkValidity()) {
        input.focus();
        showFeedback("Format alamat email belum valid.", false);
        return false;
      }
    }

    if (feedbackEl) {
      feedbackEl.classList.add("hidden");
    }
    return true;
  };

  const stepCounterText = document.getElementById("fcStepCounterText");
  const stepLabelRight = document.getElementById("fcStepLabelRight");
  const stepBars = document.querySelectorAll(".fc-step-bar");
  const stepTitles = {
    1: "Kebutuhan Pelatihan",
    2: "Data Peserta",
    3: "Konfirmasi",
  };

  const goToStep = (targetStep) => {
    const stepStr = String(targetStep);
    const currentNum = Number(targetStep);

    panels.forEach((panel) => {
      panel.classList.toggle(
        "is-active",
        panel.getAttribute("data-step-panel") === stepStr,
      );
    });

    if (stepCounterText) {
      stepCounterText.textContent = `Langkah ${currentNum} dari 3`;
    }
    if (stepLabelRight) {
      stepLabelRight.textContent = stepTitles[currentNum] || "";
    }

    stepBars.forEach((bar) => {
      const barStep = Number(bar.getAttribute("data-step-bar"));
      bar.className =
        "fc-step-bar h-1 rounded-full transition-all duration-300 ";
      bar.className += barStep <= currentNum ? "bg-[#16A34A]" : "bg-slate-200";
    });

    if (stepStr === "3") {
      updateSummary();
    }
  };

  form.querySelectorAll("[data-next-step]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const panel = btn.closest(".fc-step-panel");
      const currentStep = panel ? panel.getAttribute("data-step-panel") : "1";
      if (validateCurrentPanel(currentStep)) {
        goToStep(btn.getAttribute("data-next-step"));
      }
    });
  });

  form.querySelectorAll("[data-prev-step]").forEach((btn) => {
    btn.addEventListener("click", () => {
      goToStep(btn.getAttribute("data-prev-step"));
    });
  });

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (!validateCurrentPanel("2")) {
      goToStep("2");
      return;
    }

    const formData = new FormData(form);
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = "Mengirim...";
    }

    try {
      const response = await fetch(form.getAttribute("action"), {
        method: "POST",
        body: formData,
      });
      const result = await response.json();

      if (result && result.success) {
        showFeedback(
          result.data?.message ||
            "Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.",
          true,
        );
        form.reset();
        goToStep("1");
      } else {
        showFeedback(
          result?.data?.message ||
            "Pengiriman pendaftaran belum berhasil. Silakan periksa kembali data Anda.",
          false,
        );
      }
    } catch (err) {
      showFeedback(
        "Terjadi gangguan jaringan saat mengirim pendaftaran. Silakan coba lagi.",
        false,
      );
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = "Kirim Pendaftaran";
      }
    }
  });
});