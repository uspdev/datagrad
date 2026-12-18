<?php

namespace App\Replicado;

use Uspdev\Replicado\DB;
use Uspdev\Replicado\Graduacao as GraduacaoReplicado;
use Uspdev\Replicado\Estrutura;

class Graduacao extends GraduacaoReplicado
{
    /**
     * tipoObrigatoriedade da tabela GRADECURRICULAR
     *
     * Conforme descrito na documentação
     */
    public static $tipobg = [
        'O' => 'Obrigatória',
        'E' => 'Eletiva',
        'P' => 'Optativa',
        'L' => 'Optativa livre',
        'F' => 'Facultativa',
        'C' => 'Complementar',
    ];

    /**
     * tipoHabilitacao da tabela HABILITACAOGR
     *
     * Inspecionando o código HTML de um campo "Tipo de Habilitação" no JúpiterWeb
     * aparecem os tipos e suas descrições
     *
     * 'B' => 'Grau Principal exclusivo',
     * 'E' => 'Licenciatura exclusiva( ECA,IF,IME)',
     * 'G' => 'Grau Principal c/ sequência opcional',
     * 'H' => 'Habilitação , modalidade, ênfase, área',
     * 'I' => 'Grau Principal após Núcleo  Geral',
     * 'J' => 'Habilitação Exclusiva',
     * 'L' => 'Licenciatura sequêncial a Bacharelado Obrigatório',
     * 'M' => 'Licenciatura de Primeiro Grau',
     * 'N' => 'Licenciatura sem Bacharelado anterior( ex: IB, IQ)',
     * 'O' => 'Núcleo específico seqüencial',
     * 'P' => 'Letras - Português',
     * 'S' => 'Núcleo específico (ex: grandes áreas da Poli)',
     * 'U' => 'Núcleo Básico ou Geral',
     */
    public static $tiphab = [
        'B' => 'Grau Principal exclusivo',
        'E' => 'Licenciatura exclusiva (ECA,IF,IME)',
        'G' => 'Grau Principal c/ sequência opcional',
        'H' => 'Habilitação, modalidade, ênfase, área',
        'I' => 'Grau principal após Núcleo Geral',
        'J' => 'Habilitação exclusiva',
        'L' => 'Licenciatura sequencial a Bacharelado obrigatório',
        'M' => 'Licenciatura de Primeiro Grau',
        'N' => 'Licenciatura sem Bacharelado anterior (ex: IB,IQ)',
        'O' => 'Núcleo específico sequencial',
        'P' => 'Letras - Português',
        'S' => 'Núcleo específico (ex: grandes áreas da Poli)',
        'U' => 'Núcleo Básico ou Geral',
    ];

    /**
     * status-turma de TURMAGR
     */
    public static $statur = [
        'A' => 'Ativa',
        'D' => 'Não ativa',
        'C' => 'Consolidada',
    ];

    /**
     * disciplina-curicular de HABILTURMA
     */
    public static $discrl = [
        'O' => 'Obrigatória',
        'L' => 'Optativa livre',
        'C' => 'Optativa complementar',
        'N' => 'Extra curricular',
    ];

    //Ciclo da disciplina dentro da grade curricular do curso de graduação:
    //B- Básico, P- Profissional, T- Profissionalizante, E- Estágio ou C- TCC.
    //OBS: O ciclo é utilizado apenas para as disciplinas obrigatórias.
    // Sem uso ainda
    public static $cicdisgdecrl = [
        'B' => 'Básico',
        'P' => 'Profissional',
        'T' => 'Profissionalizante',
        'E' => 'Estágio',
        'C' => 'TCC',
    ];

    //Indica a situação em que a disciplina se encontra:
    //PE- pendente, AU- aguardando análise da própria UNIDADE, AO- aguardando análise de OUTRAS unidades, AT- ativada, AP- aprovada, DT- desativada.
    //Esta coluna indica em qual parte do fluxo de aprovação se encontra a disciplina.
    public static $sitdis = [
        'PE' => 'Pendente',
        'AU' => 'Aguardando análise da própria unidade',
        'AO' => 'Aguardando análise de outras unidades',
        'AT' => 'Ativada',
        'AP' => 'Aprovada',
        'DT' => 'Desativada',
    ];

    // Status-matrícula
    // Remoção forçada: via tela Histórico de Matrícula que permite a remoção de matrícula em turma já consolidada
    public static $stamtr = [
        'E' => 'Excluído',
        'I' => 'Inscrito',
        'P' => 'Pré-matriculado',
        'M' => 'Matriculado',
        'R' => 'Remoção forçada',
    ];

    // codigo-lingua-estrangeira seguindo ISO639-3
    public static $codlinegr = [
        'POR' => 'Português',
        'ENG' => 'Inglês',
        'SPA' => 'Espanhol',
        'FRE' => 'Francês',
        'ITA' => 'Italiano',
        'GER' => 'Alemão',
        'JPN' => 'Japonês',
        'RUS' => 'Russo',
        'ARA' => 'Árabe',
        'LAT' => 'Latim',
        'GRC' => 'Grego antigo',
        // outros códigos podem ser adicionados conforme necessário
    ];


    /**
     * Lista os cursos e habilitações da unidade
     *
     * Refatorado de obterCursosHabilitacoes
     *
     * @return Array
     * @author Masaki K Neto, em 9/5/2023
     */
    public static function listarCursosHabilitacoes()
    {
        // $query = " SELECT CC.codpesdct codpescoord, CC.dtainicdn, CC.dtafimcdn, P.nompes nompescoord,
        //     C.*, H.* FROM CURSOGR C
        //     INNER JOIN HABILITACAOGR H ON C.codcur = H.codcur
        //     INNER JOIN CURSOGRCOORDENADOR CC ON CC.codcur = C.codcur AND CC.codhab = H.codhab
        //     INNER JOIN PESSOA P ON P.codpes = CC.codpesdct
        //     WHERE C.codclg IN (__codundclgs__)
        //         AND CC.dtafimcdn > GETDATE() -- mandato vigente do coordenador
        //         AND ( (C.dtaatvcur IS NOT NULL) AND (C.dtadtvcur IS NULL) ) -- curso ativo
        //         AND ( (H.dtaatvhab IS NOT NULL) AND (H.dtadtvhab IS NULL) ) -- habilitação ativa
        //     ORDER BY C.nomcur, H.nomhab ASC";

        // aqui está sem o coordenador que estava dando problema na dupla formacao iau

        $codhabs = config('datagrad.codhabs');
        $condicaoCodhab = '';
        if (count($codhabs) == 1) {
            # EESC: Colocado aqui para remover os cursos de dupla formação com IAU.
            $condicaoCodhab = 'H.codhab = ' . $codhabs[0];
        } else {
            # ECA: Colocado aqui para considerar outras habilitações.
            $condicoes = array_map(fn($c) => "RIGHT(H.codhab, 1) = $c", $codhabs);
            $condicaoCodhab = implode(' OR ', $condicoes);
        }

        $query = " SELECT C.*, H.* FROM CURSOGR C
        INNER JOIN HABILITACAOGR H ON C.codcur = H.codcur
        WHERE C.codclg IN (__codundclgs__)
            AND ( (C.dtaatvcur IS NOT NULL) AND (C.dtadtvcur IS NULL) ) -- curso ativo
            AND ( (H.dtaatvhab IS NOT NULL) AND (H.dtadtvhab IS NULL) ) -- habilitação ativa
            AND (" . $condicaoCodhab . ")
        ORDER BY C.nomcur, H.nomhab ASC";

        $ret = DB::fetchAll($query);
        return $ret;
    }

    /**
     * Retorna dados da tabela CURSOGR e HABILITACAOGR e CURRICULOGR
     */
    public static function obterCurso($codcur, $codhab)
    {
        $query = " SELECT C.*, H.*, CR.* FROM CURSOGR C
        INNER JOIN HABILITACAOGR H ON C.codcur = H.codcur
        INNER JOIN CURRICULOGR CR ON H.codcur = CR.codcur AND H.codhab = CR.codhab
        WHERE H.codcur = CONVERT(INT, :codcur)
            AND H.codhab = CONVERT(INT, :codhab)
            AND ( C.dtaatvcur IS NOT NULL AND C.dtadtvcur IS NULL ) -- curso ativo
            AND ( H.dtaatvhab IS NOT NULL AND H.dtadtvhab IS NULL ) -- habilitação ativa
            AND (
                CR.dtainicrl < GETDATE() AND (CR.dtafimcrl > GETDATE() OR CR.dtafimcrl IS NULL)
            ) -- pega o CURRICULO ativo
        ORDER BY C.nomcur, H.nomhab ASC";

        $params = [
            'codcur' => $codcur,
            'codhab' => $codhab,
        ];

        return DB::fetch($query, $params);
    }

    /**
     * Obtém o curso ativo de um aluno de graduação, procurando em todas as unidades disponíveis na replicação
     *
     * Modificado de obterCursoAtivo para incluir a sigla da unidade e procurar em qualquer unidade
     *
     */
    public static function obterCursoAtivoUnidades($codpes)
    {
        $query = "SELECT L.codpes, L.nompes, F.sglfusclgund AS sglund, C.codcur, C.nomcur, H.codhab, H.nomhab, V.dtainivin, V.codcurgrd
        FROM LOCALIZAPESSOA L
        INNER JOIN VINCULOPESSOAUSP V ON (L.codpes = V.codpes) AND (L.codundclg = V.codclg)
        INNER JOIN CURSOGR C ON (V.codcurgrd = C.codcur)
        INNER JOIN HABILITACAOGR H ON (H.codhab = V.codhab)
        INNER JOIN FUSAOCOLEGIADOUNIDADE F ON (F.codfusclgund = L.codundclg)
        WHERE (L.codpes = convert(int,:codpes))
            AND (L.tipvin = 'ALUNOGR')
            AND (V.codcurgrd = H.codcur AND V.codhab = H.codhab)
        ";
        return DB::fetch($query, ['codpes' => $codpes]);

        // Aqui seria para reaproveitar utilizando qualquer unidade mas não inclui a sigla da unidade
        // Config::setConfig(['codundclgs' => 'SELECT codund FROM UNIDADE']);
        // $ret = Graduacao::obterCursoAtivo($codpes);
        // Config::setConfig(['reset' => true]);
        // return $ret;
    }

    /**
     * ????????????????
     */
    public static function obterCursoFinalizadoUnidades($codpes)
    {
        $query = "SELECT V.*, C.nomcur, H.*, P.*, F.sglfusclgund AS sglund
            FROM PESSOA P
            INNER JOIN VINCULOPESSOAUSP V on V.codpes = P.codpes AND V.tipvin = 'ALUNOGR'
            INNER JOIN VINCSATHABILITACAOGR VS ON VS.codpes = P.codpes
            INNER JOIN CURSOGR C ON VS.codcur = C.codcur
            INNER JOIN HABILITACAOGR H ON H.codhab = VS.codhab AND H.codcur = C.codcur
            INNER JOIN FUSAOCOLEGIADOUNIDADE F ON (F.codfusclgund = V.codclg)
            WHERE
                P.codpes = :codpes
        ";
        return DB::fetch($query, ['codpes' => $codpes]);
    }

    /**
     * Disciplinas (grade curricular) para um currículo atual no JúpiterWeb
     *
     * Se informado semestre, procura a grade ativa no semestre (não implementado ainda)
     *
     * a partir do código do curso e da habilitação
     * adaptado de listarDisciplinasGradeCurricular
     *
     * @param String $codcur
     * @param Int $codhab
     * @return Array (coddis, nomdis, verdis, numsemidl, tipobg)
     * @author Masakik, em 13/6/2023
     */
    public static function listarGradeCurricular($codcur, $codhab, $semestre = null)
    {
        // estava dando erro no TOP na FFLCH. Então tirei o top e incuí
        // o dtafimcrl para pegar o ativo.
        // acrescentado dtainicrl pois tem aqueles que ainda não iniciaram
        // em tese deve retornar somente 1 codcrl
        $query = "SELECT G.*, D.*, C.*
            FROM GRADECURRICULAR G
            INNER JOIN DISCIPLINAGR D ON (G.coddis = D.coddis AND G.verdis = D.verdis)
            INNER JOIN CURRICULOGR C ON G.codcrl = C.codcrl
            WHERE C.codcur = CONVERT(INT, :codcur)
                AND C.codhab = CONVERT(INT, :codhab)
                AND C.dtainicrl < GETDATE() -- pega o curriculogr vigente no dia de hoje
                AND (C.dtafimcrl > GETDATE() OR C.dtafimcrl IS NULL)
            ";
        $param = [
            'codcur' => $codcur,
            'codhab' => $codhab,
        ];
        $ret = DB::fetchAll($query, $param);
        return $ret;
    }

    /**
     * Lista as turmas oferecidas em determinado semestre
     *
     * @param Int $codcur Codigo do curso
     * @param String $codhab Código da habilitação
     * @param String $codtur Código da turma que será concatenado com %
     * @return Array
     * @author Masaki K Neto, em 28/3/2023
     */
    public static function listarTurmas(int $codcur, int $codhab, $semestre)
    {
        $listaCoddis = array_column(self::listarGradeCurricular($codcur, $codhab), 'coddis');
        $strCoddis = implode("','", $listaCoddis);

        // turmas baseadas em habilturma
        $query = "SELECT T.*, D.*, H.*
                , (nummtr + nummtrturcpl + nummtropt + nummtrecr+ nummtroptlre) as nummtrtot -- total de matriculados
                , (numvagtur + numvagturcpl + numvagopt + numvagecr+ numvagoptlre) as numvagtot -- total de vagas
            FROM TURMAGR T
            INNER JOIN DISCIPLINAGR D ON D.coddis = T.coddis AND D.verdis = T.verdis
            INNER JOIN HABILTURMA H ON H.coddis = T.coddis AND H.verdis = T.verdis AND H.codtur = T.codtur
            -- INNER JOIN ATIVIDADEDOCENTE A ON A.coddis = T.coddis AND A.verdis = T.verdis AND A.codtur = T.codtur
            WHERE T.codtur LIKE :semestre
                AND H.codcur = CONVERT(INT, :codcur)
                AND H.codhab = CONVERT(INT, :codhab)
                AND T.coddis IN ('$strCoddis')
                AND T.statur != 'D' -- exclui as não ativas
                AND T.statur is not null -- exclui sem status
        ";
        $param['codcur'] = $codcur;
        $param['codhab'] = $codhab;
        $param['semestre'] = $semestre . '%';
        $res = DB::fetchAll($query, $param);

        // removendo coddis que já foram selecionados
        $listaCoddis = array_diff($listaCoddis, array_column($res, 'coddis'));
        $strCoddis = implode("','", $listaCoddis);

        // lista baseada em listaCoddis menos as que já forma selecionadas de habilturma
        $query = "SELECT T.*, D.*
                , (nummtr + nummtrturcpl + nummtropt + nummtrecr+ nummtroptlre) as nummtrtot
                , (numvagtur + numvagturcpl + numvagopt + numvagecr+ numvagoptlre) as numvagtot
            FROM TURMAGR T
            INNER JOIN DISCIPLINAGR D ON D.coddis = T.coddis AND D.verdis = T.verdis
            WHERE T.codtur LIKE :semestre
                AND T.coddis IN ('$strCoddis')
                AND T.statur != 'D'
        ";
        $res2 = DB::fetchAll($query, ['semestre' => $semestre . '%']);

        return array_merge($res, $res2);
    }

    /**
     * Lista os ministrantes de uma turma
     *
     * $turma são os dados de TURMAGR, especificamente coddis, verdis e codtur
     *
     * @param Array $turma
     * @return Array
     * @author Masaki K Neto, em 28/3/3023
     */
    public static function listarMinistrantes($turma)
    {
        $params['coddis'] = $turma['coddis'];
        $params['verdis'] = $turma['verdis'];
        $params['codtur'] = $turma['codtur'];

        $query = "SELECT P.nompesttd nompes, M.codpes, M.stamis
            FROM MINISTRANTE M
            INNER JOIN PESSOA P ON P.codpes = M.codpes
            WHERE coddis = :coddis
                AND verdis = CONVERT(INT, :verdis)
                AND codtur = :codtur";
        $res = DB::fetchAll($query, $params);

        return empty($res) ? $res : array_unique($res, SORT_REGULAR);
    }

    /**
     * Lista as turmas que o professor ministrou aulas nos semestres informados
     *
     * Não está pegando as horas efetivas pois precisa juntar com os feriados do semestre
     *
     * @param Int $codpes
     * @param Array $semestres Array no formato [20221, 20222, 20231, etc]
     * @return Array
     * @author Masakik, em 13/6/2023
     */
    public static function listarTurmasPorCodpes($codpes, $semestres)
    {
        $filterSemestres = ' (';
        foreach ($semestres as $semestre) {
            $filterSemestres .= " T.codtur LIKE '$semestre%' OR";
        }
        $filterSemestres = substr($filterSemestres, 0, -3) . ')';

        $commonSelect = "
            M.stamis --semanal/quinzenal
            , M.diasmnocp -- dia da semana
            , CONVERT(VARCHAR, T.dtainitur, 103) as dtainitur -- inicio e
            , CONVERT(VARCHAR, T.dtafimtur, 103) as dtafimtur -- fim das aulas
            , D.nomdis -- nome da disciplina
            , D.verdis
            , (T.numvagtur + T.numvagturcpl + T.numvagopt + T.numvagecr + T.numvagoptlre) as numvagtot -- total de vagas
            , (T.nummtr + T.nummtrturcpl + T.nummtropt + T.nummtrecr + T.nummtroptlre) as nummtrtot -- total de matriculados
            , T.codtur, T.coddis, T.cgahorteo, T.cgahorpra -- dados da turma
            , PH.horsai, PH.horent
            , CONVERT(varchar(5), DATEADD(minute, DATEDIFF(minute, PH.horent, PH.horsai), 0), 114) AS horas
            , DATEDIFF(week, M.dtainiaul, M.dtafimaul) semanas --nro de semanas
        ";

        $commonJoin = "
            INNER JOIN DISCIPLINAGR D ON D.coddis = T.coddis AND D.verdis = T.verdis
            INNER JOIN MINISTRANTE M ON T.coddis = M.coddis AND T.verdis = M.verdis AND T.codtur = M.codtur
            INNER JOIN PERIODOHORARIO PH ON M.codperhor = PH.codperhor
        ";

        $commonWhere = "
            (T.nummtr + T.nummtrturcpl + T.nummtropt + T.nummtrecr + T.nummtroptlre) != 0 -- exclui turmas sem matriculados
            AND $filterSemestres
        ";

        $query = "SELECT
                    $commonSelect
                    , 'Ministrante' nomatv
                FROM TURMAGR T
                $commonJoin
                WHERE
                    $commonWhere
                    AND M.codpes = convert(int, :codpes)
                    AND NOT EXISTS ( -- sem atividade docente
                        SELECT 1
                        FROM ATIVIDADEDOCENTE AD
                        WHERE T.coddis = AD.coddis AND T.verdis = AD.verdis AND T.codtur = AD.codtur
                    )
            UNION ( --aqui pega as atividades de docentes senior
                SELECT
                    $commonSelect
                    , AD.nomatv
                FROM TURMAGR T
                $commonJoin
                INNER JOIN ATIVIDADEDOCENTE AD -- pega atividade docente que foi excluido antes
                    ON T.coddis = AD.coddis AND T.verdis = AD.verdis AND T.codtur = AD.codtur
                WHERE
                    $commonWhere
                    AND AD.codpes = convert(int, :codpes)
            ) UNION ( -- atividades docente de estagio e tcc
                SELECT
                    'N' stamis -- N =semanal
                    , '-' diasmnocp -- dia da semana
                    , CONVERT(VARCHAR, T.dtainitur, 103) as dtainitur -- inicio e
                    , CONVERT(VARCHAR, T.dtafimtur, 103) as dtafimtur -- fim das aulas
                    , D.nomdis -- nome da disciplina
                    , D.verdis
                    , (T.numvagtur + T.numvagturcpl + T.numvagopt + T.numvagecr + T.numvagoptlre) as numvagtot -- total de vagas
                    , (T.nummtr + T.nummtrturcpl + T.nummtropt + T.nummtrecr + T.nummtroptlre) as nummtrtot -- total de matriculados
                    , T.codtur, T.coddis
                    , AD.cgahoratv cgahorteo -- colocando a carga horaria da atividade na teorica
                    , T.cgahorpra -- aqui deve ser zerado sempre, mas nao conferi
                    , '-' horsai, '-' horent, '-' horas, '-' semanas
                    , AD.nomatv
                FROM TURMAGR T
                INNER JOIN DISCIPLINAGR D ON D.coddis = T.coddis AND D.verdis = T.verdis
                INNER JOIN ATIVIDADEDOCENTE AD -- pega atividade docente que foi excluido antes
                    ON T.coddis = AD.coddis AND T.verdis = AD.verdis AND T.codtur = AD.codtur
                WHERE
                    $commonWhere
                    AND AD.codpes = convert(int, :codpes)
                    AND NOT EXISTS ( -- remove os já selecionados dos docentes senior
                        SELECT 1
                            FROM TURMAGR T
                            $commonJoin
                        INNER JOIN ATIVIDADEDOCENTE AD -- pega atividade docente que foi excluido antes
                            ON T.coddis = AD.coddis AND T.verdis = AD.verdis AND T.codtur = AD.codtur
                        WHERE
                            $commonWhere
                            AND AD.codpes = convert(int, :codpes)
                    )
        ) ORDER BY T.codtur, T.coddis
        ";

        $res = DB::fetchAll($query, ['codpes' => $codpes]);
        return $res;

        $X = "
        -- funcionou no dbeaver para contar feriados no periodo. Mas nao funcionou na query
        -- precisa continuar investigando
        select a.feriados
        --datename(dw,dtacld) as semana,
        --format(dtacld, 'ddd') data,
        --cast('2022-03-14' as date) teste,
        FROM (
        SELECT count(dtacld) feriados
        from dbo.CALENDLOCALIDADEUSP
        WHERE codloc=4080
        and dtacld > cast('2022-03-14' as date) and dtacld < cast('2022-07-23' as date)
        and  format(dtacld, 'ddd','pt-br') = 'qui'
        ) a
        ";
    }

    /**
     * Lista os professores que constam na tabela ATIVIDADEDOCENTE de uma turma
     *
     * $turma são os dados de TURMAGR, especificamente coddis, verdis e codtur
     *
     * @param Array $turma
     * @return Array
     * @author Masaki K Neto, em 28/3/3023
     */
    public static function listarAtivDidaticas($turma)
    {
        $params['coddis'] = $turma['coddis'];
        $params['verdis'] = $turma['verdis'];
        $params['codtur'] = $turma['codtur'];

        $query = "SELECT P.nompesttd nompes, A.codpes, A.nomatv
            FROM ATIVIDADEDOCENTE A
            INNER JOIN PESSOA P ON P.codpes = A.codpes
            WHERE coddis = :coddis
                AND verdis = CONVERT(INT, :verdis)
                AND codtur = :codtur
        ";

        $res = DB::fetchAll($query, $params);
        return empty($res) ? $res : array_unique($res, SORT_REGULAR);
    }

    /**
     * Lista as turmas e os respectivos ministrantes
     */
    public static function listarTurmasMinistrantes(int $codcur, int $codhab, $semestre)
    {
        $turmas = Graduacao::listarTurmas($codcur, $codhab, $semestre);
        foreach ($turmas as &$turma) {
            $turma['ministrantes'] = Graduacao::listarMinistrantes($turma);
            $turma['ativDidaticas'] = Graduacao::listarAtivDidaticas($turma);
        }
        return $turmas;
    }

    /**
     * Retorna lista de alunos que ingressaram em determinado ano
     *
     * Se passado codcur, retorna somente do curso
     *
     * @param Int $anoIngresso
     * @param Int $codcur (opcional)
     * @return Array
     * @author Masakik, em 11/10/2023
     */
    public static function listarAlunosIngressantesPorAnoIngresso(int $anoIngresso, int $codcur = null)
    {
        $query = "SELECT p.codpes, p.tipencpgm, YEAR(p.dtaini) ano
        FROM PROGRAMAGR AS p
        JOIN HABILPROGGR AS h ON (p.codpes = h.codpes AND p.codpgm = h.codpgm)
        JOIN CURSOGR AS c ON (h.codcur = c.codcur)
        JOIN HABILITACAOGR as a ON (h.codhab = a.codhab AND c.codcur = a.codcur)
        JOIN PESSOA ps ON (p.codpes = ps.codpes)
        WHERE
            c.codclg IN (__codundclgs__)
            AND YEAR(p.dtaing) = CONVERT(INT, :anoIngresso) -- ingresso no ano
            __filtroCurso__
            ORDER BY p.dtaini, p.tipencpgm
        ";
        $params['anoIngresso'] = $anoIngresso;

        if ($codcur) {
            $query = str_replace('__filtroCurso__', 'AND c.codcur = CONVERT(INT, :codcur)', $query);
            $params['codcur'] = $codcur;
        } else {
            $query = str_replace('__filtroCurso__', '', $query);
        }
        return DB::fetchAll($query, $params);
    }

    /**
     * Método para obter informações de uma disciplina de graduação
     *
     * Pode retornar informações de disciplina de qualquer unidade USP
     * Se informado verdis = 'max', retornará a maior versão, mesmo que não esteja vigente
     * Se não informado verdis, retornará a versão vigente
     *
     * Inclui também 'maxverdis' que corresponde ao maior verdis da disciplina.
     *   - Usado para paginar as versões em datatagrad.
     *   - inclui informações de avaliação, bibliografia e responsáveis, se houver.
     *      - avaliacao e bibliografia são prefixados. Ex.: bibliografia.dtainibbg
     *      - responsáveis é um array de registros, cada um com nompesttd, codpes, dtainirsp e dtafimrsp
     *
     * @param string $coddis
     * @param int|null $verdis
     * @return array|null
     * @author Masaki K Neto em 25/3/2024
     * @author Masaki K Neto em 07/07/2026, modificando retorno de avaliacao, bibliografia e responsáveis
     */
    public static function obterDisciplina($coddis, $verdis = null)
    {
        $query = "SELECT *
            FROM DISCIPLINAGR
            WHERE coddis = :coddis
            ORDER BY verdis DESC
        ";
        $dis = DB::fetchAll($query, ['coddis' => $coddis]);

        if (!$dis) {
            return false;
        }

        $maxverdis = $dis[0]['verdis'];
        $disciplina = null;

        if ($verdis == 'max') {
            $verdis = $maxverdis;
            $disciplina = $dis[0];
        } elseif ($verdis == null) {
            // versão vigente da disciplina
            foreach ($dis as $d) {
                if (
                    $d['dtaatvdis']
                    && date_create($d['dtaatvdis']) <= date_create()
                    && (!$d['dtadtvdis'] || date_create($d['dtadtvdis']) > date_create())
                ) {
                    $verdis = $d['verdis'];
                    $disciplina = $d;
                    break;
                }
            }
        } elseif (is_numeric($verdis)) {
            // versão específica da disciplina
            foreach ($dis as $d) {
                if ($d['verdis'] == $verdis) {
                    $disciplina = $d;
                    break;
                }
            }
        }

        // nao achou disciplina que atende os critérios
        if (!$disciplina) {
            return null;
        }

        // Injeta os metadados e os textos das estáticas
        $disciplina['maxverdis'] = $maxverdis;
        $disciplina['sitdistxt'] = self::$sitdis[$disciplina['sitdis'] ?? ''] ?? '';
        $disciplina['codlinegrtxt'] = self::$codlinegr[$disciplina['codlinegr'] ?? ''] ?? '-';

        // Seleciona a versão correspondente de avaliação, bibliografia e responsáveis:
        $params = ['coddis' => $coddis];
        if (is_null($disciplina['dtaatvdis']) && is_null($disciplina['dtadtvdis'])) {
            // Em elaboração: registro com dtafim... IS NULL;
            $filtroAvaliacao = "AND dtafimifmavl IS NULL";
            $filtroBibliografia = "AND dtafimbbg IS NULL";
            $filtroResponsaveis = "AND D.dtafimrsp IS NULL";
        } elseif (is_null($disciplina['dtadtvdis'])) {
            // Vigente: registro vigente em dtaatvdis;
            $filtroAvaliacao = "AND dtainiifmavl <= :dataRef AND (dtafimifmavl IS NULL OR dtafimifmavl >= :dataRef)";
            $filtroBibliografia = "AND dtainibbg <= :dataRef AND (dtafimbbg IS NULL OR dtafimbbg >= :dataRef)";
            $filtroResponsaveis = "AND D.dtainirsp <= :dataRef AND (D.dtafimrsp IS NULL OR D.dtafimrsp >= :dataRef)";
            $params['dataRef'] = $disciplina['dtaatvdis'];
        } else {
            // Encerrada: registro vigente em dtadtvdis.
            $filtroAvaliacao = "AND dtainiifmavl <= :dataFim AND dtafimifmavl >= :dataFim";
            $filtroBibliografia = "AND dtainibbg <= :dataFim AND (dtafimbbg IS NULL OR dtafimbbg >= :dataFim)";
            $filtroResponsaveis = "AND D.dtainirsp <= :dataFim AND (D.dtafimrsp IS NULL OR D.dtafimrsp >= :dataFim)";
            $params['dataFim'] = $disciplina['dtadtvdis'];
        }

        $queryAvaliacao = "SELECT * FROM DISCIPGRAVALIACAO
                           WHERE coddis = :coddis {$filtroAvaliacao}";
        $avaliacao = DB::fetch($queryAvaliacao, $params);
        $disciplina += array_combine(array_map(fn($k) => "avaliacao.$k", array_keys($avaliacao)), $avaliacao);

        $queryBibliografia = "SELECT * FROM DISCIPGRBIBLIOG
                              WHERE coddis = :coddis {$filtroBibliografia}";
        $bibliografia = DB::fetch($queryBibliografia, $params);
        $disciplina += array_combine(array_map(fn($k) => "bibliografia.$k", array_keys($bibliografia)), $bibliografia);

        $queryResponsaveis = "SELECT P.nompesttd, D.* FROM DISCIPGRRESP D
                              LEFT JOIN PESSOA P ON P.codpes = D.codpes
                              WHERE D.coddis = :coddis {$filtroResponsaveis}";
        $disciplina['responsaveis'] = DB::fetchAll($queryResponsaveis, $params) ?: [];

        return $disciplina;
    }

    /**
     * Retorna os responsáveis de uma disciplina
     *
     * Se $coddis for array retorna os responsáveis de todas as disciplinas do array
     *
     * @param string|array $coddis
     * @param string $formato 'lista|agrupado' para retornar array agrupado por coddis
     * @return array
     */
    public static function listarResponsaveisDisciplina(string|array $coddis,): array
    {
        $coddis = self::toSqlQuotedList($coddis);

        $query = "SELECT DR.*, P.nompesttd FROM DISCIPGRRESP DR
            INNER JOIN PESSOA P ON P.codpes = DR.codpes
            WHERE coddis IN ({$coddis})
            AND dtafimrsp is NULL
            ORDER BY DR.coddis
        ";
        $resps =  DB::fetchAll($query);
        return $resps;
    }

    /**
     * Função para converter "array ou string" em string separado por virgula
     *
     * Apropriado para para query IN
     */
    protected static function toSqlQuotedList(array|string|null $arr): string
    {
        return implode(
            ',',
            array_map(fn($c) => "'" . addslashes($c) . "'", (array) $arr)
        );
    }

    /**
     * Agrupa os responsáveis por coddis
     *
     * @param Array $responsaveis Vem de listarResponsaveisDisciplina
     * @return Array
     */
    public static function agruparResponsaveisPorCoddis(array $responsaveis): array
    {
        $respsAgrupado = [];
        foreach ($responsaveis as $r) {
            $respsAgrupado[$r['coddis']][] = [
                'codpes' => $r['codpes'],
                'nompesttd' => $r['nompesttd'],
            ];
        }
        return $respsAgrupado;
    }

    /**
     * Lista os cursos/habilitações que uma disciplina está presente
     *
     * Para separar as habilitações de sua unidade das outras, pode-se filtrar com
     * stripos(config('replicado.codundclgs'), $curso['codclg']) !== false
     *
     * @param String $coddis
     * @return Array
     */
    public static function listarCursosDisciplina($coddis): array
    {
        $query = "SELECT F.sglfusclgund, F.codfusclgund,
                CG.nomcur, CG.codclg,
                H.nomhab,  G.* --, C.*
            FROM GRADECURRICULAR  G
            INNER JOIN CURRICULOGR C ON G.codcrl = C.codcrl
            --   AND C.dtainicrl < GETDATE() -- exclui futuros
              AND (C.dtafimcrl > GETDATE() OR C.dtafimcrl IS NULL) -- pega os curriculos ativos
            INNER JOIN CURSOGR CG ON CG.codcur = C.codcur --AND CG.codclg IN (__codundclgs__)
            INNER JOIN HABILITACAOGR H ON H.codcur = C.codcur AND H.codhab = C.codhab AND H.dtadtvhab is NULL -- dados da habilitação
            INNER JOIN FUSAOCOLEGIADOUNIDADE F ON F.codoriclgund = CG.codclg -- pega dados de o colegiado de cursos interunidades
              AND F.codfusclgund < 3000 -- somente graduação (grad +2000, pos +3000, etc)
            WHERE G.coddis = :coddis
              AND H.codhab = 0 -- exclui os cursos/hab de dupla formacao com IAU. Precisa melhorar *******
            ORDER BY CG.codclg, CG.nomcur -- ordena por colegiado e depois por curso
        ";

        $query = "SELECT C.codcur, CR.nomcur, G.numsemidl, CR.codclg, C.dtainicrl, G.*, C.* FROM GRADECURRICULAR G
            INNER JOIN CURRICULOGR C ON C.codcrl = G.codcrl
	            AND C.dtafimcrl IS NULL
            INNER JOIN CURSOGR CR ON C.codcur = CR.codcur
            WHERE G.coddis = :coddis
                AND G.verdis = (
  	                SELECT MAX(verdis) FROM GRADECURRICULAR WHERE coddis=:coddis
                )
            ORDER BY C.codcur";

        $ret = DB::fetchAll($query, ['coddis' => $coddis]);


        $res = [];
        foreach ($ret as $k => $r) {
            // adicionando texto correspondente às siglas de alguns campos, conforme definição nesta classe
            $r['cicdisgdecrltxt'] = self::$cicdisgdecrl[$r['cicdisgdecrl']] ?? '';
            $r['tipobgtxt'] = self::$tipobg[$r['tipobg']] ?? '';
            $r['sglfusclgund'] = Estrutura::obterUnidade(config('datagrad.codundclgs')[0])['sglund']; # obterUnidade só pode receber um codundclg por vez
            $r['nomhab'] = '';

            // eliminando codcur repetidos
            if (end($res) && end($res)['codcur'] == $r['codcur']) {
            } else {
                $r['prerequisitos'] = self::listarPrerequisitosDisciplina($coddis, $r['verdis'] ?? null);
                $res[] = $r;
            }
        }
        return $res;
    }

    /**
     * Lista os códigos das disciplinas que são pré-requisitos de uma disciplina
     *
     * Caso $verdis seja informado, filtra os pré-requisitos pela versão específica
     * da disciplina na tabela REQUISITOGR.
     *
     * @param String $coddis
     * @param mixed $verdis
     * @return Array
     */
    public static function listarPrerequisitosDisciplina(string $coddis, $verdis = null): array
    {
        $params = ['coddis' => $coddis];
        $filtroVersao = '';

        if ($verdis) {
            $filtroVersao = 'AND R.verdis = :verdis';
            $params['verdis'] = $verdis;
        }

        $query = "SELECT DISTINCT R.coddisreq
                FROM REQUISITOGR R
                WHERE R.coddis = :coddis
                    {$filtroVersao}
                ORDER BY R.coddisreq";

        $ret = DB::fetchAll($query, $params);

        return array_column($ret, 'coddisreq');
    }

    /**
     * Retorna lista de disciplinas de responsabilidade de $codpes
     *
     * @param Int $codpes
     * @return Array
     */
    public static function listarDisciplinasPorResponsavel($codpes): array
    {
        $query = 'SELECT D2.codpes, D2.dtainirsp, DGR.*
            FROM DISCIPGRRESP D2
            INNER JOIN DISCIPLINAGR DGR ON DGR.coddis = D2.coddis
                AND DGR.verdis = (
                    SELECT max(verdis) FROM DISCIPLINAGR where coddis = D2.coddis
                )
            WHERE D2.dtafimrsp is NULL
                AND D2.codpes = CONVERT(INT,:codpes)
            ORDER BY DGR.coddis';

        $params['codpes'] = $codpes;
        return self::montarDisciplinas(DB::fetchAll($query, $params));
    }

    /**
     * Lista disciplinas por prefixo.
     *
     * O prefixo define o departamento de origem da disciplina.
     * Deve estar em miúscula ou da forma cadastrada no replicado.
     * As disciplinas retornadas estão ativas mas podem não estar vigentes ainda,
     *   ou seja, a entrar em vigência no futuro.
     * Ex.: SET0199, o prefixo é SET
     *
     * @param String|Array $prefixo
     * @return Array
     * @author Masakik, em 27/5/2024
     * @author MasakiK, em 11/9/2024, comentado dtaatvdis para listar disciplinas ainda não ativadas
     * @author Masakik, em 12/5/2026, refatorado para nao usar like e aceitar array de prefixos
     */
    public static function listarDisciplinasPorPrefixo($prefixo)
    {
        $prefixos = self::toSqlQuotedList($prefixo);
        $query = "SELECT DGR.*
            FROM DISCIPLINAGR AS DGR
            WHERE DGR.verdis = (
                SELECT MAX(D2.verdis) FROM DISCIPLINAGR AS D2 WHERE D2.coddis = DGR.coddis
            )
            AND DGR.dtadtvdis IS NULL
            AND LEFT(DGR.coddis, 3) IN ({$prefixos})
            ORDER BY DGR.nomdis ASC
        ";

        return self::montarDisciplinas(DB::fetchAll($query));
    }

    /**
     * Lista os prefixos das disciplinas de graduação ativas da unidade
     *
     * Prefixo são os 3 primeiros digitos do campo coddis, que correspondem ao departamento de origem da disciplina.
     *
     * @return Array lista com prefixos das disciplinas
     * @author Masakik, em 30/3/2026
     */
    public static function listarPrefixosDisciplinas()
    {
        $query = "SELECT DISTINCT LEFT(D1.coddis, 3) AS prefixo
            FROM DISCIPLINAGR D1
            WHERE D1.coddis IN (SELECT coddis FROM DISCIPGRCODIGO WHERE DISCIPGRCODIGO.codclg IN (__codundclgs__))
            AND D1.dtadtvdis IS NULL -- nao foi desativado
            AND D1.dtaatvdis IS NOT NULL -- foi ativado
            ORDER BY prefixo ASC";
        $ret = DB::fetchAll($query);
        return array_column($ret, 'prefixo');
    }

    /**
     * Ajustado do replicado para incluir o nome do ministrante da disciplina
     * Porém se a disciplina tem mais de um ministrante ele retornará em linhas separadas.
     *
     * 5/8/2024 Incluído o retorno de disciplinas com stamtr = I (inscrito), E (Excluído) e P (pre-matricula)
     *
     * @author Masakik, em 21/5/2024
     */
    public static function obterGradeHoraria($codpes)
    {
        $current = date("Y") . (date("m") > 6 ? 2 : 1);

        $query = "SELECT h.coddis, h.codtur, o.diasmnocp, ph.horent, ph.horsai,
                M.codpes codpesmin, P.nompesttd nompesmin
                , h.stamtr
            FROM HISTESCOLARGR h
            INNER JOIN OCUPTURMA o ON (h.coddis = o.coddis AND h.codtur = o.codtur)
            INNER JOIN PERIODOHORARIO ph ON (o.codperhor = ph.codperhor)
            INNER JOIN MINISTRANTE M ON (h.coddis = M.coddis AND h.codtur = M.codtur)
            INNER JOIN PESSOA P ON (P.codpes = M.codpes)
            WHERE h.codpes = convert(int,:codpes) AND h.codtur LIKE '%{$current}%'
                AND (h.stamtr = 'M' OR h.stamtr = 'I' OR h.stamtr = 'E' or h.stamtr = 'P')";
        $param = [
            'codpes' => $codpes,
        ];
        $res = DB::fetchAll($query, $param);

        $ret = [];
        foreach ($res as $k => $d) {
            $n = next($d);

            if (is_array($n) && $n['coddis'] == $d['coddis'] && $n['codtur'] == $d['codtur'] && $n['diasmnocp'] == $d['diasmnocp'] && $n['horent'] == $d['horent'] && $n['horsai'] == $d['horsai']) {
                $res[$k + 1]['nompesmin'] .= ', ' . $d['nompesmin'];
            } else {
                $d['statusMatricula'] = self::$stamtr[$d['stamtr']]; // obtendo stamtr por extenso
                $ret[] = $d;
            }
        }

        return $ret;
    }

    /**
     * Método para listar as disciplinas de graduação ativas
     *
     * Alterado o nome do método e aplicado filtro de disciplinas desativadas (4/2022)
     *
     * 11/9/2024 - Alterado do replicado para pegar disciplinas que ainda não estão ativadas
     *
     * @return Array lista com com disciplinas
     * @author André Canale Garcia <acgarcia@sc.sp.br> (antes de 4/2022)
     * @author Masakik, em 7/5/2024, fix #565 - aplicado filtro de disciplinas não ativadas
     * @author Masakik, em 13/5/2026, incluindo os responsáveis como array dentro de cada disciplina
     */
    public static function listarDisciplinas()
    {
        $query = "SELECT DGR.*
            FROM DISCIPLINAGR AS DGR
            WHERE DGR.verdis = COALESCE(
                (
                    SELECT MAX(D2.verdis)
                    FROM DISCIPLINAGR D2
                    WHERE D2.coddis = DGR.coddis
                    AND D2.dtadtvdis IS NULL -- não desativas
                    AND D2.dtaatvdis IS NOT NULL -- e ativadas -> disciplinas vigentes
                ),
                (
                    SELECT MAX(D3.verdis)
                    FROM DISCIPLINAGR D3
                    WHERE D3.coddis = DGR.coddis
                    AND D3.dtadtvdis IS NULL
                    AND D3.dtaatvdis IS NULL -- nao está ativada mas
                    AND D3.dtaultalt IS NOT NULL --há data de alteração: parecem ser disciplinas novas
                )
            )
                AND DGR.coddis IN (
                    SELECT coddis FROM DISCIPGRCODIGO
                    WHERE DISCIPGRCODIGO.codclg IN (__codundclgs__)
                )
            ORDER BY DGR.nomdis ASC";

        $res = DB::fetchAll($query);
        return self::montarDisciplinas($res);
    }

    /**
     * Enriqueçe a lista de disciplinas com responsáveis e descrição da situação.
     *
     * Para cada disciplina:
     * - adiciona o índice `responsaveis`
     * - adiciona o índice `sitdistxt`
     * - remove campos auxiliares (`codpes`, `dtainirsp`) quando presentes
     *
     * @param array $disciplinas Lista de disciplinas retornadas do banco.
     * @return array  Lista de disciplinas processadas.
     */
    private static function montarDisciplinas(array $disciplinas): array
    {
        if (empty($disciplinas)) {
            return [];
        }
        $responsaveis = self::listarResponsaveisDisciplina(array_column($disciplinas, 'coddis'));
        $responsaveisPorCoddis = self::agruparResponsaveisPorCoddis($responsaveis);
        foreach ($disciplinas as &$disc) {
            unset($disc['codpes'], $disc['dtainirsp']);
            $disc['responsaveis'] = $responsaveisPorCoddis[$disc['coddis']] ?? [];
            $disc['sitdistxt'] = self::$sitdis[$disc['sitdis']] ?? '';
        }
        unset($disc);
        return $disciplinas;
    }

    /**
     * Método para listar as turmas de uma disciplina,
     * bem como os ministrantes e os resultados dos alunos:
     * (Aprovados, reprovados, em recuperação, etc.
     *
     * @param Int $coddis
     * @param Int $anoInicio
     * @param Int $anoFim
     * @return Array lista com resultados de cada turma da disciplina
     * @author Leandro Ramos <leandroramos@usp.br>
     */
    public static function listarTurmasResultados($coddis, $anoInicio, $anoFim)
    {
        $query = "SELECT
                t.codtur AS 'codigoTurma',
                p.nompes AS 'ministrante',
                -- Total de matriculados
                (t.nummtr + t.nummtropt + t.nummtrturcpl + t.nummtrecr) AS 'matriculados',
                -- Aprovados
                COUNT(DISTINCT CASE WHEN h.rstfim IN ('A', 'AR') THEN h.codpes END) AS 'aprovados',
                -- Reprovados
                COUNT(DISTINCT CASE WHEN h.rstfim IN ('RA', 'RF', 'RN') THEN h.codpes END) AS 'reprovados',
                -- De Recuperação
                COUNT(DISTINCT CASE WHEN (h.rstfim = 'R' OR h.notfim2 IS NOT NULL) THEN h.codpes END) AS 'recuperacao',
                -- Recuperação Aprovado
                COUNT(DISTINCT CASE WHEN (h.rstfim = 'R' OR h.notfim2 IS NOT NULL)
                                   AND h.rstfim IN ('A', 'AR') THEN h.codpes END) AS 'recuperacaoAprovados',
                -- Recuperação Reprovado
                COUNT(DISTINCT CASE WHEN (h.rstfim = 'R' OR h.notfim2 IS NOT NULL)
                                   AND h.rstfim IN ('RA', 'RF', 'RN') THEN h.codpes END) AS 'recuperacaoReprovados',
                -- Média da Turma
                AVG(
                    CASE
                        WHEN h.notfim IS NULL AND h.notfim2 IS NULL THEN NULL
                        WHEN h.notfim2 IS NULL THEN h.notfim
                        WHEN h.notfim > h.notfim2 THEN h.notfim
                        ELSE h.notfim2
                    END
                ) AS 'mediaTurma'
            FROM dbo.TURMAGR t
            INNER JOIN dbo.HISTESCOLARGR h
                ON h.codtur = t.codtur
                AND h.coddis = t.coddis
                AND h.verdis = t.verdis
                AND h.coddis = :coddis
                AND SUBSTRING(h.codtur, 1, 4) BETWEEN :anoInicio AND :anoFim
            INNER JOIN dbo.OCUPTURMA o
                ON t.codtur = o.codtur
                AND t.coddis = o.coddis
                AND t.verdis = o.verdis
            INNER JOIN dbo.MINISTRANTE m
                ON m.codtur = o.codtur
                AND m.coddis = o.coddis
                AND m.verdis = o.verdis
                AND m.codperhor = o.codperhor
                AND m.diasmnocp = o.diasmnocp
                AND m.dtainiocp = o.dtainiocp
            INNER JOIN dbo.PESSOA p
                ON m.codpes = p.codpes
            GROUP BY
                t.codtur,
                p.nompes,
                t.nummtr,
                t.nummtropt,
                t.nummtrturcpl,
                t.nummtrecr
            ORDER BY t.codtur";

        $param = [
            'coddis' => $coddis,
            'anoInicio' => $anoInicio,
            'anoFim' => $anoFim,
        ];

        $ret = DB::fetchAll($query, $param);
        return $ret;
    }

    /**
     * Método para obter o detalhamento da carga horária acumulada de alunos.
     *
     * @param int|null $codpes
     * @param int|null $codcur
     * @param int|null $ano_ingresso
     * @return Array Lista com dados dos alunos
     * @author Vinicius Rafael, em 16/06/2026
     */
    public static function obterCargaHorariaAcumuladaAluno($codpes = null, $codcur = null, $ano_ingresso = null)
    {
        $whereConditions = [
            "v.tipvin = 'ALUNOGR'",
            "v.sitatl = 'A'",
            "h.rstfim IS NOT NULL",
            "h.rstfim NOT IN ('RA', 'RF', 'RN', 'T')",
            "h.stamtr NOT IN ('E', 'R')",
            "h.discrl IN ('O', 'L', 'C')",
            "(ISNULL(h.dtavalfim, h.dtacrihst) >= v.dtainivin OR h.rstfim = 'D')"
        ];

        $param = [];

        if (!empty($codpes)) {
            $whereConditions[] = "v.codpes = :codpes";
            $param['codpes'] = $codpes;
        }
        if (!empty($codcur)) {
            $whereConditions[] = "v.codcurgrd = :codcur";
            $param['codcur'] = $codcur;
        }
        if (!empty($ano_ingresso)) {
            $whereConditions[] = "YEAR(v.dtainivin) = :ano_ingresso";
            $param['ano_ingresso'] = $ano_ingresso;
        }

        $whereClause = implode(" AND ", $whereConditions);

        $query = "SELECT
                v.codpes,
                v.nompes,
                em.codema AS email,
                v.codcurgrd AS codcur,
                hh.codhab,
                YEAR(v.dtainivin) AS ano_ingresso,

                -- Carga de disciplinas obrigatórias
                SUM(
                    CASE WHEN h.discrl = 'O' THEN
                        (ISNULL(d.creaul, 0) * 15) + (ISNULL(d.cretrb, 0) * 30)
                    ELSE 0 END
                ) AS carga_obrigatoria,

                -- Carga de disciplinas optativas (L ou C)
                SUM(
                    CASE WHEN h.discrl IN ('L', 'C') THEN
                        (ISNULL(d.creaul, 0) * 15) + (ISNULL(d.cretrb, 0) * 30)
                    ELSE 0 END
                ) AS carga_optativa,

                -- Carga de estágio
                SUM(
                    CASE
                        WHEN ISNULL(d.cgahoreto, 0) > 0 THEN d.cgahoreto
                        WHEN d.nomdis COLLATE Latin1_General_CI_AI LIKE '%estagio%' THEN
                            (ISNULL(d.creaul, 0) * 15) + (ISNULL(d.cretrb, 0) * 30)
                        ELSE 0
                    END
                ) AS carga_estagio,

                -- Carga de atividades complementares
                COALESCE(ac.carga_complementar, 0) AS carga_complementar,

                -- Carga de atividades extensionistas
                COALESCE(aex.carga_aex_horas, 0) +
                SUM(
                    CASE
                        WHEN h.rstfim IN ('A', 'D') AND d.cgahoratvext IS NOT NULL THEN d.cgahoratvext
                        ELSE 0
                    END
                ) AS carga_extensionista

            FROM VINCULOPESSOAUSP v
            INNER JOIN HISTESCOLARGR h ON h.codpes = v.codpes
            INNER JOIN HABILPROGGR hh ON hh.codpes = v.codpes AND hh.codcur = v.codcurgrd
            LEFT JOIN DISCIPLINAGR d
                ON  d.coddis    = h.coddis
                AND d.dtaatvdis = (
                    SELECT TOP 1 d2.dtaatvdis
                    FROM DISCIPLINAGR d2
                    WHERE d2.coddis = h.coddis
                    AND (
                        (
                            d2.dtaatvdis <= ISNULL(h.dtavalfim, h.dtacrihst)
                            AND (d2.dtadtvdis IS NULL OR ISNULL(h.dtavalfim, h.dtacrihst) <= d2.dtadtvdis)
                        )
                        OR NOT EXISTS (
                            SELECT 1 FROM DISCIPLINAGR d3 WHERE d3.coddis = h.coddis
                                AND d3.dtaatvdis <= ISNULL(h.dtavalfim, h.dtacrihst)
                                AND (d3.dtadtvdis IS NULL OR ISNULL(h.dtavalfim, h.dtacrihst) <= d3.dtadtvdis)
                        )
                    )
                    ORDER BY
                        CASE WHEN d2.dtaatvdis <= ISNULL(h.dtavalfim, h.dtacrihst) AND (d2.dtadtvdis IS NULL OR ISNULL(h.dtavalfim, h.dtacrihst) <= d2.dtadtvdis)
                            THEN 0 ELSE 1 END ASC, d2.dtaatvdis DESC
                )
            LEFT JOIN EMAILPESSOA em ON em.codpes = v.codpes AND em.stamtr = 'S'

            LEFT JOIN (
                SELECT codpes, SUM(ISNULL(cgahorapr, 0)) AS carga_complementar
                FROM ATIVIDADEALUNOGR
                GROUP BY codpes
            ) ac ON ac.codpes = v.codpes

            LEFT JOIN (
                SELECT codpes, SUM(cgahorrlzaex) / 60.0 AS carga_aex_horas
                FROM AEXINSCRICAO
                GROUP BY codpes
            ) aex ON aex.codpes = v.codpes

            WHERE {$whereClause}
                AND NOT EXISTS (
                    SELECT 1 FROM REQUERHISTESC r INNER JOIN EQUIVEXTERNAGR eq ON eq.codrqm = r.codrqm AND eq.codpes = r.codpes
                    WHERE r.codpes = h.codpes AND r.coddis = h.coddis
                )
                AND NOT (
                    hh.codhab IN (100, 200)
                    AND h.coddis IN ('1800040', 'IAU0955')
                )
                AND (
                    EXISTS (
                        SELECT 1 FROM HABILTURMA ht
                        WHERE ht.coddis = h.coddis
                        AND ht.verdis = h.verdis
                        AND ht.codtur = h.codtur
                        AND ISNULL(ht.numseqtur, 0) = ISNULL(h.numseqtur, 0)
                        AND ht.codcur = v.codcurgrd
                        AND ht.codhab = hh.codhab
                    )
                    OR
                    (
                        NOT EXISTS (
                            SELECT 1 FROM HABILTURMA ht
                            WHERE ht.coddis = h.coddis
                            AND ht.verdis = h.verdis
                            AND ht.codtur = h.codtur
                            AND ISNULL(ht.numseqtur, 0) = ISNULL(h.numseqtur, 0)
                            AND ht.codcur = v.codcurgrd
                        )
                        AND (
                            (hh.codhab = 0   AND h.coddis NOT LIKE 'IAU%')
                            OR
                            (hh.codhab = 100 AND h.coddis LIKE 'IAU%')
                            OR
                            (hh.codhab = 200 AND h.coddis LIKE 'IAU%')
                        )
                    )
                )
            GROUP BY
                v.codpes,
                v.nompes,
                em.codema,
                v.codcurgrd,
                hh.codhab,
                YEAR(v.dtainivin),
                ac.carga_complementar,
                aex.carga_aex_horas";

        return DB::fetchAll($query, $param);
    }
    
    /**
     * Método para obter a ocupação e horários a partir de uma lista de pares [coddis, codtur].
     *
     * @param array $turmasCurso Array de arrays contendo ['coddis' => ..., 'codtur' => ...]
     * @return array
     * @author Vinicius Rafael, em 25/09/2026
     */
    public static function obterHorariosOcupacaoTurmas(array $turmasCurso)
    {
        if (empty($turmasCurso)) {
            return [];
        }

        $whereClauses = [];
        $params = [];

        foreach (array_values($turmasCurso) as $index => $turma) {
            $keyDis = 'coddis' . $index;
            $keyTur = 'codtur' . $index;

            $coddis = trim($turma['coddis']);
            $codtur = trim($turma['codtur']);

            $whereClauses[] = "(o.coddis LIKE :{$keyDis} AND o.codtur LIKE :{$keyTur})";

            $params[$keyDis] = $coddis;
            $params[$keyTur] = $codtur;
        }

        $whereClause = implode(' OR ', $whereClauses);

        $query = "SELECT DISTINCT
                    RTRIM(LTRIM(o.coddis)) AS coddis, 
                    RTRIM(LTRIM(o.codtur)) AS codtur, 
                    RTRIM(LTRIM(o.diasmnocp)) AS diasmnocp, 
                    COALESCE(p.horent, '') AS horent, 
                    COALESCE(p.horsai, '') AS horsai 
                FROM OCUPTURMA o 
                LEFT JOIN PERIODOHORARIO p ON o.codperhor = p.codperhor 
                WHERE {$whereClause}";

        return DB::fetchAll($query, $params);
    }

    /**
     * Lista os cursos e habilitações da unidade, incluindo dupla formação,
     * exceto o curso/habilitação 18023/100.
     *
     * Refatorado de listarCursosHabilitacoes()
     *
     * @return Array
     * @author Vinicius Rafael, em 29/09/2026
     */
    public static function listarTodosCursosHabilitacoes()
    {
        $query = " SELECT C.*, H.* FROM CURSOGR C
            INNER JOIN HABILITACAOGR H ON C.codcur = H.codcur
            WHERE ( C.codclg IN (__codundclgs__) 
                    OR (C.codcur = 99002 AND H.codhab = 100)
                )
                AND NOT (C.codcur = 18023 AND H.codhab = 100) -- Exclui especificamente o 18023/100
                AND ( (C.dtaatvcur IS NOT NULL) AND (C.dtadtvcur IS NULL) ) -- curso ativo
                AND ( (H.dtaatvhab IS NOT NULL) AND (H.dtadtvhab IS NULL) ) -- habilitação ativa
            ORDER BY C.nomcur, H.nomhab ASC";

        $ret = DB::fetchAll($query);
        return $ret;
    }

    /**
     * Retorna os alunos com convênio PEC-G por intervalo de anos.
     *
     * @param int $anoInicio
     * @param int $anoFim
     * @return array
     * @author Vinicius Rafael, em 09/10/2026
     */
    public static function obterAlunosPecg(int $anoInicio, int $anoFim)
    {
        $query = "
            SELECT DISTINCT
                YEAR(p.dtaing) AS ano_ingresso,
                p.codpes AS numero_usp,
                v_aluno.nompes AS nome_aluno,
                e.codema AS email_aluno,
                v_tutor.nompes AS professor_tutor,
                pais.nompas AS pais,
                CASE 
                    WHEN p.stapgm = 'A' THEN 'Ativo'
                    ELSE p.tipencpgm
                END AS situacao,
                c.nomcur AS curso
            FROM PROGRAMAGR p
            INNER JOIN VINCULOPESSOAUSP v_aluno 
                ON p.codpes = v_aluno.codpes 
                AND v_aluno.tipvin = 'ALUNOGR'
                AND v_aluno.codclg IN (97, 18)
            LEFT JOIN (
                SELECT 
                    codpes,
                    MIN(codema) AS codema
                FROM EMAILPESSOA
                WHERE stausp = 'S'
                GROUP BY codpes
            ) e 
                ON p.codpes = e.codpes
            LEFT JOIN HABILPROGGR h 
                ON p.codpes = h.codpes 
                AND p.codpgm = h.codpgm
            LEFT JOIN CURSOGR c 
                ON h.codcur = c.codcur
            LEFT JOIN (
                SELECT DISTINCT codpes, nompes 
                FROM VINCULOPESSOAUSP
            ) v_tutor 
                ON p.codpestut = v_tutor.codpes
            LEFT JOIN PAIS pais 
                ON p.codpascvn = pais.codpas
            WHERE 
                YEAR(p.dtaing) BETWEEN :ano_inicio AND :ano_fim
                AND p.tiping LIKE '%PEC-G'
            ORDER BY 
                ano_ingresso DESC, 
                v_aluno.nompes ASC
        ";

        $param = [
            'ano_inicio' => $anoInicio,
            'ano_fim'    => $anoFim,
        ];

        return DB::fetchAll($query, $param);
    }

    /**
     * Alunos com matrícula encerrada no ano
     */
    public static function listarEncerramentosDeMatricula(int $codcur, int $ano): array
    {
        $query = "
            SELECT DISTINCT
                p.codpes AS numero_usp,
                p.nompes AS nome_aluno,
                YEAR(pgr.dtaing) AS ano_ingresso,
                pgr.tiping AS tipo_ingresso,
                COALESCE(pgr.tipencpgm, h.tipenchab, hpg.motstapgm) AS motivo_desligamento,
                hpg.anoref AS ano_desligamento,
                hpg.perref AS semestre_desligamento,
                pgr.stapgm AS status_atual
            FROM PROGRAMAGR pgr
            INNER JOIN PESSOA p ON pgr.codpes = p.codpes
            INNER JOIN HABILPROGGR h ON pgr.codpes = h.codpes AND pgr.codpgm = h.codpgm
            INNER JOIN HISTPROGGR hpg ON pgr.codpes = hpg.codpes AND pgr.codpgm = hpg.codpgm
            WHERE
                hpg.stapgm = 'E'
                AND h.codcur = :codcur
                AND hpg.anoref = :ano
                AND (pgr.tipencpgm NOT LIKE '%Conclusão%' OR pgr.tipencpgm IS NULL)
                AND (h.tipenchab NOT LIKE '%Conclusão%' OR h.tipenchab IS NULL)
                AND (hpg.anoref - YEAR(pgr.dtaing)) < 5
            ORDER BY ano_ingresso, nome_aluno
        ";

        return DB::fetchAll($query, ['codcur' => $codcur, 'ano' => $ano]);
    }

    /**
     * Relatório artigo 76: alunos em situação de desligamento
     *
     * Alunos com menos de 20% de créditos aprovados (aprovados + dispensados)
     * nos 2 últimos semestres com matrícula até o semestre de apuração.
     *
     * @param string   $semAtual Semestre de apuração no formato AAAAS (ex.: '20262')
     * @param int|null $codcur   Código do curso (opcional; null = todos os cursos)
     */
    public static function listarAlunosBaixoRendimento(string $semAtual, ?int $codcur = null): array
    {
        if (! preg_match('/^\d{4}[12]$/', $semAtual)) {
            throw new \InvalidArgumentException('Semestre de apuração inválido.');
        }

        $filtroCurso = $codcur !== null ? 'AND C.codcur = ' . (int) $codcur : '';

        $query = <<<'SQL'
            WITH HistDeduplicado AS (
                SELECT
                    H.codpes,
                    H.codpgm,
                    H.coddis,
                    LEFT(H.codtur, 5) AS sem,
                    H.stamtr,
                    MAX(LTRIM(RTRIM(ISNULL(H.rstfim, '')))) AS rstfim,
                    MAX(ISNULL(D.creaul, 0) + ISNULL(D.cretrb, 0)) AS creditos,
                    MAX(CASE 
                        WHEN LEN(LTRIM(RTRIM(H.codtur))) >= 7 AND ISNUMERIC(SUBSTRING(LTRIM(RTRIM(H.codtur)), 6, 2)) = 1
                        THEN CAST(SUBSTRING(LTRIM(RTRIM(H.codtur)), 6, 2) AS INT)
                        ELSE 0 
                    END) AS num_turma,
                    MAX(CAST(YEAR(H.dtacrihst) AS VARCHAR(4)) + CASE WHEN MONTH(H.dtacrihst) <= 6 THEN '1' ELSE '2' END) AS sem_criacao
                FROM HISTESCOLARGR H
                LEFT JOIN DISCIPLINAGR D
                    ON H.coddis = D.coddis AND H.verdis = D.verdis
                WHERE H.stamtr = 'M'
                  AND LEFT(H.codtur, 5) <= @SemAtual
                GROUP BY
                    H.codpes,
                    H.codpgm,
                    H.coddis,
                    LEFT(H.codtur, 5),
                    H.stamtr
            )
            SELECT
                CAST(P.codpes AS VARCHAR(12)) + '/' + CAST(PG.codpgm AS VARCHAR(3)) AS numusp,
                P.nompes AS aluno,
                EmailAluno.codema AS email_aluno,
                PTutor.nompes AS professor_tutor,
                EmailTutor.codema AS email_tutor,
                CAST(C.codcur AS VARCHAR(10)) + ' - ' + LTRIM(RTRIM(C.nomcur)) AS curso,
                CAST(YEAR(PG.dtaing) AS VARCHAR(4)) + '/' + CASE WHEN MONTH(PG.dtaing) <= 6 THEN '1' ELSE '2' END AS ingresso,

                SUM(CASE 
                    WHEN H.sem = '0' AND H.rstfim = 'D' 
                         AND H.sem_criacao = (CAST(YEAR(PG.dtaing) AS VARCHAR(4)) + CASE WHEN MONTH(PG.dtaing) <= 6 THEN '1' ELSE '2' END)
                    THEN H.creditos
                    WHEN H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' 
                         AND H.num_turma < 80
                    THEN H.creditos
                    ELSE 0 
                END) AS curso_matric,

                SUM(CASE 
                    WHEN H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' 
                         AND H.num_turma < 80 
                         AND H.rstfim = 'A' 
                    THEN H.creditos ELSE 0 
                END) AS curso_aprov,

                SUM(CASE 
                    WHEN H.sem = '0' AND H.rstfim = 'D' 
                         AND H.sem_criacao = (CAST(YEAR(PG.dtaing) AS VARCHAR(4)) + CASE WHEN MONTH(PG.dtaing) <= 6 THEN '1' ELSE '2' END)
                    THEN H.creditos
                    WHEN H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' 
                         AND H.num_turma < 80 
                         AND H.rstfim = 'D' 
                    THEN H.creditos 
                    ELSE 0 
                END) AS curso_disp,

                SUM(CASE
                    WHEN H.sem >= Sem2.PrimeiroSem AND H.sem <= @SemAtual AND H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]'
                    THEN H.creditos ELSE 0
                END) AS consid_matric,

                SUM(CASE
                    WHEN H.sem >= Sem2.PrimeiroSem AND H.sem <= @SemAtual AND H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]'
                        AND H.rstfim = 'A'
                    THEN H.creditos ELSE 0
                END) AS consid_aprov,

                SUM(CASE
                    WHEN H.sem >= Sem2.PrimeiroSem AND H.sem <= @SemAtual AND H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]'
                        AND H.rstfim = 'D'
                    THEN H.creditos ELSE 0
                END) AS consid_disp,

                CAST(FLOOR(
                    SUM(CASE
                        WHEN H.sem >= Sem2.PrimeiroSem AND H.sem <= @SemAtual AND H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]'
                        THEN H.creditos ELSE 0
                    END) * 0.20
                ) AS INT) AS vinte_pct,

                Sem2.PrimeiroSem AS primeiro_sem_considerado

            FROM PESSOA P
            INNER JOIN PROGRAMAGR PG
                ON P.codpes = PG.codpes

            LEFT JOIN PESSOA PTutor
                ON PG.codpestut = PTutor.codpes

            OUTER APPLY (
                SELECT TOP 1 LTRIM(RTRIM(EA.codema)) AS codema
                FROM EMAILPESSOA EA
                WHERE EA.codpes = P.codpes
                ORDER BY CASE WHEN EA.stausp = 'S' THEN 0 WHEN EA.stamtr = 'S' THEN 1 ELSE 2 END, EA.numseqema DESC
            ) EmailAluno

            OUTER APPLY (
                SELECT TOP 1 LTRIM(RTRIM(ET.codema)) AS codema
                FROM EMAILPESSOA ET
                WHERE ET.codpes = PG.codpestut
                ORDER BY CASE WHEN ET.stausp = 'S' THEN 0 WHEN ET.stamtr = 'S' THEN 1 ELSE 2 END, ET.numseqema DESC
            ) EmailTutor

            OUTER APPLY (
                SELECT TOP 1 HPG.codcur
                FROM HABILPROGGR HPG
                WHERE HPG.codpes = PG.codpes
                  AND HPG.codpgm = PG.codpgm
                ORDER BY HPG.dtaini DESC
            ) CurAtual

            OUTER APPLY (
                SELECT TOP 1 LTRIM(RTRIM(HP.stapgm)) AS StatusNoSemestre
                FROM HISTPROGGR HP
                WHERE HP.codpes = PG.codpes
                  AND HP.codpgm = PG.codpgm
                  AND LTRIM(RTRIM(HP.stapgm)) IN ('A', 'R', 'T', 'E')
                  AND (CAST(HP.anoref AS VARCHAR(4)) + LEFT(LTRIM(RTRIM(HP.perref)), 1)) <= @SemAtual
                ORDER BY HP.dtaoco DESC
            ) StatusRef

            INNER JOIN CURSOGR C
                ON CurAtual.codcur = C.codcur
            LEFT JOIN HistDeduplicado H
                ON PG.codpes = H.codpes AND PG.codpgm = H.codpgm

            OUTER APPLY (
                SELECT
                    MIN(S.sem) AS PrimeiroSem,
                    COUNT(*) AS QtdSemestres
                FROM (
                    SELECT DISTINCT TOP 2 H2.sem
                    FROM HistDeduplicado H2
                    WHERE H2.codpes = PG.codpes
                      AND H2.codpgm = PG.codpgm
                      AND H2.sem <= @SemAtual
                      AND H2.sem LIKE '[0-9][0-9][0-9][0-9][1-2]'
                    ORDER BY H2.sem DESC
                ) S
            ) Sem2

            WHERE
                PG.stapgm IN ('A', 'R', 'T')
                AND StatusRef.StatusNoSemestre IN ('A', 'R', 'E')
                AND (C.codclg = 18 OR C.codcur = 97001)
                @FiltroCurso
                AND Sem2.QtdSemestres = 2

            GROUP BY
                P.codpes,
                PG.codpgm,
                P.nompes,
                EmailAluno.codema,
                PTutor.nompes,
                EmailTutor.codema,
                C.codcur,
                C.nomcur,
                PG.dtaing,
                Sem2.PrimeiroSem

            HAVING
                SUM(CASE WHEN H.sem >= Sem2.PrimeiroSem AND H.sem <= @SemAtual AND H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' THEN H.creditos ELSE 0 END) > 0
                AND
                SUM(CASE WHEN H.sem >= Sem2.PrimeiroSem AND H.sem <= @SemAtual AND H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' AND H.rstfim IN ('A', 'D') THEN H.creditos ELSE 0 END)
                <
                FLOOR(SUM(CASE WHEN H.sem >= Sem2.PrimeiroSem AND H.sem <= @SemAtual AND H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' THEN H.creditos ELSE 0 END) * 0.20)

            ORDER BY
                P.nompes;
            SQL;

        $query = str_replace(
            ['@SemAtual', '@FiltroCurso'],
            ["'" . $semAtual . "'", $filtroCurso],
            $query
        );

        return DB::fetchAll($query);
    }

    /**
     * Relatório de prazo máximo de duração do curso
     *
     * @param string   $semAtual Semestre de apuração no formato AAAAS (ex.: '20262')
     * @param int|null $codcur   Código do curso (opcional; null = todos os cursos)
     */
    public static function listarAlunosPrazoMaximo(string $semAtual, ?int $codcur = null): array
    {
        if (! preg_match('/^\d{4}[12]$/', $semAtual)) {
            throw new \InvalidArgumentException('Semestre de apuração inválido.');
        }

        $filtroCurso = $codcur !== null ? 'AND C.codcur = ' . (int) $codcur : '';

        $query = <<<'SQL'
        WITH HistDeduplicado AS (
            SELECT
                H.codpes,
                H.codpgm,
                H.coddis,
                LEFT(H.codtur, 5) AS sem,
                H.stamtr,
                MAX(LTRIM(RTRIM(ISNULL(H.rstfim, '')))) AS rstfim,
                MAX(ISNULL(D.creaul, 0) + ISNULL(D.cretrb, 0)) AS creditos,
                MAX(CASE 
                    WHEN LEN(LTRIM(RTRIM(H.codtur))) >= 7 AND ISNUMERIC(SUBSTRING(LTRIM(RTRIM(H.codtur)), 6, 2)) = 1
                    THEN CAST(SUBSTRING(LTRIM(RTRIM(H.codtur)), 6, 2) AS INT)
                    ELSE 0 
                END) AS num_turma,
                MAX(CAST(YEAR(H.dtacrihst) AS VARCHAR(4)) + CASE WHEN MONTH(H.dtacrihst) <= 6 THEN '1' ELSE '2' END) AS sem_criacao
            FROM HISTESCOLARGR H
            LEFT JOIN DISCIPLINAGR D
                ON H.coddis = D.coddis AND H.verdis = D.verdis
            WHERE H.stamtr = 'M'
              AND LEFT(H.codtur, 5) <= @SemAtual
            GROUP BY
                H.codpes,
                H.codpgm,
                H.coddis,
                LEFT(H.codtur, 5),
                H.stamtr
        ),
        ParametroSem AS (
            SELECT 
                @SemAtual AS sem_atual,
                (CAST(LEFT(@SemAtual, 4) AS INT) * 2 + CAST(RIGHT(@SemAtual, 1) AS INT)) AS idx_sem_atual
        )
        SELECT
            CAST(P.codpes AS VARCHAR(12)) + '/' + CAST(PG.codpgm AS VARCHAR(3)) AS numusp,
            P.nompes AS nome,
            EmailAluno.codema AS email_aluno,
            PTutor.nompes AS prof_tutor,
            EmailTutor.codema AS email_tutor,
            CAST(C.codcur AS VARCHAR(10)) + ' - ' + LTRIM(RTRIM(C.nomcur)) AS curso,
            CAST(YEAR(PG.dtaing) AS VARCHAR(4)) + '/' + CASE WHEN MONTH(PG.dtaing) <= 6 THEN '1' ELSE '2' END AS ano_ingresso,
            SUM(CASE 
                WHEN H.sem = '0' AND H.rstfim = 'D' 
                     AND H.sem_criacao = (CAST(YEAR(PG.dtaing) AS VARCHAR(4)) + CASE WHEN MONTH(PG.dtaing) <= 6 THEN '1' ELSE '2' END)
                THEN H.creditos
                WHEN H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' 
                     AND H.num_turma < 80
                THEN H.creditos
                ELSE 0 
            END) AS creditos_matric,
            SUM(CASE 
                WHEN H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' 
                     AND H.num_turma < 80 
                     AND H.rstfim = 'A' 
                THEN H.creditos ELSE 0 
            END) AS creditos_aprov,
            SUM(CASE 
                WHEN H.sem = '0' AND H.rstfim = 'D' 
                     AND H.sem_criacao = (CAST(YEAR(PG.dtaing) AS VARCHAR(4)) + CASE WHEN MONTH(PG.dtaing) <= 6 THEN '1' ELSE '2' END)
                THEN H.creditos
                WHEN H.sem LIKE '[0-9][0-9][0-9][0-9][1-2]' 
                     AND H.num_turma < 80 
                     AND H.rstfim = 'D' 
                THEN H.creditos 
                ELSE 0 
            END) AS creditos_disp,
            (
                PS.idx_sem_atual 
                - (YEAR(PG.dtaing) * 2 + CASE WHEN MONTH(PG.dtaing) <= 6 THEN 1 ELSE 2 END) 
                + 1
            ) AS semestres_curs,
            ISNULL(Trancamentos.qtd_tranc, 0) AS semestres_tranc,
            DurHabil.durmaxhab AS duracao_max_curso,
            HabAbertas.lista_habilitacoes AS habilitacoes_abertas
        FROM PESSOA P
        CROSS JOIN ParametroSem PS
        INNER JOIN PROGRAMAGR PG
            ON P.codpes = PG.codpes
        LEFT JOIN PESSOA PTutor
            ON PG.codpestut = PTutor.codpes
        OUTER APPLY (
            SELECT TOP 1 LTRIM(RTRIM(EA.codema)) AS codema
            FROM EMAILPESSOA EA
            WHERE EA.codpes = P.codpes
            ORDER BY CASE WHEN EA.stausp = 'S' THEN 0 WHEN EA.stamtr = 'S' THEN 1 ELSE 2 END, EA.numseqema DESC
        ) EmailAluno
        OUTER APPLY (
            SELECT TOP 1 LTRIM(RTRIM(ET.codema)) AS codema
            FROM EMAILPESSOA ET
            WHERE ET.codpes = PG.codpestut
            ORDER BY CASE WHEN ET.stausp = 'S' THEN 0 WHEN ET.stamtr = 'S' THEN 1 ELSE 2 END, ET.numseqema DESC
        ) EmailTutor
        OUTER APPLY (
            SELECT TOP 1 HPG.codcur, HPG.codhab
            FROM HABILPROGGR HPG
            WHERE HPG.codpes = PG.codpes
              AND HPG.codpgm = PG.codpgm
            ORDER BY HPG.dtaini DESC
        ) CurAtual
        OUTER APPLY (
            SELECT STUFF((
                SELECT '; ' + CAST(HPG2.codcur AS VARCHAR(10)) + '/' + CAST(HPG2.codhab AS VARCHAR(10)) + '-' + CONVERT(VARCHAR(10), HPG2.dtaini, 103)
                FROM HABILPROGGR HPG2
                WHERE HPG2.codpes = PG.codpes
                  AND HPG2.codpgm = PG.codpgm
                  AND HPG2.dtafim IS NULL
                ORDER BY HPG2.dtaini
                FOR XML PATH('')
            ), 1, 2, '') AS lista_habilitacoes
        ) HabAbertas
        OUTER APPLY (
            SELECT TOP 1 HD.durmaxhab
            FROM HABILDURACAO HD
            WHERE HD.codcur = CurAtual.codcur
              AND HD.codhab = CurAtual.codhab
              AND PG.dtaing >= HD.dtainivaldur
              AND (HD.dtafimvaldur IS NULL OR PG.dtaing <= HD.dtafimvaldur)
            ORDER BY HD.dtainivaldur DESC
        ) DurHabil
        OUTER APPLY (
            SELECT COUNT(DISTINCT CAST(HP.anoref AS VARCHAR(4)) + LEFT(LTRIM(RTRIM(HP.perref)), 1)) AS qtd_tranc
            FROM HISTPROGGR HP
            WHERE HP.codpes = PG.codpes
              AND HP.codpgm = PG.codpgm
              AND LTRIM(RTRIM(HP.stapgm)) = 'T'
              AND (CAST(HP.anoref AS VARCHAR(4)) + LEFT(LTRIM(RTRIM(HP.perref)), 1)) <= @SemAtual
        ) Trancamentos
        INNER JOIN CURSOGR C
            ON CurAtual.codcur = C.codcur
        LEFT JOIN HistDeduplicado H
            ON PG.codpes = H.codpes AND PG.codpgm = H.codpgm
        WHERE LTRIM(RTRIM(PG.stapgm)) = 'R'
          AND (C.codclg = 18 OR C.codcur = 97001)
          @FiltroCurso
          AND DurHabil.durmaxhab IS NOT NULL
          AND (
              PS.idx_sem_atual 
              - (YEAR(PG.dtaing) * 2 + CASE WHEN MONTH(PG.dtaing) <= 6 THEN 1 ELSE 2 END) 
              + 1
              - ISNULL(Trancamentos.qtd_tranc, 0)
          ) > DurHabil.durmaxhab
          AND PG.dtamaxccl IS NOT NULL
          AND (
              CAST(YEAR(PG.dtamaxccl) AS VARCHAR(4)) + 
              CASE 
                  WHEN MONTH(PG.dtamaxccl) < 7 OR (MONTH(PG.dtamaxccl) = 7 AND DAY(PG.dtamaxccl) <= 15) THEN '1' 
                  ELSE '2' 
              END
          ) < @SemAtual
        GROUP BY
            P.codpes,
            PG.codpgm,
            P.nompes,
            EmailAluno.codema,
            PTutor.nompes,
            EmailTutor.codema,
            C.codcur,
            C.nomcur,
            PG.dtaing,
            DurHabil.durmaxhab,
            PS.idx_sem_atual,
            Trancamentos.qtd_tranc,
            HabAbertas.lista_habilitacoes
        ORDER BY
            P.nompes;
        SQL;

        $query = str_replace(
            ['@SemAtual', '@FiltroCurso'],
            ["'" . $semAtual . "'", $filtroCurso],
            $query
        );

        return DB::fetchAll($query);
    }

    /**
     * Relatório ENADE: situação dos alunos
     *
     * @param array $codpes Números USP
     */
    public static function listarAlunosEnade(array $codpes): array
    {
        $codpes = array_values(array_unique(array_filter(array_map('intval', $codpes), fn($c) => $c > 0)));

        if (empty($codpes)) {
            return [];
        }

        $query = <<<'SQL'
            WITH UltimoVinculo AS (
                SELECT
                    p.codpes AS numero_usp,
                    p.nompes AS nome_aluno,
                    c.nomcur AS nome_curso,
                    h.nomhab AS nome_habilitacao,
                    hpg.dtaini AS data_inicio,
                    CASE pgr.stapgm
                        WHEN 'A' THEN 'Ativo'
                        WHEN 'E' THEN 'Encerrado'
                        WHEN 'T' THEN 'Trancado'
                        WHEN 'R' THEN 'Reativado'
                        WHEN 'S' THEN 'Suspenso'
                        WHEN 'P' THEN 'Pendente'
                        ELSE pgr.stapgm
                    END AS situacao_aluno,
                    COALESCE(pgr.tipencpgm, hpg.tipenchab) AS motivo_encerramento,
                    CASE
                        WHEN pgr.stapgm = 'E'
                            AND (pgr.tipencpgm LIKE '%Conclus%' OR hpg.tipenchab LIKE '%Conclus%')
                        THEN COALESCE(hpg.dtafim, hpg.dtaclcgru, pgr.dtaini)
                        ELSE NULL
                    END AS data_conclusao,
                    ROW_NUMBER() OVER (
                        PARTITION BY p.codpes
                        ORDER BY
                            CASE WHEN pgr.stapgm = 'A' THEN 0 ELSE 1 END ASC,
                            hpg.dtaini DESC,
                            pgr.codpgm DESC
                    ) AS rn
                FROM PESSOA p
                INNER JOIN PROGRAMAGR pgr ON p.codpes = pgr.codpes
                INNER JOIN HABILPROGGR hpg ON pgr.codpes = hpg.codpes AND pgr.codpgm = hpg.codpgm
                INNER JOIN CURSOGR c ON hpg.codcur = c.codcur
                INNER JOIN HABILITACAOGR h ON hpg.codcur = h.codcur AND hpg.codhab = h.codhab
                WHERE p.codpes IN (__CODPES__)
                AND (hpg.codcur <> 18023 OR hpg.codhab = 0)
            )
            SELECT
                numero_usp,
                nome_aluno,
                nome_curso,
                nome_habilitacao,
                data_inicio,
                situacao_aluno,
                motivo_encerramento,
                data_conclusao
            FROM UltimoVinculo
            WHERE rn = 1
            ORDER BY nome_aluno
            SQL;

        $resultado = [];
        foreach (array_chunk($codpes, 500) as $lote) {
            $sql = str_replace('__CODPES__', implode(',', $lote), $query);
            $resultado = array_merge($resultado, DB::fetchAll($sql));
        }

        return $resultado;
    }

    /**
     * Lista alunos que solicitaram transferência (Interna ou USP) em um intervalo de anos em um determinado curso.
     *
     * @param int $codcur
     * @param int $anoInicio
     * @param int $anoFim
     * @return array
     */
    public static function listarTransferencias(int $codcur, int $anoInicio, int $anoFim): array
    {
        $query = <<<'SQL'
            SELECT DISTINCT
                p.codpes AS numero_usp,
                p.nompes AS nome_aluno,
                CONVERT(VARCHAR(10), pgr_orig.dtaing, 103) AS data_ingresso,
                CONVERT(VARCHAR(10), COALESCE(hpg_orig.dtafim, hist_orig.dtaoco), 103) AS data_transferencia,

                RTRIM(COALESCE(
                    CASE WHEN pgr_orig.tipencpgm LIKE '%Transfer%' THEN pgr_orig.tipencpgm END,
                    CASE WHEN hpg_orig.tipenchab LIKE '%Transfer%' THEN hpg_orig.tipenchab END,
                    hist_orig.motstapgm
                )) AS motivo_transferencia,

                CASE
                    WHEN LTRIM(RTRIM(ISNULL(DestinoCurso.nome_curso_dest, ''))) <> '' THEN 'CURSO'
                    WHEN LTRIM(RTRIM(ISNULL(DestinoHabInterna.nome_curso_dest, ''))) <> '' THEN 'HABILITACAO'
                    WHEN LTRIM(RTRIM(ISNULL(DestinoVinculo.nome_curso_dest, ''))) <> '' THEN 'CURSO'
                    WHEN UPPER(ISNULL(pgr_orig.tipencpgm, '')) LIKE '%EXTERNA%'
                      OR UPPER(ISNULL(hpg_orig.tipenchab, '')) LIKE '%EXTERNA%'
                      OR UPPER(ISNULL(hist_orig.motstapgm, '')) LIKE '%EXTERNA%' THEN 'EXTERNA'
                    ELSE 'NAO_LOCALIZADO'
                END AS destino_tipo,

                CASE
                    -- 1º: Destino encontrado na PROGRAMAGR
                    WHEN LTRIM(RTRIM(ISNULL(DestinoCurso.nome_curso_dest, ''))) <> '' THEN
                        RTRIM(DestinoCurso.nome_curso_dest)
                        + CASE
                            WHEN LTRIM(RTRIM(ISNULL(DestinoCurso.nome_hab_dest, ''))) <> ''
                            THEN ' - ' + RTRIM(DestinoCurso.nome_hab_dest)
                            ELSE ''
                          END
                        + CASE
                            WHEN LTRIM(RTRIM(ISNULL(DestinoCurso.sigla_unidade_dest, ''))) <> ''
                            THEN ' (' + RTRIM(DestinoCurso.sigla_unidade_dest) + ')'
                            ELSE ''
                          END

                    -- 2º: Transferência Interna (mesmo programa, nova habilitação)
                    WHEN LTRIM(RTRIM(ISNULL(DestinoHabInterna.nome_curso_dest, ''))) <> '' THEN
                        RTRIM(DestinoHabInterna.nome_curso_dest)
                        + CASE
                            WHEN LTRIM(RTRIM(ISNULL(DestinoHabInterna.nome_hab_dest, ''))) <> ''
                            THEN ' - ' + RTRIM(DestinoHabInterna.nome_hab_dest)
                            ELSE ''
                          END
                        + CASE
                            WHEN LTRIM(RTRIM(ISNULL(DestinoHabInterna.sigla_unidade_dest, ''))) <> ''
                            THEN ' (' + RTRIM(DestinoHabInterna.sigla_unidade_dest) + ')'
                            ELSE ''
                          END

                    -- 3º: Fallback na VINCULOPESSOAUSP
                    WHEN LTRIM(RTRIM(ISNULL(DestinoVinculo.nome_curso_dest, ''))) <> '' THEN
                        RTRIM(DestinoVinculo.nome_curso_dest)
                        + CASE
                            WHEN LTRIM(RTRIM(ISNULL(DestinoVinculo.nome_hab_dest, ''))) <> ''
                            THEN ' - ' + RTRIM(DestinoVinculo.nome_hab_dest)
                            ELSE ''
                          END
                        + CASE
                            WHEN LTRIM(RTRIM(ISNULL(DestinoVinculo.sigla_unidade_dest, ''))) <> ''
                            THEN ' (' + RTRIM(DestinoVinculo.sigla_unidade_dest) + ')'
                            ELSE ''
                          END

                    ELSE NULL
                END AS destino_nome,

                -- Situação atual no curso de destino
                CASE
                    WHEN LTRIM(RTRIM(ISNULL(DestinoCurso.nome_curso_dest, ''))) <> '' THEN
                        CASE LTRIM(RTRIM(DestinoCurso.stapgm_dest))
                            WHEN 'A' THEN 'Ativo'
                            WHEN 'T' THEN 'Trancado'
                            WHEN 'R' THEN 'Reativado'
                            WHEN 'S' THEN 'Suspenso'
                            WHEN 'P' THEN 'Pendente'
                            WHEN 'E' THEN
                                CASE
                                    WHEN LTRIM(RTRIM(ISNULL(DestinoCurso.tipencpgm_dest, ''))) <> ''
                                    THEN 'Encerrado (' + RTRIM(DestinoCurso.tipencpgm_dest) + ')'
                                    ELSE 'Encerrado'
                                END
                            ELSE ISNULL(RTRIM(DestinoCurso.stapgm_dest), 'Não informado')
                        END

                    WHEN LTRIM(RTRIM(ISNULL(DestinoHabInterna.nome_curso_dest, ''))) <> '' THEN
                        CASE LTRIM(RTRIM(pgr_orig.stapgm))
                            WHEN 'A' THEN 'Ativo'
                            WHEN 'T' THEN 'Trancado'
                            WHEN 'R' THEN 'Reativado'
                            WHEN 'S' THEN 'Suspenso'
                            WHEN 'P' THEN 'Pendente'
                            WHEN 'E' THEN
                                CASE
                                    WHEN LTRIM(RTRIM(ISNULL(pgr_orig.tipencpgm, ''))) <> ''
                                    THEN 'Encerrado (' + RTRIM(pgr_orig.tipencpgm) + ')'
                                    ELSE 'Encerrado'
                                END
                            ELSE ISNULL(RTRIM(pgr_orig.stapgm), 'Não informado')
                        END

                    WHEN LTRIM(RTRIM(ISNULL(DestinoVinculo.nome_curso_dest, ''))) <> '' THEN
                        CASE LTRIM(RTRIM(DestinoVinculo.sitatl_dest))
                            WHEN 'A' THEN 'Ativo'
                            WHEN 'D' THEN 'Desativado / Encerrado'
                            WHEN 'P' THEN 'Pendente'
                            ELSE ISNULL(RTRIM(DestinoVinculo.sitatl_dest), 'Não informado')
                        END

                    ELSE NULL
                END AS situacao_destino

            FROM PROGRAMAGR pgr_orig
            INNER JOIN PESSOA p
                ON pgr_orig.codpes = p.codpes
            INNER JOIN HABILPROGGR hpg_orig
                ON pgr_orig.codpes = hpg_orig.codpes
                AND pgr_orig.codpgm = hpg_orig.codpgm
            LEFT JOIN HISTPROGGR hist_orig
                ON pgr_orig.codpes = hist_orig.codpes
                AND pgr_orig.codpgm = hist_orig.codpgm
                AND hist_orig.stapgm = 'E'

            -- 1. Busca destino em OUTRO programa na USP (PROGRAMAGR)
            OUTER APPLY (
                SELECT TOP 1
                    c_dest.nomcur AS nome_curso_dest,
                    hab_dest.nomhab AS nome_hab_dest,
                    u_dest.sglund AS sigla_unidade_dest,
                    pgr_dest.stapgm AS stapgm_dest,
                    pgr_dest.tipencpgm AS tipencpgm_dest
                FROM PROGRAMAGR pgr_dest
                INNER JOIN HABILPROGGR hpg_dest
                    ON pgr_dest.codpes = hpg_dest.codpes
                    AND pgr_dest.codpgm = hpg_dest.codpgm
                INNER JOIN CURSOGR c_dest
                    ON hpg_dest.codcur = c_dest.codcur
                LEFT JOIN HABILITACAOGR hab_dest
                    ON hpg_dest.codcur = hab_dest.codcur
                    AND hpg_dest.codhab = hab_dest.codhab
                LEFT JOIN UNIDADE u_dest
                    ON c_dest.codclg = u_dest.codund
                WHERE pgr_dest.codpes = pgr_orig.codpes
                  AND pgr_dest.codpgm > pgr_orig.codpgm
                  AND pgr_dest.dtaing >= pgr_orig.dtaing
                ORDER BY pgr_dest.codpgm ASC, hpg_dest.dtaini ASC
            ) DestinoCurso

            -- 2. Busca destino no MESMO programa (Transferência Interna)
            OUTER APPLY (
                SELECT TOP 1
                    c_int.nomcur AS nome_curso_dest,
                    hab_int.nomhab AS nome_hab_dest,
                    u_int.sglund AS sigla_unidade_dest
                FROM HABILPROGGR hpg_int
                INNER JOIN CURSOGR c_int
                    ON hpg_int.codcur = c_int.codcur
                LEFT JOIN HABILITACAOGR hab_int
                    ON hpg_int.codcur = hab_int.codcur
                    AND hpg_int.codhab = hab_int.codhab
                LEFT JOIN UNIDADE u_int
                    ON c_int.codclg = u_int.codund
                WHERE hpg_int.codpes = hpg_orig.codpes
                  AND hpg_int.codpgm = hpg_orig.codpgm
                  AND (hpg_int.codhab <> hpg_orig.codhab OR hpg_int.dtaini > hpg_orig.dtaini)
                ORDER BY hpg_int.dtaini ASC
            ) DestinoHabInterna

            -- 3. Busca destino na VINCULOPESSOAUSP
            OUTER APPLY (
                SELECT TOP 1
                    c_vin.nomcur AS nome_curso_dest,
                    hab_vin.nomhab AS nome_hab_dest,
                    u_vin.sglund AS sigla_unidade_dest,
                    v_dest.sitatl AS sitatl_dest
                FROM VINCULOPESSOAUSP v_dest
                LEFT JOIN CURSOGR c_vin
                    ON v_dest.codcurgrd = c_vin.codcur
                LEFT JOIN HABILITACAOGR hab_vin
                    ON v_dest.codcurgrd = hab_vin.codcur
                    AND v_dest.codhab = hab_vin.codhab
                LEFT JOIN UNIDADE u_vin
                    ON v_dest.codclg = u_vin.codund
                WHERE v_dest.codpes = pgr_orig.codpes
                  AND v_dest.tipvin = 'ALUNOGR'
                  AND v_dest.codcurgrd IS NOT NULL
                  AND v_dest.codcurgrd <> hpg_orig.codcur
                  AND v_dest.dtainivin >= COALESCE(hpg_orig.dtafim, hist_orig.dtaoco, pgr_orig.dtaing)
                ORDER BY v_dest.dtainivin ASC
            ) DestinoVinculo

            WHERE hpg_orig.codcur = :codcur
              AND YEAR(COALESCE(hpg_orig.dtafim, hist_orig.dtaoco)) BETWEEN :ano_ini AND :ano_fim
              AND (
                  (pgr_orig.stapgm = 'E' AND pgr_orig.tipencpgm LIKE '%Transfer%')
                  OR (hpg_orig.tipenchab LIKE '%Transfer%')
                  OR (hist_orig.stapgm = 'E' AND hist_orig.motstapgm LIKE '%Transfer%')
              )
              AND UPPER(ISNULL(pgr_orig.tipencpgm, '')) NOT LIKE '%EXTERNA%'
              AND UPPER(ISNULL(hpg_orig.tipenchab, '')) NOT LIKE '%EXTERNA%'
              AND UPPER(ISNULL(hist_orig.motstapgm, '')) NOT LIKE '%EXTERNA%'
              AND ISNULL(pgr_orig.tipencpgm, '') NOT LIKE '%Conclus%'
              AND ISNULL(pgr_orig.tipencpgm, '') NOT LIKE '%Desist%'
              AND ISNULL(pgr_orig.tipencpgm, '') NOT LIKE '%Cancelamento%'

            ORDER BY nome_aluno
            SQL;

        return DB::fetchAll($query, [
            'codcur'  => $codcur,
            'ano_ini' => $anoInicio,
            'ano_fim' => $anoFim,
        ]);
    }
}