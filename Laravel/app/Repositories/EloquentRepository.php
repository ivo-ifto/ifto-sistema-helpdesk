<?php

namespace App\Repositories;

use App\Interfaces\EloquentInterface;
use App\Models\AvaliacaoAnual;
use App\Models\Avaliacao;
use App\Models\AvaliacaoChefe;
use App\Models\Questao;
use App\Models\User;
use App\Models\Chefe;
use App\Models\Arquivo;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Carbon\Carbon;
use DB;

class EloquentRepository implements EloquentInterface
{
    public function finalizarAvaliacaoCopad($matricula,$aptidao)
    {
        $ano = $date = Carbon::now()->format('Y');
        $avaliacao = AvaliacaoAnual::where('ano',$ano)->where('matricula',$matricula)->first();

        $avaliacao->apto = $aptidao;
        $avaliacao->finalizada = 1;
        $avaliacao->save();

        return $avaliacao;
    }

    public function getServidoresAvaliadosVerticalFaltaCOPAD()
    {
        $ano = $date = Carbon::now()->format('Y');
        $matriculas = AvaliacaoAnual::where('finalizada',null)->where('ano',$ano)->pluck('matricula')->toArray();
 
        if(!empty($matriculas))
            $servidores = Avaliacao::where('apto',1)->where('ano',$ano)->whereIn('matricula',$matriculas)->orderBy('nome')->get();
        else
            $servidores = null;

        return $servidores;
    }

    
    public function habilitarAptidaoServidor(String $matricula, int $aptidao)
    {
        $ano = $date = Carbon::now()->format('Y');
        $avaliacao = Avaliacao::where('ano',$ano)->where('matricula',$matricula)->first();
        $avaliacao->apto = $aptidao;
        $avaliacao->save();

        return $avaliacao; 
    }

    public function getAptidaoServidores()
    {
        $ano = $date = Carbon::now()->format('Y');
        $aptidao = Avaliacao::where('ano',$ano)->orderBy('nome')->get();
        return $aptidao;   
    } 

    public function getServidoresPorChefe(int $id)
    {
        $ano = $date = Carbon::now()->format('Y');
        $servidores = Avaliacao::where('matricula_resp',$id)
                                ->where('avaliado',0)->where('apto', '>', 0)->where('ano',$ano)->get();
        return $servidores;
    }

    /*
    *   Função que retorna os servidores que já fizeram a avaliação geral e precisam ser avaliados pelo chefe.
    *
    */
    public function getServidoresQueFizeramAvaliacaoPorChefe(int $id)
    {
        $ano = $date = Carbon::now()->format('Y');
        $avaliacoes = AvaliacaoAnual::where('ano',$ano)->pluck('matricula')->toArray();
        $servidores = Avaliacao::whereIn('matricula', $avaliacoes)
                                ->where('matricula_resp',$id)
                                ->where('avaliado',0)->where('apto', '>', 0)->where('ano',$ano)->get();
        return $servidores;
    }


    public function getAptos(array $aptos)
    {
        $ano = $date = Carbon::now()->format('Y');
        $aptos = Avaliacao::where('avaliado',1)->where('ano',$ano)->whereIn('matricula',$aptos)->orderBy('nome')->get();
        return $aptos;   
    }

    /*
    *   Função que retorna a lista de servidores aptos que enviaram os arquivos para a COPAD
    */
    public function getAptosPorMes()
    {
        $ano = $date = Carbon::now()->format('Y');
        $mes = $date = Carbon::now()->format('m');
        //\DB::enableQueryLog(); // Enable query log SELECTED
        $matriculas_pdf_enviado = Arquivo::whereYear('created_at', $ano)->whereMonth('created_at', $mes)->distinct()
                    ->pluck('updated_by_matricula')->toArray();
        return $matriculas_pdf_enviado;   
    }

    public function getInaptos(array $inaptos)
    {
        $ano = $date = Carbon::now()->format('Y');
        $inaptos = Avaliacao::where('avaliado',1)->whereIn('matricula',$inaptos)->orderBy('nome')->get();
        return $inaptos;   
    }

    public function getInaptosPorMes(array $inaptos)
    {
        $ano = $date = Carbon::now()->format('Y');
        $inaptos = Avaliacao::where('avaliado',1)->whereIn('matricula',$inaptos)->orderBy('nome')->get();
        return $inaptos;   
    }

    public function getAptosVertical()
    {
        $ano = $date = Carbon::now()->format('Y');
        $servidores = Avaliacao::where('apto',1)->where('ano',$ano)->orderBy('nome')->get(['matricula','nome','cargo_desc']); 
        return $servidores;
    }

    public function getAptosHorizontal()
    {
        $ano = $date = Carbon::now()->format('Y');
        $servidores = Avaliacao::where('apto',2)->where('ano',$ano)->orderBy('nome')->get(['matricula','nome','cargo_desc']); 
        return $servidores;
    }

    public function registrarSenha(String $matricula, String $senha)
    {
        $user = User::where('matricula', $matricula)->first();
        $user->senha = Hash::make($senha);
        $user->save();
        return true;
    }

    public function getDadosServidor(int $matricula)
    {
        $ano = $date = Carbon::now()->format('Y');
        $dados = Avaliacao::where('matricula', $matricula)->where('ano',$ano)->first();
        return $dados;
    }

    public function getChefe(int $matricula)
    {
        $dados = Chefe::where('matricula', $matricula)->first();
        return $dados;
    }


    public function getDadosServidores()
    {
        $servidores = $this->model->getDadosServidores();
        $this->model->close();
        return $servidores;
    }

    public function getAvaliados(array $aptos, array $inaptos)
    {
        $servidores = $this->model->getAvaliados($aptos, $inaptos);
        $this->model->close();
        return $servidores;
    }

    public function respostasServidor(String $matricula)
    {
        $ano = Carbon::now()->format('Y');
        
        $avaliacao = AvaliacaoAnual::where('matricula', $matricula)->where('ano', $ano)->first();
        //dd($avaliacao);
        $q1 = Questao::where('ano','=',$ano)->where('questao','=','1')->first();
        $q2 = Questao::where('ano','=',$ano)->where('questao','=','2')->first();
        $q3 = Questao::where('ano','=',$ano)->where('questao','=','3')->first();//->where('q1','=',$dados['q1']);
        $q4 = Questao::where('ano','=',$ano)->where('questao','=','4')->first();
        $q5 = Questao::where('ano','=',$ano)->where('questao','=','5')->first();
        $q6 = Questao::where('ano','=',$ano)->where('questao','=','6')->first();
        $q7 = Questao::where('ano','=',$ano)->where('questao','=','7')->first();
        $q8 = Questao::where('ano','=',$ano)->where('questao','=','8')->first();
        $q9 = Questao::where('ano','=',$ano)->where('questao','=','9')->first();
        $q10 = Questao::where('ano','=',$ano)->where('questao','=','10')->first();

        $questoes = array();

        $questoes['q1'] = $q1[$avaliacao->q1];
        $questoes['q2'] = $q2[$avaliacao->q2];
        $questoes['q3'] = $q3[$avaliacao->q3];
        $questoes['q4'] = $q4[$avaliacao->q4];
        $questoes['q5'] = $q5[$avaliacao->q5];
        $questoes['q6'] = $q6[$avaliacao->q6];
        $questoes['q7'] = $q7[$avaliacao->q7];
        $questoes['q8'] = $q8[$avaliacao->q8];
        $questoes['q9'] = $q9[$avaliacao->q9];
        $questoes['q10'] = $q10[$avaliacao->q10];
        
        return $questoes;
    }


    public function storeAvaliacaoChefe(int $matricula, int $parecer, $justificativa, $chefe, $nota)
    {
        $ano = Carbon::now()->format('Y');
        

        $avaliacao = Avaliacao::where('matricula',$matricula)->where('ano',$ano)->first();
        $avaliacao->avaliado = 1;
        $avaliacao->save();
        
        $nota = AvaliacaoAnual::where('matricula',$matricula)->where('ano',$ano)->value('nota');

        $avaliacaoChefe = new AvaliacaoChefe();
        $avaliacaoChefe->ano = $ano;
        $avaliacaoChefe->updated_by_matricula = $chefe;
        $avaliacaoChefe->apto = $parecer;
        $avaliacaoChefe->matricula = $matricula;
        $avaliacaoChefe->chefe = $chefe;
        $avaliacaoChefe->nota = $nota;
        if($justificativa !== "" || $justificativa != null)
            $avaliacaoChefe->justificativa = $justificativa;

        $avaliacaoChefe->save();

        //depois
        //$avaliacaoChefe->nome = Users::where('matricula', $matricula)->get(['name'])->first();

        return $avaliacaoChefe;
    }

    public function getServidoresAvaliadosFinalizado()
    {
        $matriculas = AvaliacaoAnual::where('finalizada',1)->pluck('matricula')->toArray();
        $servidores = $this->model->getDadosServidoresAvaliados($matriculas);
        $this->model->close();
        return $servidores;
    }

    public function getServidoresAvaliadosVertical()
    {
        $matriculas = AvaliacaoAnual::pluck('matricula')->toArray();
        if($matriculas)
            $servidores = $this->model->getDadosServidoresAvaliadosVertical($matriculas);
        else
            $servidores = null;
            
        $this->model->close();
        return $servidores;
    }


    public function usuarioRegistrado(String $matricula)
    {
        $registrado = $this->model->checarUsuarioRegistrado($matricula);
        $this->model->close();
        return $registrado;
    }

    public function registrarUsuario(array $user)
    {
        $usuario = new User(['name' => $user['nome'], 'matricula' => $user['matricula'],'senha' => $user['senha']], false);
        $usuario->admin = $user['admin'] == true ? 1 : 0;
        $usuario->chefe =  0; 
        $usuario->copad = $user['copad'] == true ? 1 : 0;
        $usuario->save();

        return $usuario;
    }

    public function registrarChefe(array $chefe)
    {
        DB::beginTransaction();

        try
        {
            $usuario = new User(['name' => $chefe['nome'], 'matricula' => $chefe['matricula'],'senha' => $chefe['senha']], false);
            $usuario->chefe = 1;
            $usuario->save();

            $chefe = new Chefe(['nome' => $chefe['nome'], 'matricula' => $chefe['matricula'],'cpf' => $chefe['cpf'],'cargo' => $chefe['cargo'],'lotacao' => $chefe['lotacao']], false);
            $chefe->ano = Carbon::now()->format('Y');
            $chefe->save();
        }catch(\Exception $e)
        {
            DB::rollback();
            throw $e;
        }

        DB::commit();
    }

    public function getAvaliacao(String $matricula)
    {
        $ano = $date = Carbon::now()->format('Y');
        $avaliacao = Avaliacao::where('ano',$ano)->where('matricula',$matricula)->first();
        return $avaliacao;
    }


    public function checarAvaliacao(String $matricula)
    {
        $ano = $date = Carbon::now()->format('Y');
        $avaliacaoAnual = AvaliacaoAnual::where('ano',$ano)->where('matricula',$matricula)->first();
        
        $avaliacao = Avaliacao::where('ano',$ano)->where('matricula',$matricula)->first();
                                    //Solução momentânia do problema:
        if($avaliacaoAnual == null /*&& ($avaliacao->apto == 2 || $avaliacao->apto == 1)*/)
        {
            $dados = [ 'apto' => 1 ];
        }else
        {
            $dados = [ 'apto' => 0 ];
        }

        return $dados;
    }

    public function getUsers()
    {
        $users = User::orderBy('name')->get();
        return $users;   
    }

    public function habilitarMembroCopad(String $matricula, int $membro)
    {
        $user = User::where('matricula', $matricula)->first();
        $user->copad = $membro;
        $user->save();
        return $user;
    }
    public function habilitarChefe(String $matricula, int $chefe)
    {
        $user = User::where('matricula', $matricula)->first();
        $user->chefe = $chefe;
        $user->save();
        return $user;
    }
    public function habilitarAdmin(String $matricula, int $admin)
    {
        $user = User::where('matricula', $matricula)->first();
        $user->admin = $admin;
        $user->save();
        return $user;
    }

}
