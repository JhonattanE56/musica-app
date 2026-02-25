@extends('layouts.app')

@section('content')
    <form action="#" method="GET">
        @csrf
        <input type="hidden" value="form_sent">
        <div>
            <label for="name">Album/Artista</label>
            <input type="text" id="name" name="name" value="{{ request('name') }}">
        </div>

        <div>
            <label for="genre">Género</label>
            <select name="genre" id="genre">
                {{-- TODO: Quitar género repetido --}}
                @if(!empty(request('genre')))
                    <option value="{{ request('genre') }}" selected>{{ request('genre') }}</option>
                @else
                    <option value="">Seleccione un género</option>
                @endif
                @foreach($genres as $genre)
                    <option value="{{ $genre }}">{{ $genre }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="year_min">Año mínimo</label>
            <input type="number" min="1900" max="@php echo date('Y') @endphp" value="{{ request('year_min') }}">
        </div>

        <div>
            <label for="year_max">Año máximo</label>
            <input type="number" min="1900" max="@php echo date('Y') @endphp" value="{{ request('year_max') }}">
        </div>

        <div>
            <label for="rating">Valoración mínima</label>
            <input type="number" step="0.01" value="{{ request('rating') }}">
        </div>

        <div>
            <label for="order">Orden</label>
            <select name="order" id="order">
                <option value="" selected>Seleccione una opción</option>
                <option value="asc">Ascendiente</option>
                <option value="des"></option>
            </select>
        </div>

        <button type="submit">Buscar</button>
    </form>

    <div id="results">

    @if(isset($form_sent))
        @if(!empty($results))
            <h1>Resultados</h1>

            <span>Se han encontrado # elementos</span>
        @else
            <h2>No se han encontrado elementos</h2>

        @endif
    @endif
    </div>
@endsection
