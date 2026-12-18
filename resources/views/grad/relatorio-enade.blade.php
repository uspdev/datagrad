@extends('layouts.app')

@section('content')
  <h4>Relatório ENADE - Alunos participantes</h4>
  <div>
    Lista o curso, habilitação, data de início, situação e data de conclusão do vínculo mais recente dos alunos informados.
  </div>

  <form method="POST" action="">
    @csrf
    <div class="form-group">
      <label for="nuspsTextarea">Forneça uma lista que contenha nomes ou números USP (1 por linha)</label>
      <textarea name="nusps" class="form-control @error('nusps') is-invalid @enderror" id="nuspsTextarea" rows="4">{{ old('nusps') }}</textarea>
      @error('nusps')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>
    <button type="submit" class="btn btn-sm btn-primary spinner mt-3">Enviar</button>
  </form>

  @if ($naoEncontrados)
    <hr>
    <div class="h4">Não encontrados</div>
    @foreach ($naoEncontrados as $nome)
      {{ $nome }}<br>
    @endforeach
  @endif

  @if ($alunos)
    <hr>
    <div class="h4 mt-3">Resultados</div>
    <table class="table table-bordered table-hover table-sm datatable-simples dt-buttons dt-fixed-header">
      <thead class="thead-light">
        <tr>
          <th>Nº USP</th>
          <th>Nome</th>
          <th>Curso</th>
          <th>Habilitação</th>
          <th>Data de início</th>
          <th>Situação</th>
          <th>Motivo do encerramento</th>
          <th>Data de conclusão</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($alunos as $aluno)
          @php
            $dtInicio = !empty($aluno['data_inicio']) ? \Carbon\Carbon::parse($aluno['data_inicio']) : null;
            $dtConclusao = !empty($aluno['data_conclusao']) ? \Carbon\Carbon::parse($aluno['data_conclusao']) : null;
          @endphp
          <tr>
            <td>{{ $aluno['numero_usp'] }}</td>
            <td>{{ $aluno['nome_aluno'] }}</td>
            <td>{{ $aluno['nome_curso'] }}</td>
            <td>{{ $aluno['nome_habilitacao'] ?: '-' }}</td>
            <td data-order="{{ $dtInicio?->format('Y-m-d') }}">
              {{ $dtInicio ? $dtInicio->format('d/m/Y') : '-' }}
            </td>
            <td>{{ $aluno['situacao_aluno'] }}</td>
            <td>{{ $aluno['motivo_encerramento'] ?: '-' }}</td>
            <td data-order="{{ $dtConclusao?->format('Y-m-d') }}">
              {{ $dtConclusao ? $dtConclusao->format('d/m/Y') : '-' }}
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @elseif (!is_null($alunos))
    <hr>
    <div class="alert alert-info">Nenhum aluno com programa/habilitação elegível na graduação foi encontrado para a lista informada.</div>
  @endif

@endsection