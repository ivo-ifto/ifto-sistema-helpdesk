<!DOCTYPE html>
<html lang="en">
<?php define("DOMPDF_ENABLE_REMOTE", false); ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Relatório de Funcionários Aptos</title>
    <style>
        .page-break {
            page-break-after: always;
        }
        p, .row{
            margin-top: 0px;
            margin-bottom: 0px;
        }
        h1, h5, h2, .center {
            text-align: center;
        }

        table, th, td {
            border: 1px solid;
        }

        table {
            width: 100%;
        }

    </style>
</head>
<body>
    <img src="<?php echo $_SERVER["DOCUMENT_ROOT"].'/images/copad-header.png'; ?>" />
    <h1 class="text-center">Relatório de Servidores Avaliados pela COPAD - Progressão Vertical</h1>
    
    <!-- div class="page-break"></div -->
    <br>
    <div class="container text-start">
        <h2 class="text-center">Aptos</h2>
        <table>
            <tr>
              <th>Matrícula</th>
              <th>Nome</th>
              <th>Cargo</th>
              <th>Nota</th>
            </tr>
            @foreach($aptos as $i => $avaliado)
                <tr>
                    <td>{{$avaliado->matricula}}</td>
                    <td>{{$avaliado->nome}}</td>
                    <td>{{$avaliado->cargo_desc}}</td>
                    <?php $nota_atual = $avaliacoesAptos->where('matricula',$avaliado->matricula)->first(); ?>
                    <td>{{$nota_atual->nota}}</td>
                </tr>
            @endforeach
        </table>
        <div class="page_break"></div>
    </div>
    
    <div class="container">
        <h2 class="text-center">Inaptos</h2>
        <table>
            <tr>
              <th>Matrícula</th>
              <th>Nome</th>
              <th>Cargo</th>
              <th>Nota</th>
            </tr>
            @foreach($inaptos as $i => $inapto)
                <tr>
                    <td>{{$inapto->matricula}}</td>
                    <td>{{$inapto->nome}}</td>
                    <td>{{$inapto->cargo_desc}}</td>
                    <?php $nota_atual = $avaliacoesInaptos->where('matricula',$inapto->matricula)->first(); ?>
                    <td>{{$nota_atual->nota}}</td>
                </tr>
            @endforeach
        </table>
    </div>
    
    <div class="container">
        <div class="center" style="padding-top: 20%;">
            Data: {{$data}}<br>
            Poder Legislativo<br>
            Câmara Municipal de Palmas<br>
            Quadra 104 Norte (ACNE 11), Av. LO 02, Conjunto 01, Lote 08-A<br>
            CEP: 77.006-022<br>
            Palmas, TO
        </div>
    </div>
</body>
</html>