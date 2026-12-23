<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<?php
// pages/form812.php
// RS Surakarta Sehat - Kelompok 8 (NIM 812)
?>

<style>
    /* Wrapper agar konten berada di tengah dan tidak melebar */
    .containerkelompok8 {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    /* Merapikan Form agar tersusun lurus ke bawah (tidak menyebar) */
    .form-layanan {
        background-color: #ffffff;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .form-layanan form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .form-layanan label {
        font-weight: bold;
        color: #1f2937;
        margin-bottom: 2px;
        display: block;
    }

    .form-layanan input,
    .form-layanan select,
    .form-layanan textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        display: block;
    }

    .form-layanan input:focus,
    .form-layanan select:focus,
    .form-layanan textarea:focus {
        outline: none;
        border-color: #0f766e;
    }

    .btn-daftar {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        background-color: #0f766e;
        color: #ffffff;
        font-size: 15px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-daftar:hover {
        background-color: #115e59;
    }

    /* Style yang ditambahkan melalui .addClass() (Soal Nomor 4) */
    .struk-aktif {
        background-color: #f0fdfa;
        border: 2px solid #0f766e;
        border-radius: 10px;
        padding: 25px;
        margin-top: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .struk-header,
    .struk-footer {
        text-align: center;
    }

    .struk-layanan h3 {
        text-align: center;
        color: #0f766e;
        margin: 15px 0;
    }

    .tabel-struk {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }

    .tabel-struk th,
    .tabel-struk td {
        border: 1px solid #cbd5e1;
        padding: 10px;
        text-align: left;
        vertical-align: top;
    }

    .tabel-struk th {
        width: 40%;
        background-color: #ccfbf1;
        color: #134e4a;
    }

    .tombol-struk {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 20px;
    }

    .tombol-struk button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-cetak {
        background-color: #0284c7;
        color: #ffffff;
    }

    .btn-cetak:hover {
        background-color: #0369a1;
    }

    .btn-hapus-output {
        background-color: #dc2626;
        color: #ffffff;
    }

    .btn-hapus-output:hover {
        background-color: #b91c1c;
    }
</style>

<section class="sectionkelompok8">
    <div class="containerkelompok8">
        <!-- Foto Profil -->
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <img src="assets/img/fotoku2.jpg" class="profil-nim-genap" alt="foto profil" style="max-width: 150px; border-radius: 50%;">
        </div>

        <!-- FORM PENDAFTARAN (6 Inputan -> memenuhi minimal 5 inputan untuk poin 35) -->
        <h2 style="text-align:center; margin-bottom: 20px; color: #0f766e;">
            Form Pendaftaran Layanan
        </h2>

        <div class="form-layanan">
            <form id="formPendaftaran812" method="POST" action="">

                <div>
                    <label for="nama812">Nama Lengkap *</label>
                    <input type="text" id="nama812" name="nama812" placeholder="Masukkan nama lengkap" required>
                </div>

                <div>
                    <label for="nik812">Nomor NIK *</label>
                    <input type="text" id="nik812" name="nik812" placeholder="Masukkan nomor NIK" maxlength="16" required>
                </div>

                <div>
                    <label for="hp812">Nomor HP *</label>
                    <input type="tel" id="hp812" name="hp812" placeholder="Contoh: 081234567890" required>
                </div>

                <div>
                    <label for="layanan812">Pilih Jenis Layanan *</label>
                    <select id="layanan812" name="layanan812" required>
                        <option value="">-- Pilih Layanan --</option>
                        <option value="Poli Jantung & Pembuluh Darah">Poli Jantung & Pembuluh Darah</option>
                        <option value="Poli Kesehatan Anak">Poli Kesehatan Anak</option>
                        <option value="Poli Kandungan & Kebidanan">Poli Kandungan & Kebidanan</option>
                        <option value="Poli Ortopedi">Poli Ortopedi</option>
                        <option value="Poli Spesialis Gigi">Poli Spesialis Gigi</option>
                        <option value="Poli Kesehatan Mata">Poli Kesehatan Mata</option>
                    </select>
                </div>

                <div>
                    <label for="tanggal812">Tanggal Kunjungan *</label>
                    <input type="date" id="tanggal812" name="tanggal812" min="<?= date('Y-m-d') ?>" required>
                </div>

                <div>
                    <label for="keluhan812">Keluhan Pasien</label>
                    <textarea id="keluhan812" name="keluhan812" rows="4" placeholder="Tuliskan keluhan Anda"></textarea>
                </div>

                <button type="submit" id="submit_layanan812" name="submit_layanan812" value="1" class="btn-daftar">
                    Kirim Pendaftaran
                </button>

            </form>
            </div>

            
            <div id="output812"></div>

    </div>
</section>

<script>
$(document).ready(function() {
    
    $('#formPendaftaran812').on('submit', function(e) {
        e.preventDefault();

        
        let nama    = $('#nama812').val().trim();
        let nik     = $('#nik812').val().trim();
        let hp      = $('#hp812').val().trim();
        let layanan = $('#layanan812').val();
        let tanggal = $('#tanggal812').val();
        let keluhan = $('#keluhan812').val().trim() || '-';

        // Susun HTML Struk
        let htmlStruk = `
            <div class="struk-layanan">
                <div class="struk-header">
                    <h2>RS SURAKARTA SEHAT</h2>
                    <p>Bukti Pendaftaran Layanan Pasien</p>
                    <hr>
                </div>

                <h3>STRUK PENDAFTARAN</h3>

                <table class="tabel-struk">
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>${escapeHtml(nama)}</td>
                    </tr>
                    <tr>
                        <th>Nomor NIK</th>
                        <td>${escapeHtml(nik)}</td>
                    </tr>
                    <tr>
                        <th>Nomor HP</th>
                        <td>${escapeHtml(hp)}</td>
                    </tr>
                    <tr>
                        <th>Jenis Layanan</th>
                        <td>${escapeHtml(layanan)}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Kunjungan</th>
                        <td>${escapeHtml(tanggal)}</td>
                    </tr>
                    <tr>
                        <th>Keluhan Pasien</th>
                        <td>${escapeHtml(keluhan)}</td>
                    </tr>
                </table>

                <div class="struk-footer">
                    <p>Terima kasih telah memilih RS Surakarta Sehat.</p>
                    <p>Mohon datang sesuai tanggal kunjungan.</p>
                    <strong>Semoga lekas sembuh!</strong>
                </div>

                <div class="tombol-struk">
                    <button type="button" class="btn-cetak" onclick="window.print()">
                        Cetak Struk
                    </button>
                    <button type="button" id="btnHapusOutput812" class="btn-hapus-output">
                        Hapus Hasil Output
                    </button>
                </div>
            </div>
        `;

        
        $('#output812')
            .html(htmlStruk)
            .addClass('struk-aktif');
    });

    
    $(document).on('click', '#btnHapusOutput812', function() {
        $('#output812').empty().removeClass('struk-aktif');
    });

    
    function escapeHtml(text) {
        return $('<div>').text(text).html();
    }
});
</script>