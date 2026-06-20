<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi GET API - Rapi & Minimalis</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #333;
            background-color: #f8f9fa;
        }

        .header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-refresh {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-refresh:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f4f6f9;
            color: #333;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .foto-mhs {
            width: 50px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .error-msg {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header-area">
        <h2>Daftar Mahasiswa (Ambil dari API Server)</h2>
        <div>
            <input type="password" id="api-key" placeholder="X-API-KEY">
            <button class="btn-refresh" onclick="ambilData()">Tarik Data Terbaru</button>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Foto</th>
                <th width="25%">NPM</th>
                <th>Nama Mahasiswa</th>
            </tr>
        </thead>
        <tbody id="tabel-mahasiswa">
            <tr>
                <td colspan="4" align="center">Memuat data dari API...</td>
            </tr>
        </tbody>
    </table>

    <script>
        // Konfigurasi URL API dan Key
        const API_URL_GET = <?= json_encode(base_url('api/get_data')); ?>;
        const URL_FOTO = <?= json_encode(base_url('assets/foto/')); ?>;

        function ambilData() {
            const tabel = document.getElementById("tabel-mahasiswa");
            const apiKey = document.getElementById("api-key").value;
            if (!apiKey) {
                tabel.innerHTML = '<tr><td colspan="4" align="center" class="error-msg">Masukkan API key terlebih dahulu</td></tr>';
                return;
            }
            tabel.innerHTML = '<tr><td colspan="4" align="center">Memuat data...</td></tr>';

            fetch(API_URL_GET, {
                method: "GET",
                headers: {
                    "X-API-KEY": apiKey,
                    "Content-Type": "application/json"
                }
            })
            .then(response => {
                // Validasi jika respons server bermasalah (misal 404 atau 500)
                if (!response.ok) {
                    throw new Error("Gagal mengambil data (Status: " + response.status + ")");
                }
                return response.json();
            })
            .then(res => {
                let html = "";
                
                // Pastikan status sukses dan data tersedia
                if (res.status && res.data && res.data.length > 0) {
                    res.data.forEach((mhs, index) => {
                        // Tentukan URL Foto, gunakan placeholder jika properti foto kosong
                        const srcFoto = mhs.foto ? `${URL_FOTO}${mhs.foto}` : 'https://via.placeholder.com/50x60?text=No+Img';
                        
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>
                                    <img src="${srcFoto}" class="foto-mhs" onerror="this.onerror=null;this.src='https://via.placeholder.com/50x60?text=Error'">
                                </td>
                                <td><b>${mhs.npm}</b></td>
                                <td>${mhs.nama}</td>
                            </tr>
                        `;
                    });
                } else {
                    html = `<tr><td colspan="4" align="center">Data kosong atau format salah</td></tr>`;
                }
                tabel.innerHTML = html;
            })
            .catch(err => {
                console.error("Terjadi kesalahan:", err);
                // Menampilkan pesan error di dalam tabel jika koneksi gagal
                tabel.innerHTML = `<tr><td colspan="4" align="center" class="error-msg">Error: ${err.message}</td></tr>`;
            });
        }
    </script>
</body>

</html>
