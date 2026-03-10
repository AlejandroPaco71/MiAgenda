document.addEventListener("DOMContentLoaded", () => {

    const input = document.getElementById("buscador");
    const tableRows = document.querySelectorAll("table tr");

    input.addEventListener("keyup", () => {
        const texto = input.value.toLowerCase();

        tableRows.forEach((row, index) => {
            if (index === 0) return; // Saltar encabezado

            const contenidoFila = row.textContent.toLowerCase();

            if (contenidoFila.includes(texto)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });

});
