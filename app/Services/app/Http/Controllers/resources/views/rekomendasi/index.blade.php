<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Rekomendasi Tanaman Pangan</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 30px auto; padding: 0 16px; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { margin-top: 14px; padding: 10px 18px; cursor: pointer; }
        .box { border: 1px solid #ccc; padding: 14px; margin-top: 20px; border-radius: 6px; }
        .error { color: #b91c1c; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Rekomendasi Jenis Tanaman Pangan (Naive Bayes)</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('rekomendasi.proses') }}" method="POST">
        @csrf
        <div class="grid">
            <div>
                <label for="n">Nitrogen (N)</label>
                <input type="number" step="any" name="n" id="n" value="{{ old('n', $input['n'] ?? 80) }}" required>
            </div>
            <div>
                <label for="p">Fosfor (P)</label>
                <input type="number" step="any" name="p" id="p" value="{{ old('p', $input['p'] ?? 45) }}" required>
            </div>
            <div>
                <label for="k">Kalium (K)</label>
                <input type="number" step="any" name="k" id="k" value="{{ old('k', $input['k'] ?? 50) }}" required>
            </div>
            <div>
                <label for="ph">pH Tanah (0 - 14)</label>
                <input type="number" step="any" name="ph" id="ph" value="{{ old('ph', $input['ph'] ?? 6.5) }}" required>
            </div>
            <div>
                <label for="lembap">Kelembapan (%)</label>
                <input type="number" step="any" name="lembap" id="lembap" value="{{ old('lembap', $input['lembap'] ?? 75) }}" required>
            </div>
            <div>
                <label for="suhu">Suhu (°C)</label>
                <input type="number" step="any" name="suhu" id="suhu" value="{{ old('suhu', $input['suhu'] ?? 28) }}" required>
            </div>
            <div>
                <label for="hujan">Curah Hujan (mm)</label>
                <input type="number" step="any" name="hujan" id="hujan" value="{{ old('hujan', $input['hujan'] ?? 150) }}" required>
            </div>
        </div>
        <button type="submit">Proses Rekomendasi</button>
    </form>

    @if (!empty($hasil))
        <div class="box">
            <h2>Hasil Peringkat Rekomendasi</h2>
            <ol>
                @foreach ($hasil as $item)
                    <li>
                        <strong>{{ $item['nama'] }}</strong> — {{ $item['probabilitas'] }}%
                        <div><small>{{ $item['catatan'] }}</small></div>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif

    @if (!empty($riwayat))
        <div class="box">
            <h2>Riwayat Rekomendasi</h2>
            <ul>
                @foreach ($riwayat as $item)
                    <li>
                        {{ $item['waktu'] }} —
                        <strong>{{ $item['terbaik']['nama'] ?? '-' }}</strong>
                        ({{ $item['terbaik']['probabilitas'] ?? 0 }}%)
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>
