@extends('layout')

@section('content')
    <main class="container py-4 px-5">
        <section>
            <h1>Tanulók hozzáadása</h1>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card p-3">
                        <form action="/" method="POST">
                            @csrf

                            <label class="form-label" for="nev">Tanuló neve</label>
                            <input class="from-control" type="text" name="nev" id="nev"
                                value="{{ old('nev') }}">

                            <label class="form-label mt-3" for="kor">Tanuló kora</label>
                            <select class="form-select" name="kor" id="kor">
                                @for ($i = 14; $i < 24; $i++)
                                    <option value="{{ $i }}" @selected(old('kor'))>
                                        {{ $i }} év
                                    </option>
                                @endfor
                            </select>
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
