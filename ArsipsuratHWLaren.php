<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventarisasi Arsip Surat - Hizbul Wathan Laren</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #1a5632 0%, #2e7d32 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .main-content {
            padding: 30px;
        }

        .tab-navigation {
            display: flex;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .tab-button {
            flex: 1;
            padding: 15px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #666;
        }

        .tab-button.active {
            background: #2e7d32;
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #2e7d32;
        }

        .form-section h2 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2e7d32;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }

        .file-upload {
            border: 2px dashed #2e7d32;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            background: #f1f8e9;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload:hover {
            background: #e8f5e8;
        }

        .file-upload i {
            font-size: 48px;
            color: #2e7d32;
            margin-bottom: 10px;
        }

        .file-input {
            display: none;
        }

        .file-info {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1a5632 0%, #2e7d32 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .data-section h2 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        .search-bar {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-bar input {
            flex: 1;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: linear-gradient(135deg, #1a5632 0%, #2e7d32 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-masuk {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-keluar {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .file-link {
            color: #2e7d32;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .file-link:hover {
            text-decoration: underline;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 14px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #ffc107;
            color: #333;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-view {
            background: #17a2b8;
            color: white;
        }

        .btn-small:hover {
            transform: translateY(-1px);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #2e7d32;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .actions {
                flex-direction: column;
            }
            
            header h1 {
                font-size: 2em;
            }
            
            .tab-navigation {
                flex-direction: column;
            }
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background: #28a745;
        }

        .notification.error {
            background: #dc3545;
        }

        .notification.warning {
            background: #ffc107;
            color: #333;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            border-top: 1px solid #eee;
            margin-top: 30px;
        }

        /* PDF Viewer Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
        }

        .modal-content {
            background-color: white;
            margin: 2% auto;
            padding: 0;
            border-radius: 10px;
            width: 90%;
            height: 90%;
            position: relative;
        }

        .close {
            position: absolute;
            right: 15px;
            top: 15px;
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            z-index: 1002;
            background: rgba(0,0,0,0.5);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close:hover {
            background: rgba(0,0,0,0.7);
        }

        .pdf-viewer {
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Inventarisasi Arsip Surat</h1>
            <p>Kwartir Cabang Gerakan Kepanduan Hizbul Wathan Laren</p>
        </header>

        <div class="main-content">
            <!-- Statistik -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number" id="totalSurat">0</div>
                    <div class="stat-label">Total Surat</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="suratMasuk">0</div>
                    <div class="stat-label">Surat Masuk</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="suratKeluar">0</div>
                    <div class="stat-label">Surat Keluar</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="totalFile">0</div>
                    <div class="stat-label">File PDF</div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-button active" onclick="openTab('suratMasukTab')">Surat Masuk</button>
                <button class="tab-button" onclick="openTab('suratKeluarTab')">Surat Keluar</button>
                <button class="tab-button" onclick="openTab('arsipTab')">Semua Arsip</button>
            </div>

            <!-- Surat Masuk Tab -->
            <div id="suratMasukTab" class="tab-content active">
                <section class="form-section">
                    <h2>Input Surat Masuk</h2>
                    <form id="suratMasukForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="noSuratMasuk">Nomor Surat *</label>
                                <input type="text" id="noSuratMasuk" placeholder="Nomor surat masuk" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggalSuratMasuk">Tanggal Surat *</label>
                                <input type="date" id="tanggalSuratMasuk" required>
                            </div>
                            <div class="form-group">
                                <label for="pengirimMasuk">Pengirim *</label>
                                <input type="text" id="pengirimMasuk" placeholder="Nama pengirim" required>
                            </div>
                            <div class="form-group">
                                <label for="perihalMasuk">Perihal *</label>
                                <input type="text" id="perihalMasuk" placeholder="Perihal surat" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="keteranganMasuk">Keterangan</label>
                            <textarea id="keteranganMasuk" placeholder="Keterangan tambahan"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Upload File PDF</label>
                            <div class="file-upload" onclick="document.getElementById('fileMasuk').click()">
                                <div>📎</div>
                                <div>Klik untuk upload file PDF</div>
                                <div class="file-info">Maksimal 10MB per file</div>
                                <input type="file" id="fileMasuk" class="file-input" accept=".pdf" onchange="previewFile(this, 'fileMasukInfo')">
                            </div>
                            <div id="fileMasukInfo" class="file-info"></div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Surat Masuk</button>
                        <button type="button" class="btn btn-secondary" onclick="clearForm('suratMasukForm')">Bersihkan Form</button>
                    </form>
                </section>

                <section class="data-section">
                    <h2>Daftar Surat Masuk</h2>
                    <div class="search-bar">
                        <input type="text" id="searchMasuk" placeholder="Cari surat masuk..." onkeyup="filterTable('searchMasuk', 'tableBodyMasuk')">
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Surat</th>
                                    <th>Tanggal</th>
                                    <th>Pengirim</th>
                                    <th>Perihal</th>
                                    <th>File</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBodyMasuk">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    <div id="noDataMasuk" class="no-data" style="display: none;">
                        Belum ada data surat masuk.
                    </div>
                </section>
            </div>

            <!-- Surat Keluar Tab -->
            <div id="suratKeluarTab" class="tab-content">
                <section class="form-section">
                    <h2>Input Surat Keluar</h2>
                    <form id="suratKeluarForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="noSuratKeluar">Nomor Surat *</label>
                                <input type="text" id="noSuratKeluar" placeholder="Nomor surat keluar" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggalSuratKeluar">Tanggal Surat *</label>
                                <input type="date" id="tanggalSuratKeluar" required>
                            </div>
                            <div class="form-group">
                                <label for="tujuanKeluar">Tujuan *</label>
                                <input type="text" id="tujuanKeluar" placeholder="Nama tujuan" required>
                            </div>
                            <div class="form-group">
                                <label for="perihalKeluar">Perihal *</label>
                                <input type="text" id="perihalKeluar" placeholder="Perihal surat" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="keteranganKeluar">Keterangan</label>
                            <textarea id="keteranganKeluar" placeholder="Keterangan tambahan"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Upload File PDF</label>
                            <div class="file-upload" onclick="document.getElementById('fileKeluar').click()">
                                <div>📎</div>
                                <div>Klik untuk upload file PDF</div>
                                <div class="file-info">Maksimal 10MB per file</div>
                                <input type="file" id="fileKeluar" class="file-input" accept=".pdf" onchange="previewFile(this, 'fileKeluarInfo')">
                            </div>
                            <div id="fileKeluarInfo" class="file-info"></div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Surat Keluar</button>
                        <button type="button" class="btn btn-secondary" onclick="clearForm('suratKeluarForm')">Bersihkan Form</button>
                    </form>
                </section>

                <section class="data-section">
                    <h2>Daftar Surat Keluar</h2>
                    <div class="search-bar">
                        <input type="text" id="searchKeluar" placeholder="Cari surat keluar..." onkeyup="filterTable('searchKeluar', 'tableBodyKeluar')">
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Surat</th>
                                    <th>Tanggal</th>
                                    <th>Tujuan</th>
                                    <th>Perihal</th>
                                    <th>File</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBodyKeluar">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    <div id="noDataKeluar" class="no-data" style="display: none;">
                        Belum ada data surat keluar.
                    </div>
                </section>
            </div>

            <!-- Semua Arsip Tab -->
            <div id="arsipTab" class="tab-content">
                <section class="data-section">
                    <h2>Semua Arsip Surat</h2>
                    <div class="search-bar">
                        <input type="text" id="searchAll" placeholder="Cari semua arsip..." onkeyup="filterTable('searchAll', 'tableBodyAll')">
                        <select id="filterJenis" onchange="filterTable('searchAll', 'tableBodyAll')">
                            <option value="">Semua Jenis</option>
                            <option value="masuk">Surat Masuk</option>
                            <option value="keluar">Surat Keluar</option>
                        </select>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Jenis</th>
                                    <th>Nomor Surat</th>
                                    <th>Tanggal</th>
                                    <th>Pengirim/Tujuan</th>
                                    <th>Perihal</th>
                                    <th>File</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBodyAll">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    <div id="noDataAll" class="no-data" style="display: none;">
                        Belum ada data arsip.
                    </div>
                </section>
            </div>
        </div>

        <footer>
            <p>&copy; 2025 Kwartir Cabang Gerakan Kepanduan Hizbul Wathan Laren</p>
        </footer>
    </div>

    <!-- PDF Viewer Modal -->
    <div id="pdfModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <iframe id="pdfViewer" class="pdf-viewer" src=""></iframe>
        </div>
    </div>

    <div id="notification" class="notification"></div>

    <script>
        // Variabel global
        let arsipData = [];
        let editIndex = -1;
        let currentEditType = '';

        // Inisialisasi aplikasi
        document.addEventListener('DOMContentLoaded', function() {
            loadData();
            updateStats();
            renderAllTables();
            
            // Event listeners untuk form
            document.getElementById('suratMasukForm').addEventListener('submit', function(e) {
                e.preventDefault();
                saveSurat('masuk');
            });
            
            document.getElementById('suratKeluarForm').addEventListener('submit', function(e) {
                e.preventDefault();
                saveSurat('keluar');
            });
        });

        // Tab navigation
        function openTab(tabName) {
            // Sembunyikan semua tab
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Tampilkan tab yang dipilih
            document.getElementById(tabName).classList.add('active');
            
            // Update tab button active state
            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(button => button.classList.remove('active'));
            event.currentTarget.classList.add('active');
        }

        // Memuat data dari localStorage
        function loadData() {
            const savedData = localStorage.getItem('arsipHizbulWathan');
            if (savedData) {
                arsipData = JSON.parse(savedData);
            }
        }

        // Menyimpan data ke localStorage
        function saveData() {
            localStorage.setItem('arsipHizbulWathan', JSON.stringify(arsipData));
        }

        // Preview file yang diupload
        function previewFile(input, infoId) {
            const fileInfo = document.getElementById(infoId);
            const file = input.files[0];
            
            if (file) {
                if (file.type !== 'application/pdf') {
                    showNotification('Hanya file PDF yang diperbolehkan!', 'error');
                    input.value = '';
                    fileInfo.textContent = '';
                    return;
                }
                
                if (file.size > 10 * 1024 * 1024) {
                    showNotification('Ukuran file maksimal 10MB!', 'error');
                    input.value = '';
                    fileInfo.textContent = '';
                    return;
                }
                
                fileInfo.textContent = `File: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
            } else {
                fileInfo.textContent = '';
            }
        }

        // Simpan surat (masuk/keluar)
        function saveSurat(jenis) {
            const prefix = jenis === 'masuk' ? 'Masuk' : 'Keluar';
            const noSurat = document.getElementById(`noSurat${prefix}`).value;
            const tanggal = document.getElementById(`tanggalSurat${prefix}`).value;
            const pengirimTujuan = document.getElementById(jenis === 'masuk' ? 'pengirimMasuk' : 'tujuanKeluar').value;
            const perihal = document.getElementById(`perihal${prefix}`).value;
            const keterangan = document.getElementById(`keterangan${prefix}`).value;
            const fileInput = document.getElementById(`file${prefix}`);
            const file = fileInput.files[0];

            // Validasi
            if (!noSurat || !tanggal || !pengirimTujuan || !perihal) {
                showNotification('Semua field bertanda * harus diisi!', 'error');
                return;
            }

            // Handle file upload
            let fileData = null;
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    fileData = {
                        name: file.name,
                        type: file.type,
                        size: file.size,
                        data: e.target.result.split(',')[1] // Remove data URL prefix
                    };
                    
                    completeSave(jenis, noSurat, tanggal, pengirimTujuan, perihal, keterangan, fileData);
                };
                reader.readAsDataURL(file);
            } else {
                completeSave(jenis, noSurat, tanggal, pengirimTujuan, perihal, keterangan, null);
            }
        }

        // Complete save after file processing
        function completeSave(jenis, noSurat, tanggal, pengirimTujuan, perihal, keterangan, fileData) {
            const newSurat = {
                id: Date.now(),
                jenis: jenis,
                noSurat: noSurat,
                tanggal: tanggal,
                pengirimTujuan: pengirimTujuan,
                perihal: perihal,
                keterangan: keterangan,
                file: fileData,
                createdAt: new Date().toISOString()
            };

            if (editIndex === -1) {
                // Tambah baru
                arsipData.push(newSurat);
                showNotification(`Surat ${jenis} berhasil disimpan!`, 'success');
            } else {
                // Edit existing
                arsipData[editIndex] = newSurat;
                showNotification(`Surat ${jenis} berhasil diperbarui!`, 'success');
                editIndex = -1;
                currentEditType = '';
            }

            saveData();
            updateStats();
            renderAllTables();
            clearForm(`surat${jenis === 'masuk' ? 'Masuk' : 'Keluar'}Form`);
        }

        // Update statistics
        function updateStats() {
            const totalSurat = arsipData.length;
            const suratMasuk = arsipData.filter(item => item.jenis === 'masuk').length;
            const suratKeluar = arsipData.filter(item => item.jenis === 'keluar').length;
            const totalFile = arsipData.filter(item => item.file !== null).length;

            document.getElementById('totalSurat').textContent = totalSurat;
            document.getElementById('suratMasuk').textContent = suratMasuk;
            document.getElementById('suratKeluar').textContent = suratKeluar;
            document.getElementById('totalFile').textContent = totalFile;
        }

        // Render semua tabel
        function renderAllTables() {
            renderTable('masuk', 'tableBodyMasuk', 'noDataMasuk');
            renderTable('keluar', 'tableBodyKeluar', 'noDataKeluar');
            renderTable('all', 'tableBodyAll', 'noDataAll');
        }

        // Render tabel berdasarkan jenis
        function renderTable(jenis, tableBodyId, noDataId) {
            const tableBody = document.getElementById(tableBodyId);
            const noData = document.getElementById(noDataId);

            let filteredData = arsipData;
            if (jenis !== 'all') {
                filteredData = arsipData.filter(item => item.jenis === jenis);
            }

            if (filteredData.length === 0) {
                tableBody.innerHTML = '';
                noData.style.display = 'block';
                return;
            }

            noData.style.display = 'none';
            tableBody.innerHTML = '';

            // Sort by tanggal descending
            filteredData.sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal));

            filteredData.forEach((item, index) => {
                const row = document.createElement('tr');
                
                // Format tanggal
                const dateObj = new Date(item.tanggal);
                const formattedDate = dateObj.toLocaleDateString('id-ID', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                // Jenis badge
                const jenisBadge = jenis === 'all' ? 
                    `<span class="badge ${item.jenis === 'masuk' ? 'badge-masuk' : 'badge-keluar'}">${item.jenis === 'masuk' ? 'Masuk' : 'Keluar'}</span>` : '';

                // File link
                const fileLink = item.file ? 
                    `<a href="#" class="file-link" onclick="viewPDF('${item.id}')">📎 ${item.file.name}</a>` : 
                    '<span style="color: #999;">-</span>';

                row.innerHTML = `
                    <td>${index + 1}</td>
                    ${jenis === 'all' ? `<td>${jenisBadge}</td>` : ''}
                    <td>${item.noSurat}</td>
                    <td>${formattedDate}</td>
                    <td>${item.pengirimTujuan}</td>
                    <td>${item.perihal}</td>
                    <td>${fileLink}</td>
                    <td>
                        <div class="actions">
                            ${item.file ? `<button class="btn-small btn-view" onclick="viewPDF('${item.id}')">Lihat</button>` : ''}
                            <button class="btn-small btn-edit" onclick="editSurat('${item.id}')">Edit</button>
                            <button class="btn-small btn-delete" onclick="deleteSurat('${item.id}')">Hapus</button>
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }

        // Filter tabel
        function filterTable(searchId, tableBodyId) {
            const searchTerm = document.getElementById(searchId).value.toLowerCase();
            const rows = document.querySelectorAll(`#${tableBodyId} tr`);
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }

        // Edit surat
        function editSurat(id) {
            const index = arsipData.findIndex(item => item.id == id);
            if (index === -1) return;

            const item = arsipData[index];
            currentEditType = item.jenis;
            editIndex = index;

            const prefix = item.jenis === 'masuk' ? 'Masuk' : 'Keluar';
            
            // Isi form
            document.getElementById(`noSurat${prefix}`).value = item.noSurat;
            document.getElementById(`tanggalSurat${prefix}`).value = item.tanggal;
            document.getElementById(item.jenis === 'masuk' ? 'pengirimMasuk' : 'tujuanKeluar').value = item.pengirimTujuan;
            document.getElementById(`perihal${prefix}`).value = item.perihal;
            document.getElementById(`keterangan${prefix}`).value = item.keterangan || '';

            // File info
            const fileInfoId = `file${prefix}Info`;
            if (item.file) {
                document.getElementById(fileInfoId).textContent = `File: ${item.file.name} (${(item.file.size / 1024 / 1024).toFixed(2)} MB)`;
            }

            // Buka tab yang sesuai
            openTab(item.jenis === 'masuk' ? 'suratMasukTab' : 'suratKeluarTab');
            
            showNotification('Sedang mengedit surat...', 'warning');
        }

        // Hapus surat
        function deleteSurat(id) {
            if (confirm('Apakah Anda yakin ingin menghapus surat ini?')) {
                const index = arsipData.findIndex(item => item.id == id);
                if (index !== -1) {
                    arsipData.splice(index, 1);
                    saveData();
                    updateStats();
                    renderAllTables();
                    showNotification('Surat berhasil dihapus!', 'success');
                }
            }
        }

        // View PDF
        function viewPDF(id) {
            const item = arsipData.find(item => item.id == id);
            if (!item || !item.file) {
                showNotification('File tidak tersedia!', 'error');
                return;
            }

            const pdfData = `data:application/pdf;base64,${item.file.data}`;
            document.getElementById('pdfViewer').src = pdfData;
            document.getElementById('pdfModal').style.display = 'block';
        }

        // Close modal
        function closeModal() {
            document.getElementById('pdfModal').style.display = 'none';
            document.getElementById('pdfViewer').src = '';
        }

        // Bersihkan form
        function clearForm(formId) {
            document.getElementById(formId).reset();
            const fileInfos = document.querySelectorAll('.file-info');
            fileInfos.forEach(info => info.textContent = '');
            editIndex = -1;
            currentEditType = '';
        }

        // Tampilkan notifikasi
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Export ke CSV
        function exportToCSV() {
            if (arsipData.length === 0) {
                showNotification('Tidak ada data untuk diexport!', 'error');
                return;
            }

            let csvContent = "No,Jenis,Nomor Surat,Tanggal,Pengirim/Tujuan,Perihal,Keterangan,File\n";
            
            arsipData.forEach((item, index) => {
                csvContent += `"${index + 1}","${item.jenis}","${item.noSurat}","${item.tanggal}","${item.pengirimTujuan}","${item.perihal}","${item.keterangan || ''}","${item.file ? item.file.name : ''}"\n`;
            });

            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            
            link.setAttribute('href', url);
            link.setAttribute('download', 'arsip_surat_hizbul_wathan_laren.csv');
            link.style.visibility = 'hidden';
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            showNotification('Data berhasil diexport ke CSV!', 'success');
        }

        // Tambahkan tombol export
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.querySelector('header');
            const exportButton = document.createElement('button');
            exportButton.className = 'btn btn-secondary';
            exportButton.style.marginTop = '15px';
            exportButton.textContent = '📊 Export ke CSV';
            exportButton.onclick = exportToCSV;
            
            header.appendChild(exportButton);
        });

        // Close modal ketika klik di luar konten
        window.onclick = function(event) {
            const modal = document.getElementById('pdfModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>