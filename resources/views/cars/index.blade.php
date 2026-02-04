<x-layout>
    <div class="row">
        <div class="col">
            <a href="{{ route("cica") }}" class="btn btn-primary">Létrehozás</a>
            <table class="table">
                <thead>
                    <th>ID</th>
                    <th>Rendszám</th>
                    <th>Fogyasztás</th>
                    <th>Szín</th>
                    <th></th>
                </thead>
                <tbody>
                    @if (sizeof($cars) > 0)
                        @foreach ($cars as $car)
                            <tr>
                                <td>{{ $car->id }}</td>
                                <td>{{ $car->rendszam }}</td>
                                <td>{{ $car->fogyasztas }}</td>
                                <td>{{ $car->szin }}</td>
                                <td>
                                    <a class="btn btn-success" href="{{ route("cars.show", ['car'=> $car]) }}">Megnyit</a>
                                    <a class="btn btn-warning" href="{{ route("cars.update", ["car"=>$car]) }}">Módisítás</a>
                                    <form action="{{ route('cars.delete', ["car" => $car]) }}" method="POST">
                                        @csrf()
                                        @method("DELETE")
                                        <button type="submit" class="btn btn-danger">Törlés</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5">
                                <h1>Nincs adat!</h1>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-layout>