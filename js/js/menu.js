const buscador = document.getElementById("buscar-menu");
const tarjetas = document.querySelectorAll("[data-modulo]");
const sinResultados = document.getElementById("sin-resultados");

// Buscar módulos
buscador.addEventListener("input", function(){

    let texto = this.value.toLowerCase().trim();
    let encontrados = 0;

    tarjetas.forEach(function(tarjeta){

        let coincide = tarjeta.textContent.toLowerCase().includes(texto);

        tarjeta.hidden = !coincide;

        if(coincide){
            encontrados++;
        }
    });

    sinResultados.hidden = encontrados > 0;
});

// Atajo Ctrl + K
document.addEventListener("keydown", function(evento){

    if(evento.ctrlKey && evento.key.toLowerCase() === "k"){
        evento.preventDefault();
        buscador.focus();
    }

    if(evento.key === "Escape"){
        document.querySelectorAll(".desplegable").forEach(function(menu){
            menu.open = false;
        });
    }
});

// Cerrar ventanas al presionar fuera
document.addEventListener("click", function(evento){

    document.querySelectorAll(".desplegable").forEach(function(menu){

        if(!menu.contains(evento.target)){
            menu.open = false;
        }
    });
});