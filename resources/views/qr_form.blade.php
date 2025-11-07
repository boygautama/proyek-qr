<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator QR Code</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            background-color: #f7fafc;
            color: #2d3748;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .main-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        h1 {
            text-align: center;
            color: #2c5282;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e0;
            border-radius: 6px;
            box-sizing: border-box; /* Penting untuk padding */
            font-family: monospace; /* Font mono agar rapi */
            line-height: 1.5;
        }
        .form-group .error {
            color: #e53e3e;
            font-size: 0.875rem;
            margin-top: 4px;
        }
        .submit-btn {
            background-color: #3182ce;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
        }
        .submit-btn:hover {
            background-color: #2b6cb0;
        }
 /* =================================== */
/* TAMBAHKAN CSS INI DI DALAM <style>  */
/* =================================== */
        .download-btn {
            display: inline-block;
            text-decoration: none;
            background-color: #38a169; /* Warna hijau */
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
            margin-top: 10px;
            border: none;
            cursor: pointer;
        }
        .download-btn:hover {
            background-color: #2f855a;
        }
        .qr-container {
            text-align: center;
            padding: 20px;
            border: 2px dashed #e2e8f0;
            border-radius: 8px;
            position: sticky;
            top: 20px;
        }
        .qr-container img {
            max-width: 100%;
            height: auto;
            border: 1px solid #e2e8f0;
        }
        .qr-placeholder {
            font-size: 1rem;
            color: #a0aec0;
        }
        @media (max-width: 768px) {
            .main-layout {
                grid-template-columns: 1fr;
            }
            .qr-container {
                position: static;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Generator QR Code dari Teks</h1>

        <div class="main-layout">
            <div class="form-container">
                <form action="{{ route('qr.generate') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="data_text">Data Teks</label>
                        <textarea id="data_text" name="data_text" rows="12" required>{{ old('data_text', $defaultData ?? '') }}</textarea>
                        @error('data_text') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="logo_file">Pilih Logo (Opsional)</label>
                        <select id="logo_file" name="logo_file">
                            @if(isset($logos))
                                @foreach($logos as $fileName => $displayName)
                                    <option value="{{ $fileName }}" {{ old('logo_file') == $fileName ? 'selected' : '' }}>
                                        {{ $displayName }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('logo_file') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="submit-btn">Buat QR Code</button>
                </form>
            </div>

          <div class="qr-container">
                <h2>Hasil QR Code</h2>
                @if(isset($qrCode))
                    <img src="{{ $qrCode }}" alt="Generated QR Code">
                    <p style="margin-top: 15px;">Scan QR Code ini!</p>

                    <a href="{{ $qrCode }}"
                       class="download-btn"
                       download="qr_code_{{ time() }}.png">
                        Download QR Code
                    </a>
                    @else
                    <p class="qr-placeholder">QR Code akan muncul di sini setelah Anda mengirimkan data.</p>
                @endif
            </div>
        </div>
    </div>

</body>
</html>
