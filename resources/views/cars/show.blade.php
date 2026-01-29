<x-layout>
    <h1>A(z) {{ $car->id }} azonosítójú autó adatai</h1>
    <ul class="list-group">
        <li>Rendszám: {{ $car->rendszam }}</li>
        <li>Fogyasztás: {{ $car->fogyasztas }}</li>
        <li>Szín: {{ $car->szin }}</li>
    </ul>
</x-layout>