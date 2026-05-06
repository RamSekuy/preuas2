# 📦 Project Setup Guide

Panduan menjalankan project CodeIgniter 4 + TailwindCSS

## 🧰 Requirements

Pastikan sudah terinstall: - Node.js & npm - PHP (\>= 8.x) - Composer -
MySQL / MariaDB

## 🚀 Installation

Install dependency backend & frontend:

    npm install
    composer install

## ⚙️ Konfigurasi Environment

Copy file env:

    cp env .env

Edit file `.env` lalu ubah konfigurasi database:

    database.default.hostname = localhost
    database.default.database = nama_database
    database.default.username = root
    database.default.password =
    database.default.DBDriver = MySQLi
    database.default.port = 3306

Buat database sesuai nama yang ditulis di `.env`.

## 🔧 Build Project (Tailwind + Reset DB + Migrate + Seed)

Perintah ini akan otomatis: - Compile Tailwind CSS - Drop semua tabel
database - Menjalankan migration - Menjalankan seeder

Jalankan:

    npm run build

## ▶️ Menjalankan Server

    npm start

Aplikasi berjalan di: http://localhost:8080

## 💻 Development Mode (Opsional)

Menjalankan Tailwind watch + server bersamaan:

    npm run dev

## ⚡ Quick Start

    npm install
    composer install
    cp env .env
    # edit database di .env
    npm run build
    npm start
