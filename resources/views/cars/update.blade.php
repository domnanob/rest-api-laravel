<x-layout>
    <div class="row">
        <div class="mx-auto col-4">
            <form action="{{ route("cars.update", ["car" => $car]) }}" method="POST">
                @csrf()
                @method("PUT")
                <div class="input-group mb-3">
                    <span class="input-group-text" id="rendszam_label">Rendszám</span>
                    <input type="text" class="form-control" aria-label="Input for license plate"
                        aria-describedby="rendszam_label" name="rendszam" value="{{ $car->rendszam }}">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="fogyasztas_label">Fogyasztás</span>
                    <input type="text" class="form-control" aria-label="Input for consumption"
                        aria-describedby="fogyasztas_label" name="fogyasztas" value="{{ $car->fogyasztas }}">
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="szin_label">Szín</span>
                    <input type="text" class="form-control" aria-label="Input for color"
                        aria-describedby="szin_label" name="szin" value="{{ $car->szin }}">
                </div>
                 <button type="submit" class="btn btn-primary mb-3">Create</button>
            </form>
        </div>
    </div>
</x-layout>