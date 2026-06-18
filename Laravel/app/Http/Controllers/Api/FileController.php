<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\EloquentInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Arquivo;
use App\Models\AvaliacaoAnual;
use App\Models\Avaliacao;
use App\Models\User;
use App\Mail\NovaAvaliacaoMail;
use Illuminate\Support\Facades\Mail;
use DateTimeZone;
use DB;

class FileController extends Controller
{
  private $eloquent;

  public function __construct(EloquentInterface $eloquent)
  {
      $this->eloquent = $eloquent;
  }

  public function email(Request $request)
  {
    $contatosCopad = User::where('copad', '1')->pluck('matricula');
    Mail::to('ivopontes@outlook.com')->send(new NovaAvaliacaoMail());
    Mail::to('juniorzm3@gmail.com')->send(new NovaAvaliacaoMail());
    Mail::to('josileideadvogada@gmail.com')->send(new NovaAvaliacaoMail());
    Mail::to('ana_montelo@hotmail.com')->send(new NovaAvaliacaoMail());
    Mail::to('demetrius.ac@hotmail.com')->send(new NovaAvaliacaoMail());
    Mail::to('fidelcostashow@gmail.com')->send(new NovaAvaliacaoMail());
  }

  public function showPDF(Request $request)
  {
    $ano = Carbon::now()->format('Y');
    $fileListFullPath = Storage::download('files/'.$ano.'/'.$request->servidor.'/'.$request->file.'.pdf');
    return $fileListFullPath;
  }

  public function arquivosVertical(Request $request)
  {
    $ano = Carbon::now()->format('Y');
    $fileListFullPath = Storage::files('files/'.$ano.'/'.$request->servidor);
  
    $fileList = [];
    $realPath = [];

    for($i=0; $i<count($fileListFullPath);$i++)
    {
      $pathString = str_replace('files/'.$ano.'/'.$request->servidor."/","",$fileListFullPath[$i]);
      $pathString = str_replace('.pdf.pdf','.pdf', $pathString);
      array_push($realPath,$fileListFullPath);
      array_push($fileList,$pathString);
    }

    $dados = $fileList;
    return response()->json(['payload' => $dados], 200);
  }

  public function relatorioAvaliacaoServidor(Request $request)
  {
    $dados = $request->all();
    $ano = Carbon::now()->format('Y');
    $questoes = $this->eloquent->respostasServidor($dados['matricula']);
    $usuario = $this->eloquent->getDadosServidor($dados['matricula']);

    $avaliacao = AvaliacaoAnual::where('matricula', $dados['matricula'])->where('ano', $ano)->first();
    $nota = $avaliacao->nota;
    $token = $avaliacao->token;

    $pdf = Pdf::loadView('pdf.avaliacao.servidor', compact(['questoes', 'usuario', 'nota', 'token']));

    return $pdf->stream('Relatório de Avaliação do Servidor.pdf');
  }

    /*
  * Relatório que retorna a lista de servidores que Fizeram avaliação independente de progressão
  *
  */
  public function relatorioCopadAvaliadosDepartamento()
  {
    $ano = Carbon::now()->format('Y');
    $mes = Carbon::now()->format('m');
    $data = Carbon::now()->format('d/m/Y');

    $resultado = DB::table('avaliacao')
                    ->select(['avaliacao.nome', 'avaliacao.matricula', 'avaliacao.cargo_desc', 'avaliacao_anual.nota', 'avaliacao_anual.updated_at', 'avaliacao_chefe.apto'])
                    ->where('avaliacao.ano', '=', $ano)
                    ->where('avaliacao_anual.ano', '=', $ano)
                    ->where('avaliacao_chefe.ano', '=', $ano)
                    ->join('avaliacao_anual', 'avaliacao.matricula', '=', 'avaliacao_anual.matricula')
                    ->join('avaliacao_chefe', 'avaliacao.matricula', '=', 'avaliacao_chefe.matricula')
                    ->get();

    $aptos = [];
    $inaptos = [];

    foreach($resultado as $avaliado)
    {
      $dateTime = Carbon::createFromFormat('Y-m-d H:i:s', $avaliado->updated_at);
      if($dateTime->month == $mes)
      {
        if($avaliado->apto == 1)
          array_push($aptos, $avaliado);
        else
          array_push($inaptos, $avaliado);
      }
    }




    


    $pdf = Pdf::loadView('pdf.copad.avaliados-departamento', compact(['aptos','inaptos','data']));
    return $pdf->stream('Relatório de Avaliação do Servidor.pdf');
  
  }

  /*
  * Relatório que retorna a lista de servidores que Fizeram avaliação e Foram avaliados pelo chefe
  * De Departamento.
  *
  */
  public function relatorioCopadAvaliadosXXX()
  {
    $ano = Carbon::now()->format('Y');
    $mes = Carbon::now()->format('m');


    $resultado = DB::table('avaliacao')
                    ->select(['avaliacao.nome', 'avaliacao.matricula', 'avaliacao.cargo_desc', 'avaliacao.lotacao', 'avaliacao_anual.nota', 'avaliacao_anual.updated_at'])
                    ->where('avaliacao.ano', '=', $ano)
                    ->join('avaliacao_anual', 'avaliacao.matricula', '=', 'avaliacao_anual.matricula')
                    ->get();

    $avaliados = [];
    $de = [];
    foreach($resultado as $avaliado)
    {
      $dateTime = Carbon::createFromFormat('Y-m-d H:i:s', $avaliado->updated_at);
      if($dateTime->month == $mes && $dateTime->year == $ano)
        array_push($avaliados, $avaliado);
    }



    $pdf = Pdf::loadView('pdf.copad.avaliados-departamento', compact(['aptos','inaptos','avaliacoesAptos','avaliacoesInaptos', 'data']));
    return $pdf->stream('Relatório de Avaliação do Servidor.pdf');
  
  }

  public function relatorioCopadAvaliadosVerticalFinalizado()
  {
    $data = Carbon::now()->format('d/m/Y');
    $ano = Carbon::now()->format('Y');
    $mes = Carbon::now()->format('m');

    $arquivos_enviados_por_mes = $this->eloquent->getAptosPorMes();


    $aptos = AvaliacaoAnual::whereIn('matricula',$arquivos_enviados_por_mes)->where('apto',1)->where('finalizada',1)->where('ano', $ano)
                            ->pluck('matricula')->toArray();


    $avaliacoesAptos = AvaliacaoAnual::where('apto',1)->where('finalizada',1)->where('ano', $ano)->whereIn('matricula',$arquivos_enviados_por_mes )
                                  ->get();

    $inaptos = AvaliacaoAnual::whereIn('matricula',$arquivos_enviados_por_mes)->where('apto',0)->where('finalizada',1)
                        ->pluck('matricula')->toArray();

    $avaliacoesInaptos = AvaliacaoAnual::where('apto',0)->where('finalizada',1)->where('ano', $ano)->whereIn('matricula',$arquivos_enviados_por_mes )
                            ->get();
    

    //dd(compact(['avaliacoesAptos']));
    //dd(compact(['avaliacoesInaptos']));
    if(count($aptos) > 0 || $aptos != null)
      $aptos = Avaliacao::whereIn('matricula',$aptos)->where('ano', $ano)->get(); //$this->eloquent->getAptos($aptos);
    if(count($inaptos) > 0 || $inaptos != null)
      $inaptos = Avaliacao::whereIn('matricula',$inaptos)->where('ano', $ano)->get(); // $this->eloquent->getInaptos($inaptos);

    //dd(compact(['aptos','inaptos']));

    $pdf = Pdf::loadView('pdf.copad.avaliados-vertical-copad', compact(['aptos','inaptos','avaliacoesAptos','avaliacoesInaptos', 'data']));
    return $pdf->stream('Relatório de Avaliação do Servidor.pdf');
  }

  public function relatorioCopadAvaliadosHorizontalFinalizado()
  {
    $data = Carbon::now()->format('d/m/Y');
    $ano = Carbon::now()->format('Y');
    //$ano = '2022';
    $aptos = AvaliacaoAnual::where('finalizada',1)->where('ano', $ano)
                            ->pluck('matricula')->toArray();

    $avaliacoes = AvaliacaoAnual::where('finalizada',1)->where('ano', $ano)->get();

    //dd(compact(['aptos','inaptos']));
    if(count($aptos) > 0 || $aptos != null)
      $aptos = $this->eloquent->getAptos($aptos);

    $pdf = Pdf::loadView('pdf.copad.avaliados-horizontal-copad', compact(['aptos','avaliacoes', 'data']));
    return $pdf->stream('Relatório de Avaliação do Servidor.pdf');
  }



  public function relatorioCopadAptosHorizontal()
  {
    $data = Carbon::now()->format('d/m/Y');
    $aptos = $this->eloquent->getAptosHorizontal();
    $pdf = Pdf::loadView('pdf.copad.aptos-horizontal', compact(['aptos', 'data']));
    return $pdf->stream('Relatório de Avaliação do Servidor.pdf');
  }

  public function relatorioCopadAptosVertical()
  {
    $data = Carbon::now()->format('d/m/Y');
    $aptos = $this->eloquent->getAptosVertical();
    $pdf = Pdf::loadView('pdf.copad.aptos-vertical', compact(['aptos', 'data']));
    return $pdf->stream('Relatório de Avaliação do Servidor.pdf');
  }


  public function store(Request $request)
  {
    //dd($request->certificados);
    if($request->certificados)
    {
      $arquivos = $request->certificados;
      $ano = $date = Carbon::now()->format('Y');
      //dd($arquivos);
      for($i=0; $i < count($arquivos); $i++)
      {
        $timestamp = Carbon::now()->timestamp;
        $nome = $timestamp.'_'.$arquivos[$i]->getClientOriginalName().'.'.$arquivos[$i]->getClientOriginalExtension();

        Storage::disk('local')->putFileAs(
          'files/'.$ano.'/'.$request->matricula,
          $arquivos[$i],
          $nome
        );

        $arquivo = new Arquivo();
        $arquivo->nome = $nome;
        $arquivo->updated_by_matricula = $request->matricula;
        $arquivo->save();
      }
    }


    return response()->json(['success' => 'You have successfully uploaded an image'], 200);
  }



  public function mural()
  {
    dd(Arquivo::all());

    $fileListFullPath = Storage::files('mural/');
    $fileList = [];
    

    for($i=0; $i<count($fileListFullPath);$i++)
    {
      $pathString = str_replace('mural/',"",$fileListFullPath[$i]);
      array_push($fileList,$pathString);
    }
    $dados = $fileList;
    return response()->json(['payload' => $dados], 200);
  }

  public function showMuralPDF(Request $request)
  {
    $fileListFullPath = Storage::download('mural/'.$request->file);

    return $fileListFullPath;
  }

}