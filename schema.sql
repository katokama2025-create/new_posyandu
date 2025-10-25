-- E-Posyandu Database Schema
-- PostgreSQL Database Structure

-- Table: users
-- Stores user login credentials and information
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(200) NOT NULL,
    email VARCHAR(150),
    role VARCHAR(50) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: kader
-- Stores data about posyandu health cadres
CREATE TABLE IF NOT EXISTS kader (
    id SERIAL PRIMARY KEY,
    nama_kader VARCHAR(200) NOT NULL,
    nik VARCHAR(20),
    alamat TEXT,
    no_telp VARCHAR(20),
    tanggal_bergabung DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: bidan
-- Stores data about midwives
CREATE TABLE IF NOT EXISTS bidan (
    id SERIAL PRIMARY KEY,
    nama_bidan VARCHAR(200) NOT NULL,
    nik VARCHAR(20),
    alamat TEXT,
    no_telp VARCHAR(20),
    spesialisasi VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: ibu_hamil
-- Stores data about pregnant mothers
CREATE TABLE IF NOT EXISTS ibu_hamil (
    id SERIAL PRIMARY KEY,
    nama_ibu VARCHAR(200) NOT NULL,
    nik VARCHAR(20) UNIQUE,
    alamat TEXT,
    no_telp VARCHAR(20),
    tanggal_lahir DATE,
    golongan_darah VARCHAR(5),
    usia_kehamilan INT,
    hpht DATE,
    hpl DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: balita
-- Stores data about toddlers/children
-- Foreign key relationship: id_ibu references ibu_hamil(id)
CREATE TABLE IF NOT EXISTS balita (
    id SERIAL PRIMARY KEY,
    id_ibu INT REFERENCES ibu_hamil(id) ON DELETE SET NULL,
    nama_balita VARCHAR(200) NOT NULL,
    nik VARCHAR(20),
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin VARCHAR(20),
    berat_lahir DECIMAL(5,2),
    tinggi_lahir DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: imunisasi
-- Stores immunization/vaccination records
-- Foreign key relationship: id_balita references balita(id)
CREATE TABLE IF NOT EXISTS imunisasi (
    id SERIAL PRIMARY KEY,
    id_balita INT REFERENCES balita(id) ON DELETE CASCADE,
    jenis_vaksin VARCHAR(100) NOT NULL,
    tanggal_imunisasi DATE NOT NULL,
    berat_badan DECIMAL(5,2),
    tinggi_badan DECIMAL(5,2),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: penimbangan
-- Stores weight and height measurement records
-- Foreign key relationship: id_balita references balita(id)
CREATE TABLE IF NOT EXISTS penimbangan (
    id SERIAL PRIMARY KEY,
    id_balita INT REFERENCES balita(id) ON DELETE CASCADE,
    tanggal_timbang DATE NOT NULL,
    berat_badan DECIMAL(5,2) NOT NULL,
    tinggi_badan DECIMAL(5,2) NOT NULL,
    lingkar_kepala DECIMAL(5,2),
    status_gizi VARCHAR(50),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user
-- Password: 'password' (bcrypt hashed)
INSERT INTO users (username, password, nama_lengkap, email, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@posyandu.id', 'admin')
ON CONFLICT (username) DO NOTHING;

-- Sample data for kader (health cadres)
INSERT INTO kader (nama_kader, nik, alamat, no_telp, tanggal_bergabung) VALUES
('Siti Nurhaliza', '7371234567890001', 'Jl. Kemerdekaan No. 10, Palopo', '081234567890', '2020-01-15'),
('Aminah Sari', '7371234567890002', 'Jl. Diponegoro No. 25, Palopo', '081234567891', '2020-03-20'),
('Fatimah Zahra', '7371234567890003', 'Jl. Sudirman No. 5, Palopo', '081234567892', '2021-05-10')
ON CONFLICT DO NOTHING;

-- Sample data for bidan (midwives)
INSERT INTO bidan (nama_bidan, nik, alamat, no_telp, spesialisasi) VALUES
('Dr. Dewi Kartika', '7371234567890011', 'Jl. Veteran No. 15, Palopo', '081234567900', 'Kebidanan'),
('Ns. Rina Wati, S.Kep', '7371234567890012', 'Jl. Ahmad Yani No. 8, Palopo', '081234567901', 'Kesehatan Ibu dan Anak'),
('Bd. Sri Mulyani', '7371234567890013', 'Jl. Gatot Subroto No. 12, Palopo', '081234567902', 'Bidan Praktik')
ON CONFLICT DO NOTHING;

-- Sample data for ibu_hamil (pregnant mothers)
INSERT INTO ibu_hamil (nama_ibu, nik, alamat, no_telp, tanggal_lahir, golongan_darah, usia_kehamilan, hpht, hpl) VALUES
('Icis', '888777777777', 'Palopo', '0823452346', '1990-05-15', 'O', 28, '2024-03-01', '2024-12-06'),
('Ruhi', '1905467384398', 'Pajalesang', '081235678987', '1992-08-20', 'A', 32, '2024-02-15', '2024-11-21'),
('Siti Aminah', '3301123456780001', 'Jl. Merdeka No. 45', '085612345678', '1988-03-10', 'B', 20, '2024-05-01', '2025-02-05'),
('Dewi Lestari', '3301123456780002', 'Komp. Sejahtera Blok C2', '087787654321', '1995-11-25', 'AB', 16, '2024-06-10', '2025-03-17')
ON CONFLICT (nik) DO NOTHING;

-- Sample data for balita (toddlers)
INSERT INTO balita (id_ibu, nama_balita, nik, tanggal_lahir, jenis_kelamin, berat_lahir, tinggi_lahir) VALUES
(1, 'Ahmad Fauzi', '7371234567890101', '2022-05-15', 'Laki-laki', 3.2, 48.5),
(2, 'Bunga Citra Lestari', '7371234567890102', '2023-08-22', 'Perempuan', 3.0, 47.0),
(3, 'Candra Wijaya', '7371234567890103', '2024-01-01', 'Laki-laki', 3.5, 50.0)
ON CONFLICT DO NOTHING;
