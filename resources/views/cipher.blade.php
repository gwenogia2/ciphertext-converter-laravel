<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciphertext Converter</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <img src="{{ asset('images/iconfile.png') }}" alt="Icon" width="60">
    <h1>Jane's Ciphertext Converter</h1>

    <!-- form buatinput teks, milih metode enkripsi/dekripsi -->
    <form method="POST" action="/convert">
        @csrf
        <textarea name="text" placeholder="Masukkan teks..." rows="4"></textarea><br><br>

        <!-- masukin key-->
        <input type="text" name="key" placeholder="Masukkan key">
        <br><br>

        <!-- pilihan buat enkripsi atau dekripsi -->
        <select name="method">
            <option value="encrypt">Encrypt</option>
            <option value="decrypt">Decrypt</option>
        </select><br><br>

        <button type="submit">Convert</button>
    </form>

    <!-- Menampilkan hasil jika ada -->
    @if(isset($result))
        <div class="result">
            <h3>Hasil:</h3>
            <p>{{ $result }}</p>
        </div>
    @endif

</div>

</body>
</html>