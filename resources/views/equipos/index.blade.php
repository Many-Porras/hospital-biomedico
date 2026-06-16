@extends('layouts.app')
@section('content')

<h2>
Listado de Equipos
</h2>
<a
href="/equipos/create"
class="btn btn-success mb-3"
>
Nuevo Equipo
</a>

<table class="table table-bordered">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Modelo</th>
<th>Serie</th>
<th>Área</th>
<th>Tipo</th>
<th>Fecha</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

</thead>

<tbody>

@foreach($equipos as $equipo)

<tr>
<td>
{{$equipo->id}}
</td>
<td>
{{$equipo->nombre}}
</td>
<td>
{{$equipo->modelo}}
</td>
<td>
{{$equipo->serie}}
</td>

<td>
{{$equipo->area}}
</td>

<td>
{{$equipo->tipo}}
</td>

<td>

{{$equipo->fecha_adquisicion}}

</td>


<td>

{{$equipo->estado}}

</td>


<td>


<a

href="/equipos/{{$equipo->id}}/edit"

class="btn btn-warning btn-sm"

>

Editar

</a>


<form

action="/equipos/{{$equipo->id}}"

method="POST"

style="display:inline"

>

@csrf

@method('DELETE')


<button

class="btn btn-danger btn-sm"

>

Eliminar

</button>


</form>


</td>

</tr>


@endforeach


</tbody>


</table>


@endsection
