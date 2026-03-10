document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("formAdicion");

    form.addEventListener("submit", function(e) {

        let nombre = document.getElementById("nom").value.trim();
        let paterno = document.getElementById("pat").value.trim();
        let materno = document.getElementById("mat").value.trim();
        let fecha   = document.getElementById("fech").value;

        // Validación sencilla
        if (nombre === "" || paterno === "" || materno === "" || fecha === "") {
            alert("⚠️ Por favor llena todos los campos antes de enviar.");
            e.preventDefault();
            return;
        }

        // Confirmación antes de enviar
        let confirmar = confirm("¿Deseas guardar esta persona?");
        if (!confirmar) {
            e.preventDefault();
        }
    });

});
