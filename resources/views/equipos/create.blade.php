@extends('layouts.app')
@section('content')

<h2>
Registrar Equipo
</h2>

<form
action="/equipos"
method="POST"
>
@csrf

<div class="mb-3">
<label>
Nombre
</label>
<input
type="text"
name="nombre"
class="form-control"
required
>

</div>


<div class="mb-3">
<label>
Modelo
</label>
<input
type="text"
name="modelo"
class="form-control"
required
>

</div>


<div class="mb-3">

<label>

Serie

</label>

<input

type="text"

name="serie"

class="form-control"

required

>

</div>



<div class="mb-3">

<label>

Área

</label>

<input

type="text"

name="area"

class="form-control"

required

>

</div>



<div class="mb-3">

<label>

Tipo

</label>

<input

type="text"

name="tipo"

class="form-control"

required

>

</div>



<div class="mb-3">

<label>

Fecha adquisición

</label>

<input

type="date"

name="fecha_adquisicion"

class="form-control"

>

</div>



<div class="mb-3">

<label>

Estado

</label>


<select

name="estado"

class="form-select"

>


<option>

Activo

</option>


<option>

Inactivo

</option>


<option>

Mantenimiento

</option>


</select>

</div>



<button

class="btn btn-primary"

>

Guardar

</button>


<a

href="/equipos"

class="btn btn-secondary"

>

Cancelar

</a>


</form>


@endsection
