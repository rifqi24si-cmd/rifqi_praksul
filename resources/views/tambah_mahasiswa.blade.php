<h2>Pertemuan 4: Form Submission</h2>

<form action="/simpan-mahasiswa" method="POST">
    @csrf <div>
        <label>Nama Mahasiswa:</label>
        <input type="text" name="nama" value="{{ old('nama') }}">
    </div>

    <br>

    <div>
        <label>NIM:</label>
        <input type="text" name="nim" value="{{ old('nim') }}">
    </div>

    <br>
    <button type="submit">Kirim Data</button>
</form>

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
