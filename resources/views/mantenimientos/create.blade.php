@extends('layouts.app')
@section('content')

<h2>
Registrar Mantenimiento
</h2>

<form
action="/mantenimientos"
method="POST"
>
@csrf

<div class="mb-3">
<label>
ID Equipo
</label>

<input
type="number"
name="equipo_id"
class="form-control"
required
>

</div>


<div class="mb-3">
<label>
Tipo
</label>

<select
name="tipo"
class="form-select"
>

<option>
Preventivo
</option>

<option>
Correctivo
</option>

</select>

</div>


<div class="mb-3">

<label>
Fecha
</label>

<input
type="date"
name="fecha"
class="form-control"
required
>

</div>


<div class="mb-3">

<label>

Técnico

</label>


<input

type="text"

name="tecnico"

class="form-control"

required

>

</div>



<div class="mb-3">

<label>

Descripción

</label>


<textarea

name="descripcion"

class="form-control"

>

</textarea>

</div>



<div class="mb-3">

<label>

Próxima Fecha

</label>


<input

type="date"

name="proxima_fecha"

class="form-control"

>

</div>



<button

class="btn btn-primary"

>

Guardar

</button>


</form>


@endsection
