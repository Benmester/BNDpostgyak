@extends('layout')

@section('content')
    <main class="container py-4 px-5">
        <section>
            <h1>Tanulók hozzáadása</h1>
            <div class="row">
                <div class="col-md-6 mb-3">
                    @session('succes')
                        <p class="text-success text-center">
                            <b>{{ session('success') }}</b>
                        </p>
                    @endsession
                    <div class="card p-3">
                        <form action="/" method="POST">
                            @csrf

                            <label class="form-label" for="nev">Tanuló neve</label>
                            <input class="from-control" type="text" name="nev" id="nev"
                                value="{{ old('nev') }}">
                            @error('nev')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <label class="form-label mt-3" for="kor">Tanuló kora</label>
                            <select class="form-select" name="kor" id="kor">
                                @for ($i = 14; $i < 24; $i++)
                                    <option value="{{ $i }}" @selected(old('kor') == $i)>
                                        {{ $i }} év
                                    </option>
                                @endfor
                            </select>

                            <label class="form-label mt-3" for="lakhely">Tanuló lakhelye</label>
                            <input class="from-control" type="text" name="lakhely" id="lakhely"
                                value="{{ old('lakhely') }}">
                            @error('lakhely')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <div class="mt-3">
                                <p class="form-label">
                                    Tanuló neme:
                                </p>
                                <input class="form-check-input" type="radio" name="nem" id="ferfi" value="f"
                                    @checked(old('nem') == 'f')>
                                <label class="form-check-label" for="ferfi">Férfi</label>

                                <input class="form-check-input" type="radio" name="nem" id="no" value="n"
                                    @checked(old('nem') == 'n')>
                                <label class="form-check-label" for="no">Nő</label>
                            </div>
                            @error('nem')
                                <p class="text-danger">
                                    {{ $message }}
                                </p>
                            @enderror

                            <label class="form-label mt-3" for="agazat">Tanuló ágazata:</label>
                            <select class="form-select" name="agazat" id="agazat">
                                @foreach ($agazat as $elem)
                                    <option value="{{ $elem }}" @selected(old('agazat') == $elem)>
                                        {{ $elem }}
                                    </option>
                                @endforeach
                            </select>

                            <button class="btn btn-dark mt-3" type="submit">Elküld</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <tr>
                                <th>Név</th>
                                <th>Kor</th>
                                <th>Lakhely</th>
                                <th>Nem</th>
                                <th>Ágazat</th>
                            </tr>
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ $item['nev'] }}</td>
                                    <td>{{ $item['kor'] }} év</td>
                                    <td>{{ $item['lakhely'] }}</td>
                                    <td>
                                        @if ($item['nem'] == 'f')
                                            férfi
                                        @else
                                            nő
                                        @endif
                                    </td>
                                    <td>{{ $item['agazat'] }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection()
