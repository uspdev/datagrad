<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\ArquivoController;
use App\Http\Controllers\GraduacaoController;
use App\Http\Controllers\DisciplinaController;
use App\Http\Controllers\ConfiguracaoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::get('/', function () {
    return view('welcome');
});

# Graduação
Route::get('pessoas/{codpes}', [GraduacaoController::class, 'pessoa'])->name('pessoas.show');

Route::get('graduacao/relatorio/gradehoraria', [GraduacaoController::class, 'relatorioGradeHoraria'])->name('graduacao.relatorio.gradehoraria');
Route::post('graduacao/relatorio/gradehoraria', [GraduacaoController::class, 'relatorioGradeHoraria'])->name('graduacao.relatorio.gradehoraria.post');

Route::get('graduacao/relatorio/sintese', [GraduacaoController::class, 'relatorioSintese'])->name('graduacao.relatorio.sintese');
Route::post('graduacao/relatorio/sintese', [GraduacaoController::class, 'relatorioSintese'])->name('graduacao.relatorio.sintese.post');

Route::get('graduacao/relatorio/complementar', [GraduacaoController::class, 'relatorioComplementar'])->name('graduacao.relatorio.complementar');
Route::post('graduacao/relatorio/complementar', [GraduacaoController::class, 'relatorioComplementar'])->name('graduacao.relatorio.complementar.post');

Route::get('graduacao/relatorio/cargadidatica', [GraduacaoController::class, 'cargaDidatica'])->name('graduacao.relatorio.cargadidatica');
Route::post('graduacao/relatorio/cargadidatica', [GraduacaoController::class, 'cargaDidatica'])->name('graduacao.relatorio.cargadidatica.post');

Route::get('graduacao/relatorio/evasao', [GraduacaoController::class, 'relatorioEvasao'])->name('graduacao.relatorio.evasao');
Route::post('graduacao/relatorio/evasao', [GraduacaoController::class, 'relatorioEvasao'])->name('graduacao.relatorio.evasao.post');

Route::get('graduacao/relatorio/turma', [GraduacaoController::class, 'relatorioTurma'])->name('graduacao.relatorio.turma');
Route::post('graduacao/relatorio/turma', [GraduacaoController::class, 'relatorioTurma'])->name('graduacao.relatorio.turma.post');

Route::get('graduacao/cursos', [GraduacaoController::class, 'cursos'])->name('graduacao.cursos');
Route::get('graduacao/cursos/{codcur}/{codhab}/gradeCurricular', [GraduacaoController::class, 'gradeCurricular'])->name('graduacao.gradeCurricular');
Route::get('graduacao/cursos/{codcur}/{codhab}/turmas', [GraduacaoController::class, 'turmas'])->name('graduacao.turmas');
Route::post('graduacao/cursos/{codcur}/{codhab}/turmas', [GraduacaoController::class, 'turmas'])->name('graduacao.turmas.post');

Route::get('disciplinas/ajuda', [DisciplinaController::class, 'ajuda'])->name('disciplinas.ajuda');

Route::get('disciplinas/validar-codigo', [DisciplinaController::class, 'validarCodigo'])->name('disciplinas.validar-codigo');

Route::get('disciplinas/{coddis}/preview-html', function ($coddis) {
    // vamos manter para compatibilidade retroativa
    return redirect()->route('disciplinas.preview', ['coddis' => $coddis]);
});
Route::get('disciplinas/{coddis}/preview', [DisciplinaController::class, 'preview'])->name('disciplinas.preview');

Route::match(['get', 'post'], 'disciplinas/bibliografia', [DisciplinaController::class, 'bibliografia'])
    ->name('disciplinas.bibliografia');

Route::get('disciplinas/{coddis}/download', [DisciplinaController::class, 'downloadPdf'])->name('disciplinas.pdf');
Route::resource('disciplinas', DisciplinaController::class)->parameters(['disciplinas' => 'coddis']);

Route::get('arquivos/download', [ArquivoController::class, 'download'])->name('arquivos.download');

Route::resource('/roles', RoleController::class);
Route::resource('/cursos', CursoController::class);

Route::get('graduacao/relatorio/carga-acumulada', [GraduacaoController::class, 'relatorioCargaHorariaAcumulada'])->name('graduacao.relatorio.carga-acumulada');
Route::post('graduacao/relatorio/carga-acumulada', [GraduacaoController::class, 'relatorioCargaHorariaAcumulada'])->name('graduacao.relatorio.carga-acumulada.post');

Route::get('graduacao/horarios', [GraduacaoController::class, 'gradeHorarios'])->name('graduacao.horarios');
Route::post('graduacao/horarios', [GraduacaoController::class, 'gradeHorarios'])->name('graduacao.horarios.post');

Route::get('graduacao/relatorio_pecg', [GraduacaoController::class, 'relatorioPecg'])->name('graduacao.relatorio_pecg');
Route::post('graduacao/relatorio_pecg', [GraduacaoController::class, 'relatorioPecg'])->name('graduacao.relatorio_pecg.post');

# Configurações do Sistema
Route::get('configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');
Route::post('configuracoes/gotenberg/teste', [ConfiguracaoController::class, 'testarGotenberg'])->name('configuracoes.gotenberg.teste');
Route::get('configuracoes/gotenberg/pdf-teste', [ConfiguracaoController::class, 'pdfTeste'])->name('configuracoes.gotenberg.pdf-teste');

Route::get('graduacao/relatorio/encerramento-matricula', [GraduacaoController::class, 'relatorioEncerramentosDeMatricula'])->name('graduacao.relatorio.encerramento-matricula');
Route::post('graduacao/relatorio/encerramento-matricula', [GraduacaoController::class, 'relatorioEncerramentosDeMatricula'])->name('graduacao.relatorio.encerramento-matricula.post');

Route::get('graduacao/relatorio/baixo-rendimento', [GraduacaoController::class, 'relatorioBaixoRendimento'])->name('graduacao.relatorio.baixo-rendimento');
Route::post('graduacao/relatorio/baixo-rendimento', [GraduacaoController::class, 'relatorioBaixoRendimento'])->name('graduacao.relatorio.baixo-rendimento.post');

Route::get('graduacao/relatorio/prazo-maximo', [GraduacaoController::class, 'relatorioPrazoMaximo'])->name('graduacao.relatorio.prazo-maximo');
Route::post('graduacao/relatorio/prazo-maximo', [GraduacaoController::class, 'relatorioPrazoMaximo'])->name('graduacao.relatorio.prazo-maximo.post');

Route::get('graduacao/relatorio/enade', [GraduacaoController::class, 'relatorioEnade'])->name('graduacao.relatorio.enade');
Route::post('graduacao/relatorio/enade', [GraduacaoController::class, 'relatorioEnade'])->name('graduacao.relatorio.enade.post');

Route::get('graduacao/relatorio/transferencias', [GraduacaoController::class, 'relatorioTransferencias'])->name('graduacao.relatorio.transferencias');
Route::post('graduacao/relatorio/transferencias', [GraduacaoController::class, 'relatorioTransferencias'])->name('graduacao.relatorio.transferencias.post');