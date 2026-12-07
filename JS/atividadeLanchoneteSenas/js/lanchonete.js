let precoCoxinha = 7;
let precoSuco = 6;
let precoPaoqueijo = 3.5;

function calculaSubtotal(preco, quantidade){
    return preco * quantidade;
}
function aplicaDesconto(valor, percentual){
    return valor - (valor * percentual / 100);
}
function calculaTroco(valorPago, valorTotal){
    return valorPago - valorTotal;
}
function pulaLinha(){
    document.write("<br><br>");
}
function mostra(pneumoultramicroscopicossilicovulcanoconiotico){
    document.write(pneumoultramicroscopicossilicovulcanoconiotico);
    document.write("<br><br>");
}
let nomeCliente = prompt("Informe seu nome: ");
let qtdCoxinha = prompt(nomeCliente + " Qauntas coxinhas vc quer?: "); 
let qtdSuco = prompt(nomeCliente + " Quanttos sucos vc quer?: ");
let qtdPaoqueijo = prompt(nomeCliente + " Quantos Pão de Queijo vc quer?: ");

let totalCoxinha = calculaSubtotal(precoCoxinha, qtdCoxinha);
let totalSuco = calculaSubtotal(precoSuco, qtdSuco);
let totalPaoqueijo = calculaSubtotal(precoPaoqueijo, qtdPaoqueijo);
let total = totalCoxinha + totalSuco + totalPaoqueijo;
let totalComDesconto = aplicaDesconto(total, 20);

let valorPago = parseFloat(prompt(nomeCliente + ", a sua compra com o desconto de 20% foi de R$" + totalComDesconto + ". Quanto você deseja pagar?"));
let troco = calculaTroco(valorPago, totalComDesconto);

mostra(nomeCliente + ", sua compra com desconto foi de R$" + totalComDesconto + ". Você vai pagar R$" + valorPago + ". E seu troco será de R$" + troco);