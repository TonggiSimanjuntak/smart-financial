-- =========================================================
-- Schema database Smart Financial
-- Jalankan dengan akun root, karena membutuhkan hak CREATE.
-- =========================================================

USE smart_financial;

-- ---------------------------------------------------------
-- Tabel user: menyimpan akun pengguna
-- ---------------------------------------------------------
CREATE TABLE user (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

-- ---------------------------------------------------------
-- Tabel transaksi: menyimpan semua pemasukan dan pengeluaran
-- ---------------------------------------------------------
CREATE TABLE transaksi (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED  NOT NULL,
    tanggal     DATE          NOT NULL,
    keterangan  VARCHAR(100)  NOT NULL,
    jenis       ENUM('pemasukan', 'pengeluaran') NOT NULL,
    nominal     DECIMAL(15,2) NOT NULL,
    dibuat_pada TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diubah_pada TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_transaksi_nominal
        CHECK (nominal > 0),

    CONSTRAINT fk_transaksi_user
        FOREIGN KEY (user_id) REFERENCES user (id)
        ON DELETE RESTRICT
) ENGINE = InnoDB;

-- ---------------------------------------------------------
-- Tabel riwayat: mencatat setiap perubahan pada transaksi
-- ---------------------------------------------------------
CREATE TABLE riwayat (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT UNSIGNED NULL,
    aksi         ENUM('tambah', 'ubah', 'hapus') NOT NULL,
    kolom_diubah VARCHAR(50)  NULL,
    nilai_lama   VARCHAR(255) NULL,
    nilai_baru   VARCHAR(255) NULL,
    dibuat_pada  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_riwayat_transaksi
        FOREIGN KEY (transaksi_id) REFERENCES transaksi (id)
        ON DELETE SET NULL
) ENGINE = InnoDB;