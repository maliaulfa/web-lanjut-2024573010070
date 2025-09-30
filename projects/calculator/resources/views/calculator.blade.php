<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h1>Kalkulator Sederhana</h1>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/calculator') }}" method="POST">
        @csrf
        <input type="number" name="angka1" value="{{ old('angka1', $angka1 ?? '') }}" required>
        <select name="operator" required>
            <option value="+" {{ (isset($operator) && $operator=='+') ? 'selected' : '' }}>+</option>
            <option value="-" {{ (isset($operator) && $operator=='-') ? 'selected' : '' }}>-</option>
            <option value="*" {{ (isset($operator) && $operator=='*') ? 'selected' : '' }}>*</option>
            <option value="/" {{ (isset($operator) && $operator=='/') ? 'selected' : '' }}>/</option>
        </select>
        <input type="number" name="angka2" value="{{ old('angka2', $angka2 ?? '') }}" required>
        <button type="submit">Hitung</button>
    </form>

    @isset($hasil)
        <h3>Hasil: {{ $hasil }}</h3>
    @endisset
</body>
</html>
