<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'simplequiz2', language 'pt'.
 *
 * @package    mod_simplequiz2
 * @copyright  2024 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['addquestion'] = 'Adicionar uma pergunta';
$string['api_attemptresults'] = 'Obter os resultados da tentativa';
$string['api_questionresults'] = 'Obter os resultados da pergunta';
$string['aria_answer_text'] = 'Resposta: {$a->answer}';
$string['aria_audio'] = 'Áudio: {$a->description}. Por favor, ouça o som.';
$string['aria_image'] = 'Imagem: {$a->description}.';
$string['aria_math'] = 'Equação matemática.';
$string['aria_next'] = '{$a->status}: ir para a pergunta seguinte.';
$string['aria_no_description'] = 'sem descrição';
$string['aria_question_text'] = 'Pergunta {$a->order}: {$a->description}';
$string['aria_restart'] = '{$a->status}: fim da atividade. Pode reiniciar ou passar à atividade seguinte.';
$string['aria_video'] = 'Vídeo: {$a->description}. Por favor, visualize o vídeo.';
$string['attemptsdeleted'] = 'Tentativas do QCM eliminadas';
$string['cantconvertcodeerror'] = 'Ocorreu um erro ao converter o módulo; contacte a equipa de suporte.';
$string['check-answer'] = 'Verificar a resposta';
$string['completionminattempts'] = 'O formando deve completar ou tentar a atividade uma ou mais vezes:';
$string['completionminattempts:attempts'] = 'O formando deve completar ou tentar a atividade uma ou mais vezes: {$a}';
$string['completionminattemptsdesc'] = 'O formando deve completar ou tentar a atividade {$a} vezes.';
$string['completionminattemptsgroup'] = 'Número mínimo de tentativas';
$string['convert_success'] = 'Conversão concluída com sucesso';
$string['convertconfirm'] = 'Será criada uma nova atividade Teste a partir deste QCM. Deseja continuar?';
$string['converttoquiz'] = 'Converter em atividade Teste';
$string['correctfeedback'] = 'Feedback quando a resposta está correta';
$string['deletealluserdata'] = 'Eliminar todas as tentativas do QCM';
$string['deletequestion'] = 'Eliminar esta pergunta';
$string['discardactivequestion'] = 'Descartar as alterações não guardadas da pergunta atual?';
$string['discardquestion'] = 'Descartar alterações';
$string['editquestion'] = 'Editar pergunta';
$string['embed_finish'] = 'Sair do questionário';
$string['embed_result_best'] = 'Melhor pontuação: {$a->score}/{$a->total} ({$a->percent} %)';
$string['embed_result_complete'] = 'Esta tentativa: {$a->score}/{$a->total} ({$a->percent} %)';
$string['error_actioninvalid'] = 'Pedido inválido: o valor da ação não é válido.';
$string['error_actionrequired'] = 'Pedido inválido: é necessária uma ação.';
$string['error_actionunknown'] = 'Pedido inválido: ação desconhecida {$a}.';
$string['error_alreadyanswered'] = 'Esta pergunta já foi respondida nesta tentativa.';
$string['error_attemptfinished'] = 'Esta tentativa está concluída. Recarregue a página para iniciar uma nova tentativa.';
$string['error_capabilityrequired'] = 'Proibido: é necessária uma capacidade ({$a}).';
$string['error_connection'] = 'A ligação ao servidor foi perdida. Verifique a sua rede e tente novamente.';
$string['error_embedunavailable'] = 'O questionário de prática não está disponível porque o bloco do tutor não está instalado.';
$string['error_invalidattempt'] = 'Proibido: acesso à tentativa inválido.';
$string['error_moodleexception'] = 'Pedido inválido: exceção do Moodle ({$a}).';
$string['error_mustbeenrolled'] = 'Não autorizado: tem de estar inscrito ({$a}).';
$string['error_mustbelogged'] = 'Não autorizado: tem de ter sessão iniciada ({$a}).';
$string['error_paramrequired'] = 'Pedido inválido: {$a} é obrigatório, mas não existe.';
$string['error_paramtype'] = 'Pedido inválido: {$a} tem um tipo inesperado.';
$string['error_questionoutoforder'] = 'As perguntas devem ser respondidas por ordem.';
$string['error_unexpected'] = 'Algo correu mal. Tente novamente ou contacte o administrador.';
$string['eventquizconversioncompleted'] = 'QCM convertido em atividade Teste';
$string['formanswertitle'] = 'Resposta {$a}';
$string['formquestiontitle'] = 'Pergunta {$a}';
$string['incorrectfeedback'] = 'Feedback quando a resposta está incorreta';
$string['iscorrectanswer'] = 'Resposta correta?';
$string['modulename'] = 'QCM';
$string['modulename_help'] = 'Esta atividade permite realizar uma série de perguntas de escolha múltipla.';
$string['modulenameplural'] = 'QCMs';
$string['nextquestion'] = 'Pergunta seguinte';
$string['no-questions'] = 'Atividade em construção';
$string['norightanswererror'] = 'As perguntas devem ter pelo menos uma resposta correta.';
$string['notenoughanswerserror'] = 'As perguntas devem ter pelo menos duas respostas.';
$string['partiallycorrectfeedback'] = 'Feedback quando a resposta está parcialmente correta';
$string['pluginadministration'] = 'Administração do QCM';
$string['pluginname'] = 'QCM';
$string['plugintitle'] = 'QCM';
$string['previewanswers'] = 'Respostas';
$string['previewcorrect'] = 'Correta';
$string['previewfeedback'] = 'Feedback';
$string['previewincorrect'] = 'Incorreta';
$string['previewpartial'] = 'Parcialmente correta';
$string['privacy:metadata:core_files'] = 'A atividade QCM armazena ficheiros incorporados na introdução da atividade e no conteúdo das perguntas.';
$string['privacy:metadata:simplequiz2_attempt_data'] = 'Dados de respostas por sessão enquanto o utilizador progride na atividade.';
$string['privacy:metadata:simplequiz2_attempt_data:answers'] = 'Mapa JSON de identificadores de perguntas para resultados de respostas nesta sessão.';
$string['privacy:metadata:simplequiz2_attempt_data:cmid'] = 'A instância do módulo da disciplina a que esta sessão pertence.';
$string['privacy:metadata:simplequiz2_attempt_data:timecreated'] = 'Quando este registo de sessão foi criado.';
$string['privacy:metadata:simplequiz2_attempt_data:timefinished'] = 'Quando todas as perguntas desta sessão foram respondidas e a sessão foi avaliada.';
$string['privacy:metadata:simplequiz2_attempt_data:userid'] = 'O utilizador a quem esta sessão pertence.';
$string['privacy:metadata:simplequiz2_attempts'] = 'Resumo de cada tentativa do utilizador para uma instância de atividade QCM.';
$string['privacy:metadata:simplequiz2_attempts:cmid'] = 'A instância do módulo da disciplina a que este resumo pertence.';
$string['privacy:metadata:simplequiz2_attempts:cntattempt'] = 'Quantas tentativas foram registadas para este utilizador.';
$string['privacy:metadata:simplequiz2_attempts:completed'] = 'Se o utilizador concluiu a atividade com sucesso (indicador específico do plugin).';
$string['privacy:metadata:simplequiz2_attempts:timefirstattempt'] = 'Data da primeira tentativa.';
$string['privacy:metadata:simplequiz2_attempts:timelastattempt'] = 'Data da tentativa mais recente.';
$string['privacy:metadata:simplequiz2_attempts:userid'] = 'O utilizador a quem este resumo pertence.';
$string['question'] = 'Pergunta';
$string['questionfail'] = 'Resposta incorreta';
$string['questionpartial'] = 'Resposta parcialmente correta';
$string['questionsuccess'] = 'Resposta correta';
$string['questiontext'] = 'Texto da pergunta';
$string['restart'] = 'Refazer questionário';
$string['result-bestscore'] = 'Melhor pontuação: {$a->score}%';
$string['result-help'] = 'Apenas a melhor pontuação é guardada.';
$string['result-score'] = 'Pontuação obtida: {$a->score}%';
$string['savequestion'] = 'Guardar alterações';
$string['session_expired_body'] = '<p>Será redirecionado para a página inicial.<br>Inicie sessão novamente para continuar.</p>';
$string['session_expired_title'] = 'Sessão expirada';
$string['show-results'] = 'Resultados';
$string['simplequiz2:addinstance'] = 'Adicionar uma atividade QCM';
$string['simplequiz2:view'] = 'Ver uma atividade QCM';
