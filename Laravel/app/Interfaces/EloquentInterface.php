<?php

namespace App\Interfaces;

interface EloquentInterface
{
    public function getDadosServidor(int $id);
	public function getServidoresPorChefe(int $id);
	public function getServidoresQueFizeramAvaliacaoPorChefe(int $id);
	public function getDadosServidores();
	public function getServidoresAvaliadosFinalizado();
	public function getServidoresAvaliadosVertical();
	public function getAptosHorizontal();
	public function getAptosVertical();
	public function getAvaliados(array $aptos, array $inaptos);
	public function getAptos(array $aptos);
	public function getAptosPorMes();
	public function getInaptos(array $inaptos);
	public function getInaptosPorMes(array $inaptos);
	public function storeAvaliacaoChefe(int $matricula, int $apto, $justificativa, $chefe, $nota);
	public function getChefe(int $id);
	public function respostasServidor(String $matricula);
	public function registrarSenha(String $matricula, String $senha);
	public function usuarioRegistrado(String $matricula);
	public function getAptidaoServidores();
	public function habilitarAptidaoServidor(String $matricula, int $aptidao);
	public function finalizarAvaliacaoCopad(String $matricula, int $aptidao);
	public function checarAvaliacao(String $matricula);
	public function getAvaliacao(String $matricula);
	public function getUsers();
	public function habilitarMembroCopad(String $matricula, int $membro);
	public function habilitarChefe(String $matricula, int $chefe);
	public function habilitarAdmin(String $matricula, int $admin);
	public function registrarUsuario(array $usuario);
	public function registrarChefe(array $chefe);
}