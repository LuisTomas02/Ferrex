document.getElementById("buscar").addEventListener("input", function(){

    let texto = this.value.toLowerCase();
    let filas = document.querySelectorAll(".lista-productos tbody tr");

    filas.forEach(function(fila){

        if(fila.textContent.toLowerCase().includes(texto)){
            fila.style.display = "";
        }else{
            fila.style.display = "none";
        }

    });
});