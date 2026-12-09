@extends('layout')

@section('content')
    <main class="container py-4 px-5">
        <section>
            <h1>Autó hozzáadása</h1>
            <div class="row">
                <div class="col-md-6 mb-3">
                    @session('succes')
                        <p class="text-success text-center">
                            <b>{{ session('success') }}</b>
                        </p>
                    @endsession
                    <div class="card p-3">
                        <form action="/szineszek" method="POST">
                            @csrf

                            <label class="form-label" for="nev">Színész neve:</label>
                            <input class="form-control" type="text" name="nev" id="nev"
                                value="{{ old('nev') }}">
                            @error('nev')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <label class="form-label" for="szuletes">Születési ideje:</label>
                            <input class="form-control" type="input:date" name="szuletes" id="szuletes" min="1900-01-01"
                                max="{{ date('Y,m,d') }}" value="{{ old('szuletes') }}">
                            @error('szuletes')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <label class="form-label mt-3" for="nemzet">Nemzete:</label>
                            <input class="form-control" type="text" name="nemzet" id="nemzet"
                                value="{{ old('nemzet') }}">
                            @error('nemzet')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <button class="btn btn-dark mt-3" type="submit">Elküld</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <tr>
                                <th>Rendszám</th>
                                <th>Márka</th>
                                <th>Típus</th>
                                <th>Évjárat</th>
                                <th>Szín</th>
                            </tr>
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ $item['nev'] }}</td>
                                    <td>{{ $item['szuletes'] }} </td>
                                    <td>{{ $item['nemzet'] }}</td>
                                    <td>{{ $item['oscar_dij'] }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection()
