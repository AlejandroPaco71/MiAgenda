document.addEventListener("DOMContentLoaded", () => {

    const form = document.querySelector("form");

    form.addEventListener("submit", function(e) {

        const id = document.querySelector("input[name='idper']").value.trim();
        const nombre = document.getElementById("nom").value.trim();
        const paterno = document.getElementById("pat").value.trim();
        const materno = document.getElementById("mat").value.trim();
        const fecha = document.getElementById("fech").value;

        // Validación de campos vacíos
        if (id === "" || nombre === "" || paterno === "" || materno === "" || fecha === "") {
            alert("⚠️ Todos los campos son obligatorios para modificar un registro.");
            e.preventDefault();
            return;
        }

        // Confirmación antes de modificar
        const confirmar = confirm("¿Deseas modificar este registro?");
        if (!confirmar) {
            e.preventDefault();
        }
    });

});
