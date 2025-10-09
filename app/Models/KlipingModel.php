<?php

namespace App\Models;

use CodeIgniter\Model;

class KlipingModel extends Model
{
    protected $table            = 'klipings';         // Nama tabel di database
    protected $primaryKey       = 'id';               // Primary key
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';            // Bisa diganti jadi 'object' kalau mau
    protected $useSoftDeletes   = false;              // Ubah ke true kalau pakai soft delete

    protected $allowedFields = [
        'nama_media',
        'kategori',
        'sub_kategori',
        'tanggal',
        'judul',
        'isi',
        'link',
        'gambar_path',
        'ocr_text',
        'klasifikasi',
        'media_type',
        'pdf_path',
        'jpg_path'
    ];

    protected $useTimestamps = true;                  // Aktifkan created_at dan updated_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Opsional: validasi
    protected $validationRules = [
        'nama_media'  => 'required|in_list[Koran Buleleng,Radar Bali,Bali Post,Tribun Bali,Nusa Bali]',
        'kategori'    => 'required|in_list[Olahraga,Pendidikan,Pemerintahan,Kesehatan,Ekonomi]',
        'media_type'  => 'permit_empty|in_list[online,offline]',
        'judul'       => 'permit_empty|max_length[255]',
        'link'        => 'permit_empty|valid_url|max_length[255]',
        'tanggal'     => 'permit_empty|valid_date'
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;
}
