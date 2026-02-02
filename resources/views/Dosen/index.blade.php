<h1>Data Dosen</h1>

@foreach ($dosens as $dosen)
    <p>Nama: {{ $dosen['nama'] }}</p>
    <p>NIDN: {{ $dosen['nidn'] }}</p>
    <br>
@endforeach