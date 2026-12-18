<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AreaModalidadeController;
use App\Http\Controllers\AreaTematicaController;
use App\Http\Controllers\ArquivoController;
use App\Http\Controllers\AtribuicaoController;
use App\Http\Controllers\AtribuirBolsistaController;
use App\Http\Controllers\AvaliacaoRelatorioController;
use App\Http\Controllers\AvaliadorController;
use App\Http\Controllers\ComissaoController;
use App\Http\Controllers\CoordenadorComissaoController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\GerenciarParticipantesController;
use App\Http\Controllers\GrandeAreaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NaturezaController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\ObjetivoDeDesenvolvimentoSustentavelController;
use App\Http\Controllers\ParticipanteController;
use App\Http\Controllers\PlanoTrabalhoController;
use App\Http\Controllers\ProponenteController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\RevisorController;
use App\Http\Controllers\SubAreaController;
use App\Http\Controllers\TrabalhoController;
use App\Http\Controllers\UserController;
use App\Notifications\SubmissaoNotification;
use App\Trabalho;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;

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
Route::get('/email', function (Request $request) {
    $id = Trabalho::find(9)->id;
    Notification::send(Auth::user(), new SubmissaoNotification($id));

    return 'Ok';
    // Auth::user()->notify(new SubmissaoTrabalho('teste'));
});

Route::get('/baixarModeloAvaliacao', [AdministradorController::class, 'baixarModeloAvaliacao'])->name('baixarModelo');
Route::get('/', [UserController::class, 'index'])->name('home-user');
Route::get('/', [UserController::class, 'inicial'])->name('inicial');
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('verified');

Route::get('/evento/visualizar/naologado/{id}', [EventoController::class, 'showNaoLogado'])->name('evento.visualizarNaoLogado');
Route::get('/editais/home', [EventoController::class, 'index'])->name('coord.home');
Route::get('/perfil', [UserController::class, 'perfil'])->name('perfil');
Auth::routes(['verify' => true]);

//Rota para avaliador atualizar perfil, deixando de ser usuario temporario
Route::post('/perfil-usuario', [UserController::class, 'editarPerfil'])->name('perfil.edit')->middleware(['auth', 'verified']);

Route::group(['middleware' => ['isTemp', 'auth', 'verified']], function () {
    Route::patch('/perfil/senha', [UserController::class, 'updatePassword'])->name('perfil.password.update');
    //######### Proponente  ########################################
    Route::get('/proponente/index', [ProponenteController::class, 'index'])->name('proponente.index');
    Route::get('/proponente/cadastro', [ProponenteController::class, 'create'])->name('proponente.create');
    Route::post('/proponente/cadastro', [ProponenteController::class, 'store'])->name('proponente.store');
    Route::get('/proponente/editais', [ProponenteController::class, 'editais'])->name('proponente.editais');
    Route::get('/projetos-submetidos', [ProponenteController::class, 'projetosDoProponente'])->name('proponente.projetos');
    Route::get('/projetos-edital/{id}', [ProponenteController::class, 'projetosEdital'])->name('proponente.projetosEdital')->middleware('auth');
    Route::post('/proponente/edital/{edital_id}/projeto/{projeto_id}/solicitar_desligamento/{participante_id}', [ProponenteController::class, 'solicitarDesligamento'])->name('proponente.solicitar.desligamento');

    //######## Rotas Avaliador  ####################################
    Route::prefix('avaliacaoRelatorio')->name('avaliacaoRelatorio.')->group(function () {
        Route::post('/atribuirAvaliadorPlano', [AvaliacaoRelatorioController::class, 'atribuicaoAvaliador'])->name('atribuicao.avaliador')->middleware('checkRoles:coordenador,administrador');
        Route::get('/removerAvaliadorPlano/{id}', [AvaliacaoRelatorioController::class, 'removerAvaliador'])->name('remover.avaliador')->middleware('checkRoles:coordenador,administrador');
    });
    Route::get('/trabalho/planos/avaliacaoRelatorio/{id}', [AvaliacaoRelatorioController::class, 'listarUserRelatorio'])->name('planos.avaliacoesUserRelatorio');
    Route::get('/trabalho/planos/avaliacaoApresentacao/{id}', [AvaliacaoRelatorioController::class, 'listarUserApresentacao'])->name('planos.avaliacoesUserApresentacao');
    Route::get('/trabalho/planos/avaliacoes/index', [AvaliacaoRelatorioController::class, 'index'])->name('planos.avaliacoes.index');
    Route::post('/trabalho/planos/avaliacoes/criaRelatorio', [AvaliacaoRelatorioController::class, 'criarRelatorio'])->name('planos.avaliacoesUser.criarRelatorio');
    Route::post('/trabalho/planos/avaliacoes/criaApresentacao', [AvaliacaoRelatorioController::class, 'criarApresentacao'])->name('planos.avaliacoesUser.criarApresentacao');

    Route::prefix('areaTematica')->name('areaTematica.')->group(function () {
        Route::get('/editar/{id}', [AreaTematicaController::class, 'edit'])->name('edit')->middleware('checkAdministrador');
        Route::post('/atualizar/{id}', [AreaTematicaController::class, 'update'])->name('atualizar')->middleware('checkAdministrador');
        Route::post('/excluir/{id}', [AreaTematicaController::class, 'destroy'])->name('deletar')->middleware('checkAdministrador');
        Route::post('/salvar', [AreaTematicaController::class, 'store'])->name('salvar')->middleware('checkAdministrador');
        Route::get('/nova', [AreaTematicaController::class, 'create'])->name('criar')->middleware('checkAdministrador');
    });

    Route::prefix('objetivoDeDenvolvimentoSustentavel')->name('objetivoDeDenvolvimentoSustentavel.')->group(function () {
        Route::get('/editar/{id}', [ObjetivoDeDesenvolvimentoSustentavelController::class, 'edit'])->name('edit')->middleware('checkAdministrador');
        Route::post('/atualizar/{id}', [ObjetivoDeDesenvolvimentoSustentavelController::class, 'update'])->name('atualizar')->middleware('checkAdministrador');
        Route::post('/excluir/{id}', [ObjetivoDeDesenvolvimentoSustentavelController::class, 'destroy'])->name('deletar')->middleware('checkAdministrador');
        Route::post('/salvar', [ObjetivoDeDesenvolvimentoSustentavelController::class, 'store'])->name('salvar')->middleware('checkAdministrador');
        Route::get('/novo', [ObjetivoDeDesenvolvimentoSustentavelController::class, 'create'])->name('criar')->middleware('checkAdministrador');
    });

    //######### Rotas Administrador #################################
    Route::get('/perfil-usuario', [UserController::class, 'minhaConta'])->name('user.perfil')->middleware(['auth', 'verified']);

    //######## Rotas Avaliador  ####################################
    Route::prefix('avaliador')->name('avaliador.')->group(function () {
        Route::get('/index', [AvaliadorController::class, 'index'])->name('index')->middleware('auth');
        Route::get('/trabalhos', [AvaliadorController::class, 'visualizarTrabalhos'])->name('visualizarTrabalho')->middleware('auth');
        Route::get('/planos', [AvaliadorController::class, 'listarPlanos'])->name('listarPlanos')->middleware('auth');
        Route::post('/parecer', [AvaliadorController::class, 'parecer'])->name('parecer')->middleware('auth');
        Route::post('/parecer/plano', [AvaliadorController::class, 'parecerPlano'])->name('parecer.plano')->middleware('auth');
        Route::get('/editais', [AvaliadorController::class, 'editais'])->name('editais')->middleware('auth');
        Route::post('/Enviarparecer', [AvaliadorController::class, 'enviarParecer'])->name('enviarParecer')->middleware('auth');
        Route::post('/Enviarparecer/plano', [AvaliadorController::class, 'enviarParecerPlano'])->name('enviarParecerPlano')->middleware('auth');
        Route::get('/Resposta', [AvaliadorController::class, 'conviteResposta'])->name('conviteResposta')->middleware('auth');

        Route::post('/parecerInterno', [AvaliadorController::class, 'parecerInterno'])->name('parecerInterno')->middleware('auth');
        Route::post('/EnviarparecerInterno', [AvaliadorController::class, 'enviarParecerInterno'])->name('enviarParecerInterno')->middleware('auth');

        Route::post('/parecerBarema', [AvaliadorController::class, 'parecerBarema'])->name('parecerBarema')->middleware('auth');
        Route::post('/EnviarparecerBarema', [AvaliadorController::class, 'enviarParecerBarema'])->name('enviarParecerBarema')->middleware('auth');

        Route::post('/parecerLink', [AvaliadorController::class, 'parecerLink'])->name('parecerLink')->middleware('auth');
        Route::post('/EnviarparecerLink', [AvaliadorController::class, 'enviarParecerLink'])->name('enviarParecerLink')->middleware('auth');
    });

    Route::get('/notificacao/listar', [NotificacaoController::class, 'listar'])->name('notificacao.listar')->middleware('auth');
    Route::get('/notificacao/lista', [NotificacaoController::class, 'listarTrab'])->name('notificacao.listarTrab')->middleware('auth');
    Route::get('/notificacao/ler/{id}', [NotificacaoController::class, 'ler'])->name('notificacao.ler');

    Route::get('/home/edital', [EventoController::class, 'index'])->name('visualizarEvento');

    // ######## rotas de teste #####################################

    Route::get('/coordenador/evento/detalhes', [EventoController::class, 'detalhes'])->name('coord.detalhesEvento');

    //####### Visualizar trabalhos do usuário ######################
    Route::get('/user/trabalhos', [UserController::class, 'meusTrabalhos'])->name('user.meusTrabalhos');

    //######### Cadastrar Comissão ###################################
    Route::post('/evento/cadastrarComissao', [ComissaoController::class, 'store'])->name('cadastrar.comissao');
    Route::post('/evento/cadastrarCoordComissao', [ComissaoController::class, 'coordenadorComissao'])->name('cadastrar.coordComissao');

    //######### rota downloadArquivo ################################
    Route::get('/downloadArquivo', [HomeController::class, 'downloadArquivo'])->name('download');

    //#########  Area do participante ###############################
    Route::get('/participante', [EventoController::class, 'areaParticipante'])->name('area.participante');
    Route::get('participante/editais', [ParticipanteController::class, 'editais'])->name('participante.editais');
    //######### Participante ########################################
    Route::get('/participante/index', [ParticipanteController::class, 'index'])->name('participante.index');
    Route::get('/participante/edital/{id}', [ParticipanteController::class, 'edital'])->name('participante.edital');

    //######### Plano de Trablho ########################################
    Route::prefix('/plano/trabalho')->name('plano.trabalho.')->group(function () {
        Route::get('/index/{evento_id}', [PlanoTrabalhoController::class, 'index'])->name('index');
        Route::get('/selecionar/{evento_id}', [PlanoTrabalhoController::class, 'selecionarPlanos'])->name('selecionarPlanos');
        Route::post('/atribuicao', [PlanoTrabalhoController::class, 'atribuicao'])->name('atribuicao');
    });

    //########## Area da comissao  ###################################
    Route::get('/comissoes', [EventoController::class, 'listComissao'])->name('comissoes');
    Route::get('/area/comissao', [EventoController::class, 'listComissaoTrabalhos'])->name('area.comissao');

    //###########  Deletar Comissão ###################################
    Route::delete('/evento/apagar-comissao/', [ComissaoController::class, 'destroy'])->name('delete.comissao');
    Route::post('/evento/numTrabalhos', [EventoController::class, 'numTrabalhos'])->name('trabalho.numTrabalhos');

    //##########  Area  ###########################################
    Route::post('/area/criar', [AreaController::class, 'store'])->name('area.store');

    //########### Deletar Area ######################################
    Route::delete('/area/deletar/{id}', [AreaController::class, 'destroy'])->name('area.delete');

    //#########  Deletar Revisores  ##############################
    Route::delete('/revisor/apagar', [RevisorController::class, 'destroy'])->name('revisor.delete');

    //######### AreaModalidade  ###################################
    Route::post('/areaModalidade/criar', [AreaModalidadeController::class, 'store'])->name('areaModalidade.store');

    //#########  Trabalho  ########################################
    Route::get('/trabalho/submeter/{id}', [TrabalhoController::class, 'index'])->name('trabalho.index');
    // Route::get(   '/trabalho/visualizar/{id}','TrabalhoController@show'                       )->name('trabalho.show');
    Route::post('/trabalho/novaVersao', [TrabalhoController::class, 'novaVersao'])->name('trabalho.novaVersao');
    Route::post('/trabalho/criar', [TrabalhoController::class, 'salvar'])->name('trabalho.store');
    Route::post('/trabalho/criarRascunho', [TrabalhoController::class, 'storeParcial'])->name('trabalho.storeParcial');
    Route::get('/edital/{id}/projetos', [TrabalhoController::class, 'projetosDoEdital'])->name('projetos.edital');
    Route::get('/projeto/visualizar/{id}', [TrabalhoController::class, 'show'])->name('trabalho.show');
    Route::get('/projeto/solicitarDeclaracao/{id}', [TrabalhoController::class, 'solicitarDeclaracao'])->name('trabalho.solicitarDeclaracao');
    Route::get('/projeto/{id}/editar', [TrabalhoController::class, 'edit'])->name('trabalho.editar');

    Route::post('/projeto/buscarUsuario', [TrabalhoController::class, 'buscarUsuario'])->name('trabalho.buscarUsuario');

    Route::post('/projeto/{id}/adicionarParticipante', [TrabalhoController::class, 'adicionarParticipante'])->name('trabalho.adicionarParticipante');
    Route::post('/projeto/{id}/atualizar', [TrabalhoController::class, 'update'])->name('trabalho.update');
    Route::get('/projeto/{id}/excluir', [TrabalhoController::class, 'destroy'])->name('trabalho.destroy');
    Route::get('/projeto/{id}/excluirParticipante', [TrabalhoController::class, 'excluirParticipante'])->name('trabalho.excluirParticipante')->middleware('checkAdministrador');
    Route::post('/projeto/{trabalho}/solicitarCertificado', [TrabalhoController::class, 'solicitarCertificado'])->name('trabalho.solicitarCertificado');
    Route::get('/projeto/exportar/{id}', [TrabalhoController::class, 'exportProjeto'])->name('exportar.projeto');
    Route::get('/projeto/substituirParticipante', [TrabalhoController::class, 'telaTrocaPart'])->name('trabalho.trocaParticipante');
    Route::get('/buscar-cpf', [UserController::class, 'buscarCpf']);
    Route::post('/projeto/substituirParticipante', [TrabalhoController::class, 'trocaParticipante'])->name('trabalho.infoTrocaParticipante');
    Route::get('/showSubstituicoes', [TrabalhoController::class, 'telaShowSubst'])->name('trabalho.telaAnaliseSubstituicoes')->middleware('checkRoles:coordenador,administrador');
    Route::post('/aprovarSubstituicao', [TrabalhoController::class, 'aprovarSubstituicao'])->name('trabalho.aprovarSubstituicao');
    Route::post('/aprovarProposta/{id}', [TrabalhoController::class, 'aprovarProposta'])->name('trabalho.aprovarProposta');

    //##########  Bolsas
    Route::get('/bolsas', [ParticipanteController::class, 'listarParticipanteEdital'])->name('bolsas.listar');
    Route::post('/bolsas/alteracao', [ParticipanteController::class, 'alterarBolsa'])->name('bolsa.alterar');

    //##########  Arquivar Projeto e Plano
    Route::get('/arquivar/projeto', [TrabalhoController::class, 'arquivar'])->name('projeto.arquivar');
    Route::get('/arquivar/plano', [ArquivoController::class, 'arquivar'])->name('arquivo.arquivar');

    //######### Imprimir Resultado | EXPORTAR RANKING #################################
    Route::get('/usuarios/showResultados/imprimir', [AdministradorController::class, 'imprimirResultados'])->name('resultados.gerar');
    Route::get('/exportar-ranking', [AdministradorController::class, 'exportarRanking'])->name('exportar.ranking');

    //##########  Relatórios
    Route::get('/projeto/planosTrabalho/{id}', [ArquivoController::class, 'listar'])->name('planos.listar');
    Route::post('/projeto/planosTrabalho/anexarRelatorio', [ArquivoController::class, 'anexarRelatorio'])->name('planos.anexar.relatorio');

    Route::get('/relatorioFinalPibex/formulario/{trabalho_id}', [RelatorioController::class, 'formRelatorioFinalPibex'])->name('relatorioFinalPibex.form');
    Route::post('/relatorioFinalPibex/formulario/salvar', [RelatorioController::class, 'salvarRelatorioFinalPibex'])->name('relatorioFinalPibex.salvar');
    Route::get('/relatorioFinalPibex/analisar/{relatorio_id}', [RelatorioController::class, 'analisarRelatorioFinalPibex'])->name('relatorioFinalPibex.analisar');
    Route::post('/relatorioFinalPibex/parecer/', [RelatorioController::class, 'parecerRelatorioFinalPibex'])->name('relatorioFinalPibex.parecer');
    Route::get('/relatorioFinalPibex/PDF/{relatorio_id}', [RelatorioController::class, 'gerarPDF'])->name('relatorioFinalPibex.gerarPDF');
    Route::get('/relatorios/download/{relatorio_id}', [RelatorioController::class, 'downloadAnexo'])->name('relatorioFinalPibex.downloadAnexo');

    Route::get('/relatorioFinalPibex/edit/parte1/{relatorio_id}', [RelatorioController::class, 'editRelatorioParte1'])->name('relatorioFinalPibex.editarParte1');
    Route::post('/relatorioFinalPibex/update/parte1', [RelatorioController::class, 'updateRelatorioParte1'])->name('relatorioFinalPibex.updateParte1');

    Route::get('/relatorioFinalPibex/edit/parte2/{relatorio_id}', [RelatorioController::class, 'editRelatorioParte2'])->name('relatorioFinalPibex.editarParte2');
    Route::post('/relatorioFinalPibex/update/parte2', [RelatorioController::class, 'updateRelatorioParte2'])->name('relatorioFinalPibex.updateParte2');

    Route::get('/relatorioFinalPibex/edit/parte3/{relatorio_id}', [RelatorioController::class, 'editRelatorioParte3'])->name('relatorioFinalPibex.editarParte3');
    Route::post('/relatorioFinalPibex/update/parte3', [RelatorioController::class, 'updateRelatorioParte3'])->name('relatorioFinalPibex.updateParte3');

    Route::get('/relatorioFinalPibex/edit/parte4/{relatorio_id}', [RelatorioController::class, 'editRelatorioParte4'])->name('relatorioFinalPibex.editarParte4');
    Route::post('/relatorioFinalPibex/update/parte4', [RelatorioController::class, 'updateRelatorioParte4'])->name('relatorioFinalPibex.updateParte4');


    Route::get('/relatorioFinalPibex/create/parte1/{trabalho_id}', [RelatorioController::class, 'createRelatorioParte1'])->name('relatorioFinalPibex.criarParte1');
    Route::post('/relatorioFinalPibex/store/parte1', [RelatorioController::class, 'storeRelatorioParte1'])->name('relatorioFinalPibex.storeParte1');

    Route::get('/relatorioFinalPibex/create/parte2/{relatorio_id}', [RelatorioController::class, 'createRelatorioParte2'])->name('relatorioFinalPibex.criarParte2');
    Route::post('/relatorioFinalPibex/store/parte2', [RelatorioController::class, 'storeRelatorioParte2'])->name('relatorioFinalPibex.storeParte2');

    Route::get('/relatorioFinalPibex/create/parte3/{relatorio_id}', [RelatorioController::class, 'createRelatorioParte3'])->name('relatorioFinalPibex.criarParte3');
    Route::post('/relatorioFinalPibex/store/parte3', [RelatorioController::class, 'storeRelatorioParte3'])->name('relatorioFinalPibex.storeParte3');

    Route::get('/relatorioFinalPibex/create/parte4/{relatorio_id}', [RelatorioController::class, 'createRelatorioParte4'])->name('relatorioFinalPibex.criarParte4');
    Route::post('/relatorioFinalPibex/store/parte4', [RelatorioController::class, 'storeRelatorioParte4'])->name('relatorioFinalPibex.storeParte4');


    //########## Documentação Complementar
    Route::get('/documentacaoComplementar', [ParticipanteController::class, 'listarParticipanteProjeto'])->name('docComplementar.listar');
    Route::post('/documentacaoComplementar/enviar', [ParticipanteController::class, 'atualizarDocComplementar'])->name('docComplementar.enviar');

    //#########  Atribuição  #######################################
    Route::get('/atribuir', [AtribuicaoController::class, 'distribuicaoAutomatica'])->name('distribuicao');
    Route::get('/atribuirPorArea', [AtribuicaoController::class, 'distribuicaoPorArea'])->name('distribuicaoAutomaticaPorArea');
    Route::post('/distribuicaoManual', [AtribuicaoController::class, 'distribuicaoManual'])->name('distribuicaoManual');
    Route::post('/removerAtribuicao', [AtribuicaoController::class, 'deletePorRevisores'])->name('atribuicao.delete');

    //##########  Revisores #########################################
    Route::post('/revisor/criar', [RevisorController::class, 'store'])->name('revisor.store');
    Route::get('/revisor/listarTrabalhos', [RevisorController::class, 'indexListarTrabalhos'])->name('revisor.listarTrabalhos');
    Route::post('/revisor/email', [RevisorController::class, 'enviarEmailRevisor'])->name('revisor.email');
    Route::post('/revisor/emailTodos', [RevisorController::class, 'enviarEmailTodosRevisores'])->name('revisor.emailTodos');

    //########## Rotas de download  de documentos ###########################
    Route::get('/baixar/anexo-projeto/{id}', [TrabalhoController::class, 'baixarAnexoProjeto'])->name('baixar.anexo.projeto');
    Route::get('/baixar/anexo-consu/{id}', [TrabalhoController::class, 'baixarAnexoConsu'])->name('baixar.anexo.consu');
    Route::get('/baixar/anexo-acao-afirmativa/{id}', [TrabalhoController::class, 'baixarAcaoAfirmativa'])->name('baixar.anexo.acao.afirmativa');
    Route::get('/baixar/anexo-carta-anuencia/{id}', [TrabalhoController::class, 'baixarCartaAnuencia'])->name('baixar.anexo.carta.anuencia');
    Route::get('/baixar/anexo-comite/{id}', [TrabalhoController::class, 'baixarAnexoComite'])->name('baixar.anexo.comite');
    Route::get('/baixar/anexo-justificativa/{id}', [TrabalhoController::class, 'baixarAnexoJustificativa'])->name('baixar.anexo.justificativa');
    Route::get('/baixar/anexo-lattes/{id}', [TrabalhoController::class, 'baixarAnexoLattes'])->name('baixar.anexo.lattes');
    Route::get('/baixar/anexo-planilha/{id}', [TrabalhoController::class, 'baixarAnexoPlanilha'])->name('baixar.anexo.planilha');
    Route::get('/baixar/plano-de-trabalho/{id}', [ArquivoController::class, 'baixarPlano'])->name('baixar.plano');
    Route::get('/baixar/anexoGrupoPesquisa/{id}', [TrabalhoController::class, 'baixarAnexoGrupoPesquisa'])->name('baixar.anexoGrupoPesquisa');
    Route::get('/baixar/anexo-temp/{eventoId}/{nomeAnexo}', [TrabalhoController::class, 'baixarAnexoTemp'])->name('baixar.anexo.temp');
    Route::get('/baixar/evento-temp/{nomeAnexo}', [TrabalhoController::class, 'baixarEventoTemp'])->name('baixar.evento.temp');
    Route::get('/baixar/modelo-evento-temp/{nomeAnexo}', [TrabalhoController::class, 'baixarModeloEventoTemp'])->name('baixar.modelo.evento.temp');
    Route::get('/baixar/documentosParticipante', [ParticipanteController::class, 'baixarDocumento'])->name('baixar.documentosParticipante');
    Route::get('/baixar/anexoDocExtra/{id}', [TrabalhoController::class, 'baixarAnexoDocExtra'])->name('baixar.anexo.docExtra');
    Route::get('/baixar/anexoSIPAC/{id}', [TrabalhoController::class, 'baixarAnexoSIPAC'])->name('baixar.anexo.SIPAC');
});

Route::get('/baixar/edital/{id}', [EventoController::class, 'baixarEdital'])->name('baixar.edital');
Route::get('/baixar/modelos/{id}', [EventoController::class, 'baixarModelos'])->name('baixar.modelos');

Route::prefix('usuarios')->name('admin.')->group(function () {
    Route::group(['middleware' => ['auth', 'verified', 'checkAdministrador']], function () {
        Route::get('/propostas/{id}/bolsista', [AtribuirBolsistaController::class, 'create'])->name('bolsista.create');
        Route::get('/propostas/{id}/participantes', [GerenciarParticipantesController::class, 'index'])->name('participantes.index');
        Route::patch('/propostas/{id}/participantes/{participanteId}', [GerenciarParticipantesController::class, 'update'])->name('participantes.update');
        Route::delete('/propostas/{id}/participantes/{participanteId}', [GerenciarParticipantesController::class, 'destroy'])->name('participantes.destroy');
        Route::post('/propostas/{id}/bolsista/buscar', [AtribuirBolsistaController::class, 'buscar'])->name('bolsista.buscar');
        Route::post('/propostas/{id}/bolsista', [AtribuirBolsistaController::class, 'store'])->name('bolsista.store');
    });
    //######### Rotas da administração dos usuários ####################
    Route::get('/home-admin', [AdministradorController::class, 'index'])->name('index')->middleware('checkAdministrador');
    Route::get('/usuarios', [AdministradorController::class, 'usuarios'])->name('usuarios')->middleware('checkAdministrador');
    Route::get('/novo', [AdministradorController::class, 'create'])->name('user.create')->middleware('checkAdministrador');
    Route::post('/salvar-novo', [AdministradorController::class, 'salvar'])->name('user.store')->middleware('checkAdministrador');
    Route::get('/editar/{id}', [AdministradorController::class, 'edit'])->name('user.edit')->middleware('checkAdministrador');
    Route::post('/editar/atualizar/{id}', [AdministradorController::class, 'update'])->name('user.update')->middleware('checkAdministrador');
    Route::post('/editar/deletar/{id}', [AdministradorController::class, 'destroy'])->name('user.destroy')->middleware('checkAdministrador');
    Route::get('/editais', [AdministradorController::class, 'editais'])->name('editais');
    Route::get('/atribuir', [AdministradorController::class, 'atribuir'])->name('atribuir');
    Route::get('/selecionarAvaliador', [AdministradorController::class, 'selecionar'])->name('selecionar');
    Route::get('/selecionarProjetos', [AdministradorController::class, 'projetos'])->name('projetos');
    Route::post('/adicionarAvalEvento', [AdministradorController::class, 'adicionar'])->name('adicionar');
    Route::post('/removerAvalEvento', [AdministradorController::class, 'remover'])->name('remover');
    Route::get('/removerProjAval', [AdministradorController::class, 'removerProjAval'])->name('removerProjAval');
    Route::post('/atribuirAvaliadorProjeto', [AdministradorController::class, 'atribuicaoProjeto'])->name('atribuicao.projeto');
    Route::post('/enviarConviteEAtribuirProjeto', [AdministradorController::class, 'enviarConviteEAtribuir'])->name('convite.atribuicao.projeto');
    Route::get('/reenviarConviteAtribuicaoProjeto', [AdministradorController::class, 'reenviarConviteAtribuicaoProjeto'])->name('reenviar.atribuicao.projeto');
    Route::post('/enviarConviteAvaliador', [AdministradorController::class, 'enviarConvite'])->name('enviarConvite');
    Route::post('/reenviarConviteAvaliador', [AdministradorController::class, 'reenviarConvite'])->name('reenviarConvite');
    Route::post('/visualizarParecer', [AdministradorController::class, 'visualizarParecer'])->name('visualizarParecer');
    Route::get('/visualizarParecer', [AdministradorController::class, 'visualizarParecer'])->name('visualizarParecer');
    Route::get('/visualizarParecerInterno', [AdministradorController::class, 'visualizarParecerInterno'])->name('visualizarParecerInterno');
    Route::get('/visualizarParecerLink', [AdministradorController::class, 'visualizarParecerLink'])->name('visualizarParecerLink');
    Route::get('/visualizarParecerBarema', [AdministradorController::class, 'visualizarParecerBarema'])->name('visualizarParecerBarema');
    Route::get('/pareceresProjetos', [AdministradorController::class, 'pareceres'])->name('pareceres');
    Route::get('/analisarProjetos/{column?}', [AdministradorController::class, 'analisar'])->name('analisar')->middleware('checkRoles:coordenador,administrador');
    Route::get('/analisarProposta', [AdministradorController::class, 'analisarProposta'])->name('analisarProposta')->middleware('checkRoles:coordenador,administrador');
    Route::get('/showProjetos', [AdministradorController::class, 'showProjetos'])->name('showProjetos');
    Route::get('/showResultados', [AdministradorController::class, 'showResultados'])->name('showResultados')->middleware(['auth', 'verified']);
});

Route::prefix('naturezas')->group(function () {
    //########### Rotas das naturezas     ###############################

    Route::get('/', [AdministradorController::class, 'naturezas'])->name('admin.naturezas')->middleware('checkAdministrador');
    Route::get('/index', [NaturezaController::class, 'index'])->name('natureza.index')->middleware('checkAdministrador');
    Route::get('/nova', [NaturezaController::class, 'create'])->name('natureza.criar')->middleware('checkAdministrador');
    Route::post('/salvar', [NaturezaController::class, 'store'])->name('natureza.salvar')->middleware('checkAdministrador');
    Route::get('/detalhes/{id}', [NaturezaController::class, 'show'])->name('natureza.show')->middleware('checkAdministrador');
    Route::get('/editar/{id}', [NaturezaController::class, 'edit'])->name('natureza.editar')->middleware('checkAdministrador');
    Route::get('/atualizar/{id}', [NaturezaController::class, 'update'])->name('natureza.atualizar')->middleware('checkAdministrador');
    Route::get('/excluir/{id}', [NaturezaController::class, 'destroy'])->name('natureza.deletar')->middleware('checkAdministrador');

    //########### Rotas das grandes areas ##############################
    Route::get('/grande-area', [GrandeAreaController::class, 'index'])->name('grandearea.index')->middleware('checkAdministrador');
    Route::get('/grande-area/nova', [GrandeAreaController::class, 'create'])->name('grandearea.criar')->middleware('checkAdministrador');
    Route::post('/grande-area/salvar', [GrandeAreaController::class, 'store'])->name('grandearea.salvar')->middleware('checkAdministrador');
    Route::get('/grande-area/detalhes/{id}', [GrandeAreaController::class, 'show'])->name('grandearea.show')->middleware('checkAdministrador');
    Route::get('/grande-area/editar/{id}', [GrandeAreaController::class, 'edit'])->name('grandearea.editar')->middleware('checkAdministrador');
    Route::post('/grande-area/atualizar/{id}', [GrandeAreaController::class, 'update'])->name('grandearea.atualizar')->middleware('checkAdministrador');
    Route::post('/grande-area/excluir/{id}', [GrandeAreaController::class, 'destroy'])->name('grandearea.deletar')->middleware('checkAdministrador');

    //#### Rotas das areas, id's de nova e salvar são os ids da grande área a qual a nova área pertence ####
    Route::get('/areas', [AreaController::class, 'index'])->name('area.index')->middleware('checkAdministrador');
    Route::get('/{id}/area/nova', [AreaController::class, 'create'])->name('area.criar')->middleware('checkAdministrador');
    Route::post('/{id}/area/salvar', [AreaController::class, 'store'])->name('area.salvar')->middleware('checkAdministrador');
    Route::get('/area/detalhes/{id}', [AreaController::class, 'show'])->name('area.show')->middleware('checkAdministrador');
    Route::get('/area/editar/{id}', [AreaController::class, 'edit'])->name('area.editar')->middleware('checkAdministrador');
    Route::post('/area/atualizar/{id}', [AreaController::class, 'update'])->name('area.atualizar')->middleware('checkAdministrador');
    Route::post('/area/excluir/{id}', [AreaController::class, 'destroy'])->name('area.deletar')->middleware('checkAdministrador');
    Route::post('/areas/', [AreaController::class, 'consulta'])->name('area.consulta');
    Route::post('/avalConExterno/', [AvaliadorController::class, 'consultaExterno'])->name('aval.consultaExterno');
    Route::post('/avalConInterno/', [AvaliadorController::class, 'consultaInterno'])->name('aval.consultaInterno');

    //### Rotas das subareas, id's de nova e salvar são os ids da área a qual a nova subárea pertence #####
    Route::get('/subareas', [SubAreaController::class, 'index'])->name('subarea.index')->middleware('checkAdministrador');
    Route::get('/{id}/subarea/nova', [SubAreaController::class, 'create'])->name('subarea.criar')->middleware('checkAdministrador');
    Route::post('/{id}/subarea/salvar', [SubAreaController::class, 'store'])->name('subarea.salvar')->middleware('checkAdministrador');
    Route::get('/subarea/detalhes/{id}', [SubAreaController::class, 'show'])->name('subarea.show')->middleware('checkAdministrador');
    Route::get('/subarea/editar/{id}', [SubAreaController::class, 'edit'])->name('subarea.editar')->middleware('checkAdministrador');
    Route::post('/subarea/atualizar/{id}', [SubAreaController::class, 'update'])->name('subarea.atualizar')->middleware('checkAdministrador');
    Route::post('/subarea/excluir/{id}', [SubAreaController::class, 'destroy'])->name('subarea.deletar')->middleware('checkAdministrador');
    Route::post('/subarea/', [SubAreaController::class, 'consulta'])->name('subarea.consulta');

    Route::post('/funcao-participante/store', [ParticipanteController::class, 'storeFuncao'])->name('funcao_participante.store');
    Route::post('/funcao-participante/{id}/update', [ParticipanteController::class, 'updateFuncao'])->name('funcao_participante.update');
    Route::get('/funcao-participante/{id}/destroy', [ParticipanteController::class, 'destroyFuncao'])->name('funcao_participante.destroy');
});

Route::prefix('cursos')->name('cursos.')->group(function (){
    //#################### Rotas de cursos #########################
    Route::get('index', [CursoController::class, 'index'])->name('index')->middleware('checkAdministrador');
    Route::get('nova', [CursoController::class, 'create'])->name('criar')->middleware('checkAdministrador');
    Route::post('salvar',[CursoController::class, 'store'])->name('salvar')->middleware('checkAdministrador');
    Route::get('editar/{id}', [CursoController::class, 'edit'])->name('editar')->middleware('checkAdministrador');
    Route::post('editar/{id}', [CursoController::class, 'update'])->name('update')->middleware('checkAdministrador');
    Route::delete('exluir/{id}', [CursoController::class, 'destroy'])->name('excluir')->middleware('checkAdministrador');
    //Route::get('novo')->name('novo');
});

//############ Evento ##############################################
Route::prefix('evento')->name('evento.')->group(function () {
    Route::get('/criar', [EventoController::class, 'create'])->name('criar')->middleware('checkRoles:coordenador,administrador');
    Route::post('/criar', [EventoController::class, 'store'])->name('criar')->middleware('checkRoles:coordenador,administrador');
    Route::get('/visualizar/{id}', [EventoController::class, 'show'])->name('visualizar')->middleware('auth');
    Route::get('/listar', [EventoController::class, 'listar'])->name('listar')->middleware('auth');
    Route::delete('/excluir/{id}', [EventoController::class, 'destroy'])->name('deletar')->middleware('checkRoles:coordenador,administrador');
    Route::get('/editar/{id}', [EventoController::class, 'edit'])->name('editar')->middleware('checkRoles:coordenador,administrador');
    Route::post('/editar/{id}', [EventoController::class, 'update'])->name('update')->middleware('checkRoles:coordenador,administrador');
    Route::post('/setResumo', [EventoController::class, 'setResumo'])->name('setResumo')->middleware('checkAdministrador');
    Route::post('/setFoto', [EventoController::class, 'setFotoEvento'])->name('setFotoEvento')->middleware('checkAdministrador');
});

//########### Rotas Coordenador ##################################
Route::prefix('coordenador')->name('coordenador.')->group(function () {
    Route::get('/index', [CoordenadorComissaoController::class, 'index'])->name('index');
    Route::get('/editais', [CoordenadorComissaoController::class, 'editais'])->name('editais');
    Route::get('/usuarios', [CoordenadorComissaoController::class, 'usuarios'])->name('usuarios');
    Route::get('/listarCoord', [CoordenadorComissaoController::class, 'coordenadorComite'])->name('coord');
    Route::get('/listarAvaliador', [CoordenadorComissaoController::class, 'avaliador'])->name('avaliador');
    Route::get('/listarProponente', [CoordenadorComissaoController::class, 'proponente'])->name('proponente');
    Route::get('/listarParticipante', [CoordenadorComissaoController::class, 'participante'])->name('participante');
    Route::get('/listarTrabalhos', [CoordenadorComissaoController::class, 'listarTrabalhos'])->name('listarTrabalhos');
    Route::get('/detalhesEdital/{evento_id}', [CoordenadorComissaoController::class, 'detalhesEdital'])->name('detalhesEdital');
    Route::post('/retornoDetalhes', [CoordenadorComissaoController::class, 'retornoDetalhes'])->name('retornoDetalhes');
    Route::post('/atribuirAvaliadorTrabalho', [TrabalhoController::class, 'atribuirAvaliadorTrabalho'])->name('atribuirAvaliadorTrabalho');
    Route::post('/atribuir', [TrabalhoController::class, 'atribuir'])->name('atribuir');
    Route::post('/resposta-solicitacao-desligamento/{desligamento_id}', [CoordenadorComissaoController::class, 'respostaDesligamento'])->name('resposta.desligamento');
    Route::post('/analisarProposta/{id}/atualizar', [AvaliacaoRelatorioController::class, 'atualizarNota'])->name('atualizar.avaliacao');

});
