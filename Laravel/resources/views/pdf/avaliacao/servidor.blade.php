<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Relatório de Avaliação: {{$usuario->nome}}</title>
    <style>
        .page-break {
            page-break-after: always;
        }
        p, .row{
            margin-top: 0px;
            margin-bottom: 0px;
        }
        h1, h5 {
            text-align: center;
        }

    </style>
</head>
<body>
    <h1 class="text-center">Relatório de Avaliação do servidor</h1>
    <p><b>Nome:</b> {{$usuario->nome}}</p>
    <p><b>Matrícula:</b> {{$usuario->matricula}}</p>
    <p><b>Nota:</b> {{$nota}}</p>
    <!-- div class="page-break"></div -->
    <br>
    <div class="container text-start">
        <!-- PONTUALIDADE -->
        <p><span style="font-size: medium">1. PONTUALIDADE</span><br>{{$questoes['q1']}}</p>
        <!-- ASSIDUIDADE -->
        <p><span style="font-size: medium">2. ASSIDUIDADE</span><br>{{$questoes['q2']}}</p>
        <!-- PRODUTIVIDADE -->
        <p><span style="font-size: medium">3. PRODUTIVIDADE</span><br>{{$questoes['q3']}}</p>
        <!-- EFICIÊNCIA -->
        <p><span style="font-size: medium">4. EFICIÊNCIA</span><br>{{$questoes['q4']}}</p>
        <!-- ADEQUAÇÃO AS NORMAS DA CASA -->
        <p><span style="font-size: medium">5. ADEQUAÇÃO AS NORMAS DA CASA</span><br>{{$questoes['q5']}}</p>
        <!-- INICIATIVA -->
        <p><span style="font-size: medium">6. INICIATIVA</span><br>{{$questoes['q6']}}</p>
        <!-- LIDERANÇA -->
        <p><span style="font-size: medium">7. LIDERANÇA</span><br>{{$questoes['q7']}}</p>
        <!-- PLANEJAMENTO -->
        <p><span style="font-size: medium">8. PLANEJAMENTO</span><br>{{$questoes['q8']}}</p>
        <!-- ZELO -->
        <p><span style="font-size: medium">9. ZELO</span><br>{{$questoes['q9']}}</p>
        <!-- RELAÇÕES INTERPESSOAIS -->
        <p><span style="font-size: medium">10. RELAÇÕES INTERPESSOAIS</span><br>{{$questoes['q10']}}</p>

        <h5 class="text-center"><b>Autenticação:</b></h5>
        <h5 class="text-center">[{{$token}}]</h5>
    </div>
</body>
</html>