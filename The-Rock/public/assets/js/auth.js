/* =========================
   LOGIN
========================= */

function login() {

    const correo   = document.getElementById("correo").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!correo || !password) {
        mostrarModal("error", "Campos vacíos", "Ingresa correo y contraseña.");
        return;
    }

    const formData = new FormData();
    formData.append("correo",   correo);
    formData.append("password", password);

    fetch("?menu=verificar", { method: "POST", body: formData })
    .then(res => {
        window.location.href = res.url;
    })
    .catch(() => {
        mostrarModal("error", "Error", "No se pudo conectar con el servidor.");
    });
}

/* =========================
   REGISTRO
========================= */

function registrar() {

    const nombre    = document.getElementById("nombre").value.trim();
    const correo    = document.getElementById("correo").value.trim();
    const password  = document.getElementById("password").value.trim();
    const confirmar = document.getElementById("confirmar").value.trim();

    if (!nombre || !correo || !password || !confirmar) {
        mostrarModal("error", "Campos vacíos", "Por favor completa todos los campos.");
        return;
    }

    if (password !== confirmar) {
        mostrarModal("error", "Error", "Las contraseñas no coinciden.");
        return;
    }

    const formData = new FormData();
    formData.append("nombre",   nombre);
    formData.append("correo",   correo);
    formData.append("password", password);

    fetch("?menu=registrar", { method: "POST", body: formData })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            mostrarModal("exito", "¡Cuenta creada!", data.mensaje);
            setTimeout(() => { window.location.href = "?menu=login"; }, 2000);
        } else {
            mostrarModal("error", "Error", data.mensaje);
        }
    })
    .catch(() => {
        mostrarModal("error", "Error", "No se pudo conectar con el servidor.");
    });
}

/* =========================
   MODAL
========================= */

function mostrarModal(tipo, titulo, mensaje) {
    const iconos = { exito: "✅", error: "❌" };
    document.getElementById("modalIcon").textContent    = iconos[tipo] || "";
    document.getElementById("modalTitulo").textContent  = titulo;
    document.getElementById("modalMensaje").textContent = mensaje;
    document.getElementById("modal").style.display      = "flex";
}

function cerrarModal() {
    document.getElementById("modal").style.display = "none";
}