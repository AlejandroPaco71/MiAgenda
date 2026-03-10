document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("form");

    form.addEventListener("submit", function(e) {

        const id = document.querySelector("input[name='idper']").value.trim();

        // Validar que el campo ID no esté vacío
        if (id === "") {
            alert("⚠️ Por favor ingrese un ID antes de eliminar.");
            e.preventDefault();
            return;
        }

        // Confirmación antes de eliminar
        const confirmar = confirm("¿Estás seguro de eliminar este registro?");
        if (!confirmar) {
            e.preventDefault();
        }
    });

});
