<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Tabuada de {{ $n }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
    table { border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: .5rem .75rem; text-align: right; }
    caption { text-align: left; font-weight: 600; margin-bottom: .5rem; }
    a { text-decoration: none; }
  </style>
</head>
<body>
  <h1>Tabuada de {{ $n }}</h1>

  <table>
    <caption>Resultados de 1 a 10</caption>
    <thead>
      <tr><th>Operação</th><th>Resultado</th></tr>
    </thead>
    <tbody>
      @foreach ($tabuada as $i => $resultado)
        <tr>
          <td>{{ $n }} × {{ $i }}</td>
          <td>{{ $resultado }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <p style="margin-top:1rem;">
    @foreach (range(1,10) as $x)
      <a href="{{ url('/tabuada/'.$x) }}" style="margin-right:.5rem;">{{ $x }}</a>
    @endforeach
  </p>
</body>
</html>