<?php

namespace App\Repositories;

use App\Interfaces\AssessorPublicoInterface;
use App\Models\AssessorPublico;
use App\Models\AvaliacaoAnual;
use App\Models\AvaliacaoChefe;
use App\Models\Questao;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AssessorPublicoRepository implements AssessorPublicoInterface
{
    private $model;

    public function __construct(AssessorPublico $model)
    {
        $this->model = $model;
    }

    public function getDadosServidor(int $id)
    {
        $servidor = $this->model->getDadosServidor($id);
        $this->model->close();
        return $servidor;
    }

    public function getDadosServidores()
    {
        $servidores = $this->model->getDadosServidores();
        $this->model->close();
        return $servidores;
    }

    public function getAptosVertical()
    {
        $servidores = $this->model->getAptosVertical();
        $this->model->close();
        return $servidores;
    }

    public function getAvaliados(array $aptos, array $inaptos)
    {
        $servidores = $this->model->getAvaliados($aptos, $inaptos);
        $this->model->close();
        return $servidores;
    }

    public function getAptos(array $aptos)
    {
        $aptos = $this->model->getServidoresByArray($aptos);
        $this->model->close();
        return $aptos;   
    }

    public function getInaptos(array $inaptos)
    {
        //dd($inaptos);
        $inaptos = $this->model->getServidoresByArray($inaptos);
        $this->model->close();
        return $inaptos;   
    }

	public function storePassword(String $matricula, String $senha, $chefe)
    {
        if($chefe)
            $this->model->storePassword($matricula,$senha,$chefe = true);
        else
            $this->model->storePassword($matricula,$senha, $chefe = false);

        $this->model->close();
    }

    public function getChefe(int $id)
    {
        $chefe = $this->model->getChefe($id);
        $this->model->close();
        return $chefe;
    }

    public function autenticar(String $matricula, String $senha)
    {
        $chefe = $this->model->checkChefeAuth($matricula);

        if($chefe->COUNT === 1)
        {
            $usuario_db = $this->model->getChefeAuth($matricula);
            $chefe = 1;
        }else
        {
            $usuario_db = $this->model->getServidorAuth($matricula);
            $chefe = 0;
        }

        
        $registrado = $usuario_db->REGISTRADO;

        if(Hash::check($senha,$usuario_db->SENHA))
        {
            $usuario = new User(['nome' => $usuario_db->NOME, 'matricula' => $usuario_db->MATRICULA], false);
            $usuario->registrado = $registrado;
            $usuario->chefe = $chefe;
            if($chefe == 1)
                $usuario->cargo = $usuario_db->CARGO;

            $this->model->close();
            //dd($usuario);
            return $usuario;
        }else
        {
            return null;
        }
    }

    public function respostasServidor(String $matricula)
    {
        $avaliacao = AvaliacaoAnual::where('matricula', $matricula)->first();
        $q1 = Questao::where('ano','=','2022')->where('questao','=','1')->first();
        $q2 = Questao::where('ano','=','2022')->where('questao','=','2')->first();
        $q3 = Questao::where('ano','=','2022')->where('questao','=','3')->first();//->where('q1','=',$dados['q1']);
        $q4 = Questao::where('ano','=','2022')->where('questao','=','4')->first();
        $q5 = Questao::where('ano','=','2022')->where('questao','=','5')->first();
        $q6 = Questao::where('ano','=','2022')->where('questao','=','6')->first();
        $q7 = Questao::where('ano','=','2022')->where('questao','=','7')->first();
        $q8 = Questao::where('ano','=','2022')->where('questao','=','8')->first();
        $q9 = Questao::where('ano','=','2022')->where('questao','=','9')->first();
        $q10 = Questao::where('ano','=','2022')->where('questao','=','10')->first();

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

    public function usuarioRegistrado(String $matricula)
    {
        $registrado = $this->model->checarUsuarioRegistrado($matricula);
        $this->model->close();
        return $registrado;
    }

    public function primeiroRegistro(String $matricula)
    {
        $registrado = $this->model->primeiroRegistro($matricula);
        $this->model->close();
        return $registrado;
    }

    public function getServidoresPorChefe(int $id)
    {
        $servidores = $this->model->getDadosServidoresPorChefe($id);
        $this->model->close();
        return $servidores;
    }

    public function storeAvaliacaoChefe(int $matricula, int $parecer, $justificativa, int $chefe)
    {
        $resultado = $this->model->storeAvaliacaoChefe($matricula);
        $this->model->close();

        $avaliacaoChefe = new AvaliacaoChefe();
        $avaliacaoChefe->ano = 2022;
        $avaliacaoChefe->updated_by_matricula = $chefe;
        $avaliacaoChefe->apto = $parecer;
        $avaliacaoChefe->matricula = $matricula;
        $avaliacaoChefe->chefe = $chefe;
        if($justificativa !== "" || $justificativa != null)
            $avaliacaoChefe->justificativa = $justificativa;
        
        $avaliacaoChefe->save();

        return $avaliacaoChefe;
    }

    public function getServidoresAvaliadosFinalizado()
    {
        $matriculas = AvaliacaoAnual::where('finalizada',1)->pluck('matricula')->toArray();
        $servidores = $this->model->getDadosServidoresAvaliados($matriculas);
        $this->model->close();
        return $servidores;
    }
    public function getServidoresAvaliadosVerticalFaltaCOPAD()
    {
        $matriculas = AvaliacaoAnual::where('finalizada',0)->pluck('matricula')->toArray();
        if($matriculas)
            $servidores = $this->model->getDadosServidoresAvaliadosVertical($matriculas);
        else
            $servidores = null;
            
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

    public function getAptosHorizontal()
    {
        $matriculas = AvaliacaoAnual::pluck('matricula')->toArray();
        //dd($matriculas);
        //$aptos = $this->assessor->getAptos($aptos);
        $servidores = $this->model->getDadosServidoresAvaliadosHorizontal($matriculas);
        $this->model->close();
        return $servidores;
    }


    public function teste()
    {
        $this->model->teste();
    }
}