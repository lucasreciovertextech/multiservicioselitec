(function () {
  var KEY = "elitec-cookies";

  function choice() {
    try {
      return localStorage.getItem(KEY);
    } catch (err) {
      return null;
    }
  }

  function choiceLabel(value) {
    if (value === "accepted") return "aceptadas";
    if (value === "rejected") return "rechazadas";
    return "sin elegir";
  }

  function applyChoice(value) {
    try {
      localStorage.setItem(KEY, value);
    } catch (err) {}
    document.documentElement.classList.add("cookies-set");
    var banner = document.getElementById("cookie-banner");
    if (banner) banner.classList.add("hidden");
    var status = document.getElementById("cookie-status");
    if (status) status.textContent = choiceLabel(value);
  }

  document.querySelectorAll("[data-cookie]").forEach(function (button) {
    button.addEventListener("click", function () {
      applyChoice(button.getAttribute("data-cookie"));
    });
  });

  var status = document.getElementById("cookie-status");
  if (status) status.textContent = choiceLabel(choice());

  var toggle = document.getElementById("menu-toggle");
  var menu = document.getElementById("menu-movil");
  if (toggle && menu) {
    toggle.addEventListener("click", function () {
      var open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", open ? "false" : "true");
      menu.classList.toggle("hidden", open);
      var openIcon = toggle.querySelector("[data-icon='open']");
      var closeIcon = toggle.querySelector("[data-icon='close']");
      if (openIcon) openIcon.classList.toggle("hidden", !open);
      if (closeIcon) closeIcon.classList.toggle("hidden", open);
      var label = toggle.querySelector("[data-menu-label]");
      if (label) label.textContent = open ? "Abrir menú" : "Cerrar menú";
    });
  }

  document.querySelectorAll("[data-contact-form]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var error = form.querySelector("[data-form-error]");
      var name = form.querySelector("[name='nombre']").value.trim();
      var mail = form.querySelector("[name='email']").value.trim();
      var message = form.querySelector("[name='mensaje']").value.trim();
      var privacy = form.querySelector("[name='privacidad']").checked;
      var commercial = form.querySelector("[name='comercial']").checked;
      var fileInput = form.querySelector("[name='archivo']");
      var fileName = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0].name : "";

      function showError(text) {
        if (!error) return;
        error.textContent = text;
        error.classList.remove("hidden");
      }

      if (!name || !mail || !message) {
        showError("Completa nombre, email y mensaje.");
        return;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) {
        showError("El email no parece válido.");
        return;
      }
      if (!privacy) {
        showError("Debes aceptar la política de privacidad.");
        return;
      }

      var subject =
        form.getAttribute("data-kind") === "cv"
          ? "Currículum — Multiservicios Elitec"
          : "Consulta — Multiservicios Elitec";
      var lines = [
        "Nombre: " + name,
        "Email: " + mail,
        "Autorización de contacto comercial: " + (commercial ? "Sí" : "No"),
      ];
      if (fileName) {
        lines.push("Currículum indicado: " + fileName + ". Adjúntalo a este correo antes de enviarlo.");
      }
      lines.push("");
      lines.push(message);
      var email = form.getAttribute("data-email") || "";
      window.location.href =
        "mailto:" +
        email +
        "?subject=" +
        encodeURIComponent(subject) +
        "&body=" +
        encodeURIComponent(lines.join("\n"));

      if (error) error.classList.add("hidden");
      form.classList.add("hidden");
      var thanks = form.parentElement && form.parentElement.querySelector("[data-contact-thanks]");
      if (thanks) thanks.classList.remove("hidden");
    });
  });

  var dataEl = document.getElementById("gallery-data");
  var lightbox = document.getElementById("gallery-lightbox");
  if (!dataEl || !lightbox) return;

  var photos = [];
  try {
    photos = JSON.parse(dataEl.textContent || "[]");
  } catch (err) {
    photos = [];
  }
  var image = lightbox.querySelector("[data-gallery-image]");
  var current = null;

  function show(index) {
    if (!photos.length || !image) return;
    current = (index + photos.length) % photos.length;
    image.src = photos[current].src;
    image.alt = photos[current].alt;
    lightbox.setAttribute("aria-label", photos[current].alt);
    lightbox.classList.remove("hidden");
    lightbox.classList.add("flex");
  }

  function close() {
    current = null;
    lightbox.classList.add("hidden");
    lightbox.classList.remove("flex");
    if (image) {
      image.src = "";
      image.alt = "";
    }
  }

  document.querySelectorAll("[data-gallery-open]").forEach(function (button) {
    button.addEventListener("click", function () {
      show(Number(button.getAttribute("data-gallery-open")) || 0);
    });
  });

  var closeButton = lightbox.querySelector("[data-gallery-close]");
  if (closeButton) closeButton.addEventListener("click", close);
  lightbox.addEventListener("click", function (event) {
    if (event.target === lightbox) close();
  });
  window.addEventListener("keydown", function (event) {
    if (current === null) return;
    if (event.key === "Escape") close();
    if (event.key === "ArrowRight") show(current + 1);
    if (event.key === "ArrowLeft") show(current - 1);
  });
})();
