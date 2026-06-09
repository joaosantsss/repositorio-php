```php
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>

    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI",
            Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }

        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .exercicio:last-child {
            border-bottom: none;
        }

        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }

        .resultado strong {
            color: #004a99;
        }

        ul {
            padding-left: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Resultados dos Exercícios de PHP</h1>

<?php

function abrir($titulo){
    echo "<div class='exercicio'>";
    echo "<h3>$titulo</h3>";
}

function fechar(){
    echo "</div>";
}

// 1
abrir("1. Soma");
$a = 10;
$b = 20;
echo "<div class='resultado'>Soma = <strong>".($a+$b)."</strong></div>";
fechar();

// 2
abrir("2. Média");
$n1=7; $n2=8; $n3=9;
$media=($n1+$n2+$n3)/3;
echo "<div class='resultado'>Média = <strong>$media</strong></div>";
fechar();

// 3
abrir("3. Metros para Centímetros");
$metros=5;
echo "<div class='resultado'>$metros m = <strong>".($metros*100)." cm</strong></div>";
fechar();

// 4
abrir("4. Área do Retângulo");
$base=8;
$altura=4;
echo "<div class='resultado'>Área = <strong>".($base*$altura)."</strong></div>";
fechar();

// 5
abrir("5. Positivo ou Negativo");
$numero=-5;
if($numero>0){
    $res="Positivo";
}elseif($numero<0){
    $res="Negativo";
}else{
    $res="Zero";
}
echo "<div class='resultado'><strong>$res</strong></div>";
fechar();

// 6
abrir("6. Maioridade");
$idade=20;
$msg=($idade>=18)?"Maior de idade":"Menor de idade";
echo "<div class='resultado'><strong>$msg</strong></div>";
fechar();

// 7
abrir("7. Aprovação");
$mediaFinal=7.5;
$situacao=($mediaFinal>=6)?"Aprovado":"Reprovado";
echo "<div class='resultado'><strong>$situacao</strong></div>";
fechar();

// 8
abrir("8. Maior de Dois");
$num1=15;
$num2=9;
$maior=($num1>$num2)?$num1:$num2;
echo "<div class='resultado'>Maior: <strong>$maior</strong></div>";
fechar();

// 9
abrir("9. Dia da Semana");
$dia=3;
switch($dia){
    case 1:$nome="Domingo";break;
    case 2:$nome="Segunda";break;
    case 3:$nome="Terça";break;
    case 4:$nome="Quarta";break;
    case 5:$nome="Quinta";break;
    case 6:$nome="Sexta";break;
    case 7:$nome="Sábado";break;
    default:$nome="Inválido";
}
echo "<div class='resultado'><strong>$nome</strong></div>";
fechar();

// 10
abrir("10. Vogal ou Consoante");
$letra=strtolower("A");

switch($letra){
    case "a":
    case "e":
    case "i":
    case "o":
    case "u":
        $tipo="Vogal";
        break;
    default:
        $tipo="Consoante";
}
echo "<div class='resultado'><strong>$tipo</strong></div>";
fechar();

// 11
abrir("11. Status do Pedido");
$status="enviado";

switch($status){
    case "aguardando":
        $msg="Pedido aguardando confirmação.";
        break;
    case "em_preparacao":
        $msg="Pedido em preparação.";
        break;
    case "enviado":
        $msg="Pedido enviado.";
        break;
    case "concluido":
        $msg="Pedido concluído.";
        break;
    default:
        $msg="Status desconhecido.";
}

echo "<div class='resultado'>$msg</div>";
fechar();

// 12
abrir("12. Contagem 1 a 10");
echo "<div class='resultado'>";
for($i=1;$i<=10;$i++){
    echo "$i ";
}
echo "</div>";
fechar();

// 13
abrir("13. Pares de 1 a 20");
echo "<div class='resultado'>";
for($i=2;$i<=20;$i+=2){
    echo "$i ";
}
echo "</div>";
fechar();

// 14
abrir("14. Tabuada do 7");
echo "<div class='resultado'>";
$num=7;
for($i=1;$i<=10;$i++){
    echo "$num x $i = ".($num*$i)."<br>";
}
echo "</div>";
fechar();

// 15
abrir("15. Contagem Regressiva");
echo "<div class='resultado'>";
$cont=10;
while($cont>=1){
    echo "$cont ";
    $cont--;
}
echo "</div>";
fechar();

// 16
abrir("16. Soma até 100");
$soma=0;
$i=1;
while($i<=100){
    $soma += $i;
    $i++;
}
echo "<div class='resultado'><strong>$soma</strong></div>";
fechar();

// 17
abrir("17. Sorteio Simples");
$tentativas=0;
do{
    $sorteio=rand(1,10);
    $tentativas++;
}while($sorteio!=5);

echo "<div class='resultado'>Tentativas: <strong>$tentativas</strong></div>";
fechar();

// 18
abrir("18. Lista de Frutas");
$frutas=["Maçã","Banana","Uva","Laranja","Manga"];
echo "<ul>";
foreach($frutas as $fruta){
    echo "<li>$fruta</li>";
}
echo "</ul>";
fechar();

// 19
abrir("19. Soma de Array");
$nums=[10,20,30,40,50];
echo "<div class='resultado'><strong>".array_sum($nums)."</strong></div>";
fechar();

// 20
abrir("20. Array Associativo");
$aluno=[
    "nome"=>"Jonas",
    "idade"=>20,
    "curso"=>"Programação"
];

echo "<div class='resultado'>";
echo "Nome: <strong>".$aluno["nome"]."</strong><br>";
echo "Idade: <strong>".$aluno["idade"]."</strong><br>";
echo "Curso: <strong>".$aluno["curso"]."</strong>";
echo "</div>";
fechar();

?>

</div>

</body>
</html>
```
