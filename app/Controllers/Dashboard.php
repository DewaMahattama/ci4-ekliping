<?php
namespace App\Controllers;

use App\Models\KlipingModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $klipingModel = new KlipingModel();

        // Total kliping
        $jumlah_kliping = $klipingModel->countAll();

        // Distribusi sentimen
        $positif = $klipingModel->where('klasifikasi', 'Positif')->countAllResults();
        $negatif = $klipingModel->where('klasifikasi', 'Negatif')->countAllResults();
        $netral  = $klipingModel->where('klasifikasi', 'Netral')->countAllResults();

        // Kliping terbaru
        $latest_kliping = $klipingModel
            ->orderBy('created_at', 'DESC')
            ->first();

        // Sumber terbanyak
        $db = \Config\Database::connect();
        $builder = $db->table('klipings');
        $builder->select('nama_media as sumber, COUNT(*) as total');
        $builder->groupBy('nama_media');
        $builder->orderBy('total', 'DESC');
        $top_sources = $builder->get()->getResultArray();  


        // Tren bulanan (ambil 6 bulan terakhir)
        $builder = $db->table('klipings');
        $builder->select("DATE_FORMAT(tanggal, '%Y-%m') as bulan, COUNT(*) as total");
        $builder->groupBy("DATE_FORMAT(tanggal, '%Y-%m')");
        $builder->orderBy("bulan", "ASC");
        $monthly_stats = $builder->get()->getResultArray();

        return view('dashboard/index', [
            'jumlah_kliping' => $jumlah_kliping,
            'positif' => $positif,
            'negatif' => $negatif,
            'netral'  => $netral,
            'latest_kliping' => $latest_kliping,
            'top_sources' => $top_sources,
            'monthly_stats' => $monthly_stats
        ]);
    }
}
