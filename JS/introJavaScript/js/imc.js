        function calculaIMC(altura, peso){
            return peso / (altura * altura);
        }
        function pulaLinha(){
            document.write("<br><br>");
        }
        function mostra(pneumoultramicroscopicossilicovulcanoconiotico){
            document.write(pneumoultramicroscopicossilicovulcanoconiotico);
            document.write("<br><br>");
        }
        let nome = prompt("Informe seu nome: ");
        let altura = parseFloat (prompt( nome + ", informe sua altura: "));
        let peso = parseFloat (prompt( nome + ", informe seu peso: "));
        let imc = calculaIMC(altura,peso);

        mostra(nome + ", seu IMC é: " + imc.toFixed(2))