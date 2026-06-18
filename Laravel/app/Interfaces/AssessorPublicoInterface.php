<?php

namespace App\Interfaces;

interface AssessorPublicoInterface
{
    public function getDadosServidor(int $id);
	public function getServidoresPorChefe(int $id);
	public function getDadosServidores();
	public function getServidoresAvaliadosFinalizado();
	public function getServidoresAvaliadosVertical();
	public function getAptosHorizontal();
	public function getAptosVertical();
	public function getAvaliados(array $aptos, array $inaptos);
	public function getAptos(array $aptos);
	public function getInaptos(array $inaptos);
	public function storeAvaliacaoChefe(int $matricula, int $apto, $justificativa, int $chefe);
	public function storePassword(String $matricula,String $senha, $chefe);
	public function getChefe(int $id);
	public function autenticar(String $matricula, String $senha);
	public function respostasServidor(String $matricula);
	public function registrarSenha(String $matricula, String $senha);
	public function registrarSenhaChefe(String $matricula, String $senha);
	public function usuarioRegistrado(String $matricula);
	public function primeiroRegistro(String $matricula);
	public function teste();
}