$("#loginForm").on("submit", function (e) {
  e.preventDefault();
  const $button = $(this).find("[type=submit]").prop("disabled", true);

  $.post({ url: `${BASE_URL}/login`, data: $(this).serialize(), dataType: "json" })
    .done(function (response) {
      if (response.success) {
        window.location.href = response.redirect || "dashboard.php";
        return;
      }
      $button.prop("disabled", false);
      Swal.fire({ icon: "error", title: "No se pudo iniciar sesión", text: response.message });
    })
    .fail(function (xhr) {
      $button.prop("disabled", false);
      Swal.fire({
        icon: "error",
        title: "No se pudo iniciar sesión",
        text: xhr.responseJSON?.message || "No hay respuesta del servidor. Intenta de nuevo.",
      });
    });
});

$("#openInNewWindow").on("click", function (event) {
  event.preventDefault();
  window.location.href = `${BASE_URL}/auth/microsoft/login`;
});

$("#showPassword").on("click", function () {
  const show = $("#password").attr("type") === "password";
  $("#password").attr("type", show ? "text" : "password");
  $(this)
    .attr({ "aria-pressed": show, "aria-label": show ? "Ocultar contraseña" : "Mostrar contraseña" })
    .find("i").attr("class", show ? "bi bi-eye-slash" : "bi bi-eye");
});
