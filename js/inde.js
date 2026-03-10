
        // Efecto pequeño y aviso al cambiar de página
        function confirmar(e, texto) {
            let r = confirm("¿Deseas ir a " + texto + "?");
            if (!r) {
                e.preventDefault();
            }
        }
