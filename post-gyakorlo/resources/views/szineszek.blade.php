@extends('layout')

@section('content')
    <main class="container py-4 px-5">
        <section>
            <h1>Színész hozzáadása</h1>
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
                            <input class="form-control" type="date" name="szuletes" id="szuletes" min="1900-01-01"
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

                            <div class="form-check">
                                <input class="form-check-input mt-3" type="checkbox" name="oscar" id="oscar"
                                    @checked(old('oscar'))>
                                <label class="form-check-label mt-3" for="oscar">Oscar-díjas?</label>
                                @error('oscar')
                                    <p class="text-danger">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <button class="btn btn-dark mt-3" type="submit">Elküld</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <tr>
                                <th>Név</th>
                                <th>Születési idő</th>
                                <th>Nemzet</th>
                                <th>Oscar-díjas</th>
                            </tr>
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ $item['nev'] }}</td>
                                    <td>{{ $item['szuletes'] }} </td>
                                    <td>{{ $item['nemzet'] }}</td>
                                    <td>
                                        @if ($item['oscar_dij'] == 'i')
                                            Oscar-díjas
                                        @else
                                            --
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection()
