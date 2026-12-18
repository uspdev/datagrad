@extends('layouts.app')

@section('content')
  <h4>Relatório transferências</h4>
  <div class="mb-3">
    Lista os alunos do curso selecionado que pediram transferência no período informado, com o destino.
  </div>

  <form method="POST" action="{{ route('graduacao.relatorio.transferencias.post') }}" class="form-inline mb-3">
    @csrf
    <label class="mr-2" for="codcur">Curso</label>
    <select name="codcur" id="codcur" class="form-control mr-3 @error('codcur') is-invalid @enderror" required>
      <option value="">-- Selecione --</option>
      @foreach ($cursos as $c)
        <option value="{{ $c['codcur'] }}" @selected(old('codcur', request('codcur')) == $c['codcur'])>
          ({{ $c['codcur'] }}) {{ $c['nomcur'] }}
        </option>
      @endforeach
    </select>

    <label class="mr-2" for="ano_inicio">De</label>
    <select name="ano_inicio" id="ano_inicio" class="form-control mr-2" required>
      @foreach ($anos as $a)
        <option value="{{ $a }}" @selected(old('ano_inicio', request('ano_inicio', $anoInicioPadrao)) == $a)>{{ $a }}</option>
      @endforeach
    </select>

    <label class="mr-2" for="ano_fim">até</label>
    <select name="ano_fim" id="ano_fim" class="form-control mr-3 @error('ano_fim') is-invalid @enderror" required>
      @foreach ($anos as $a)
        <option value="{{ $a }}" @selected(old('ano_fim', request('ano_fim', $anoFimPadrao)) == $a)>{{ $a }}</option>
      @endforeach
    </select>

    <button type="submit" class="btn btn-primary spinner">Gerar</button>
  </form>

  @error('ano_fim')
    <div class="text-danger mb-3">{{ $message }}</div>
  @enderror

  @if ($alunos)
    <hr>
    <div class="h4 mt-3">Resultados</div>
    <div class="mb-2"><b>{{ count($alunos) }}</b> registro(s) de transferência encontrado(s).</div>

    <table class="table table-bordered table-hover table-sm datatable-simples dt-buttons dt-fixed-header">
      <thead class="thead-light">
        <tr>
          <th>Nº USP</th>
          <th>Nome</th>
          <th>Data de ingresso</th>
          <th>Data da transferência</th>
          <th>Motivo da transferência</th>
          <th>Curso / Unidade de destino</th>
          <th>Situação no destino</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($alunos as $a)
          <tr>
            <td>{{ $a['numero_usp'] }}</td>
            <td>{{ $a['nome_aluno'] }}</td>
            <td>{{ $a['data_ingresso'] }}</td>
            <td>{{ $a['data_transferencia'] }}</td>
            <td>{{ $a['motivo_transferencia'] }}</td>
            <td>{{ $a['destino_nome'] ?? 'Destino não localizado na USP' }}</td>
            <td>{{ $a['situacao_destino'] ?? '-' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center">Nenhuma transferência encontrada para os filtros selecionados.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  @elseif (!is_null($alunos))
    <hr>
    <div class="alert alert-info">Nenhuma transferência encontrada para o curso e o período informados.</div>
  @endif
@endsection