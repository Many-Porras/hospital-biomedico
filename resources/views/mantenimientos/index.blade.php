@extends('layouts.app')
@section('content')

<h2>
Mantenimientos
</h2>

<a
href="/mantenimientos/create"
class="btn btn-success mb-3"
>
Nuevo Mantenimiento
</a>

<table class="table table-bordered">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Equipo</th>
<th>Tipo</th>
<th>Fecha</th>
<th>Técnico</th>
<th>Descripción</th>
<th>Próxima Fecha</th>
</tr>

</thead>

<tbody>

@foreach($mantenimientos as $m)

<tr>
<td>
{{$m->id}}
</td>

<td>
{{$m->nombre}}
</td>

<td>
{{$m->tipo}}
</td>

<td>
{{$m->fecha}}
</td>

<td>
{{$m->tecnico}}
</td>

<td>
{{$m->descripcion}}
</td>

<td>
{{$m->proxima_fecha}}
</td>

</tr>

@endforeach

</tbody>

</table>

@endsection
