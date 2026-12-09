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
                        <form action="/autok" method="POST">
                            @csrf

                            <label class="form-label" for="rendszam">Autó rendszáma:</label>
                            <input class="form-control" type="text" name="rendszam" id="rendszam"
                                placeholder="PL.: AA AA-123" value="{{ old('rendszam') }}">
                            @error('rendszam')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <label class="form-label mt-3" for="marka">Autó márkája:</label>
                            <input class="form-control" type="text" name="marka" id="marka" placeholder="PL.: Ford"
                                value="{{ old('marka') }}">
                            @error('marka')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <label class="form-label mt-3" for="tipus">Autó típusa:</label>
                            <input class="form-control" type="text" name="tipus" id="tipus"
                                placeholder="PL.: Focus" value="{{ old('tipus') }}">
                            @error('tipus')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <label class="form-label mt-3" for="evjarat">Autó évjárata:</label>
                            <select class="form-select" name="evjarat" id="evjarat">
                                @for ($i = date('Y'); $i >= 1960; $i--)
                                    <option value="{{ $i }}" @selected(old('evjarat') == $i)>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>

                            <label class="form-label mt-3" for="szin">Autó színe:</label>
                            <input class="form-control" type="text" name="szin" id="szin"
                                placeholder="PL.: olajzöld" value="{{ old('szin') }}">
                            @error('szin')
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
                                    <td>{{ $item['rendszam'] }}</td>
                                    <td>{{ $item['marka'] }} </td>
                                    <td>{{ $item['tipus'] }}</td>
                                    <td>{{ $item['evjarat'] }}</td>
                                    <td>{{ $item['szin'] }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection()
