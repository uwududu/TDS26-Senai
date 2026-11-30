        function trocaImagem(){
            var ligar = document.getElementById("lamp");
            if(ligar.src.match("bulbon")){
                ligar.src = "https://www.w3schools.com/js/pic_bulboff.gif";
            }
            else{
                ligar.src = "https://www.w3schools.com/js/pic_bulbon.gif";
            }
        }