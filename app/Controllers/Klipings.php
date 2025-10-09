<?php

namespace App\Controllers;

use App\Models\KlipingModel;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Dompdf\Dompdf;
use Dompdf\Options;
use setasign\Fpdi\Tcpdf\Fpdi;
use Imagick;

class Klipings extends BaseController
{
    protected $klipingModel;

    public function __construct()
    {
        $this->klipingModel = new KlipingModel();
        helper(['form', 'url']);
    }

    #List Data
    public function index()
    {
        $request = service('request');

        $judul        = $request->getGet('judul');
        $media        = $request->getGet('media');
        $klasifikasi  = $request->getGet('klasifikasi');
        $portal_media = $request->getGet('portal_media');
        $tanggal      = $request->getGet('tanggal');

        $builder = $this->klipingModel;

        if (!empty($judul)) {
            $builder = $builder->like('judul', $judul);
        }
        if (!empty($media)) {
            $builder = $builder->where('media_type', $media);
        }
        if (!empty($klasifikasi)) {
            $builder = $builder->where('klasifikasi', $klasifikasi);
        }
        if (!empty($portal_media)) {
            $builder = $builder->where('nama_media', $portal_media);
        }
        if (!empty($tanggal)) {
            $builder = $builder->where('DATE(tanggal)', $tanggal);
        }

        $klipings = $builder->findAll();

        $mediaTypes = $this->klipingModel->select('media_type')->distinct()->findColumn('media_type');
        $klasifikasis = $this->klipingModel->select('klasifikasi')->distinct()->findColumn('klasifikasi');
        $portalMedia = $this->klipingModel->select('nama_media')->distinct()->findColumn('nama_media');

        return view('klipings/index', [
            'title'        => 'Daftar Kliping',
            'klipings'     => $klipings,
            'judul'        => $judul,
            'media'        => $media,
            'klasifikasi'  => $klasifikasi,
            'portal_media' => $portal_media,
            'tanggal'      => $tanggal,
            'mediaTypes'   => $mediaTypes,
            'klasifikasis' => $klasifikasis,
            'portalMedia'  => $portalMedia,
        ]);
    }

    #Create
    public function create()
    {
        return view('klipings/form', ['isEdit' => false]);
    }

    public function store()
    {
        $request = $this->request;

        $rules = [
            'nama_media'  => 'required|in_list[Koran Buleleng,Radar Bali,Bali Post,Tribun Bali,Nusa Bali]',
            'media_type'  => 'required|in_list[online,offline]',
            'kategori'    => 'required|in_list[Olahraga,Pendidikan,Pemerintahan,Kesehatan,Ekonomi]',
            'tanggal'     => 'required|valid_date',
            'gambar.*'    => 'permit_empty|is_image[gambar.*]|max_size[gambar.*,2048]',
            'judul'       => 'permit_empty|string',
            'isi'         => 'permit_empty|string',
            'link'        => 'permit_empty|valid_url',
            'klasifikasi' => 'permit_empty|in_list[Otomatis,Positif,Netral,Negatif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $data = $request->getPost();

        if ($data['media_type'] === 'online' && (empty($data['judul']) || empty($data['link']))) {
            return redirect()->back()->with('error', 'Judul dan Link wajib untuk media online')->withInput();
        } elseif ($data['media_type'] === 'offline' && empty($data['judul'])) {
            return redirect()->back()->with('error', 'Judul wajib untuk media offline')->withInput();
        }

        $uploadedPaths = [];
        $files = $this->request->getFiles();

        if (isset($files['gambar']) && is_array($files['gambar'])) {
            foreach ($files['gambar'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/kliping-images', $newName);
                    $uploadedPaths[] = 'kliping-images/' . $newName;
                }
            }
        }

        if (!empty($uploadedPaths)) {
            $data['gambar_path'] = implode(',', $uploadedPaths);
        }

        if ($data['klasifikasi'] === 'Otomatis') {
            if ($data['media_type'] === 'offline' && !empty($data['gambar_path'])) {
                try {
                    $firstImage = explode(',', $data['gambar_path'])[0];
                    $ocrText = (new \thiagoalessio\TesseractOCR\TesseractOCR(WRITEPATH . 'uploads/' . $firstImage))->run();
                    $data['ocr_text'] = $ocrText;
                    $data['klasifikasi'] = ucfirst($this->analyzeSentiment($this->limitText($ocrText)));
                } catch (\Exception $e) {
                    $data['klasifikasi'] = 'Sentimen Error';
                }
            } else {
                $textToAnalyze = trim(($data['judul'] ?? '') . ' ' . ($data['isi'] ?? ''));
                $data['klasifikasi'] = ucfirst($this->analyzeSentiment($this->limitText($textToAnalyze)));
            }
        }

        $id = $this->klipingModel->insert($data, true);

        $kliping = (object)$this->klipingModel->find($id);

        // Image base64
        $base64Images = [];
        if (!empty($kliping->gambar_path)) {
            $paths = explode(',', $kliping->gambar_path);
            foreach ($paths as $path) {
                $trimmed = trim($path);
                if ($trimmed !== '') {
                    $fullPath = WRITEPATH . 'uploads/' . $trimmed;
                    if (file_exists($fullPath)) {
                        $type = pathinfo($fullPath, PATHINFO_EXTENSION);
                        $dataImg = file_get_contents($fullPath);
                        $base64Images[] = 'data:image/' . $type . ';base64,' . base64_encode($dataImg);
                    }
                }
            }
        }

        $pdfPath = $this->generatePdf($kliping); 
        $this->klipingModel->update($id, ['pdf_path' => $pdfPath]);

        $jpgPath = $this->convertPdfToJpg($pdfPath, 'kliping-jpg', 'kliping_' . $kliping->id);
        $this->klipingModel->update($id, ['jpg_path' => $jpgPath]);

        return redirect()->to('/klipings/preview/' . $id)->with('success', 'Kliping berhasil dibuat.');
    }

    #Preview
    public function preview($id)
    {
        $klipingArray = $this->klipingModel->find($id);
        if (!$klipingArray) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $kliping = (object)$klipingArray;
        $pdfUrl = base_url('klipings/pdf/' . $id);

        return view('klipings/preview', compact('kliping', 'pdfUrl'));
    }

    public function previewPdf($id)
    {
        $kliping = $this->klipingModel->find($id);
        if (!$kliping) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data tidak ditemukan');
        }

        $kliping = (object)$kliping;

        $base64Image = $this->imageToBase64($kliping->gambar_path ?? null);
        $pdfPath = $this->generatePdf($kliping, $base64Image);

        $filePath = WRITEPATH . 'uploads/' . $pdfPath;

        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Gagal membuat PDF.');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setBody(file_get_contents($filePath));
    }

    #Download
    public function downloadJpg($id)
    {
        $kliping = $this->klipingModel->find($id);
        if (!$kliping || empty($kliping['jpg_path'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gambar JPG tidak ditemukan'
            ])->setStatusCode(404);
        }

        $filePath = WRITEPATH . 'uploads/' . $kliping['jpg_path'];
        if (!file_exists($filePath)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'File tidak ditemukan'
            ])->setStatusCode(404);
        }

        // Download file JPG, beri nama dengan ekstensi .jpg
        return $this->response->download($filePath, null)->setFileName('kliping_' . $id . '.jpg');
    }

    #Edit
    public function edit($id)
    {
        $klipingArray = $this->klipingModel->find($id);
        if (!$klipingArray) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }
        $kliping = (object)$klipingArray;
        return view('klipings/form', ['kliping' => $kliping, 'isEdit' => true]);
    }

    #Update
    public function update($id)
    {
        $klipingArray = $this->klipingModel->find($id);
        if (!$klipingArray) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }
        $kliping = (object)$klipingArray;

        $request = $this->request;
        $rules = [
            'nama_media'  => 'required|in_list[Koran Buleleng,Radar Bali,Bali Post,Tribun Bali,Nusa Bali]',
            'media_type'  => 'required|in_list[online,offline]',
            'kategori'    => 'required|in_list[Olahraga,Pendidikan,Pemerintahan,Kesehatan,Ekonomi]',
            'tanggal'     => 'required|valid_date',
            'gambar.*'    => 'permit_empty|is_image[gambar.*]|max_size[gambar.*,2048]',
            'judul'       => 'permit_empty|string',
            'isi'         => 'permit_empty|string',
            'link'        => 'permit_empty|valid_url',
            'klasifikasi' => 'permit_empty|in_list[Otomatis,Positif,Netral,Negatif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $data = $request->getPost();

        if ($data['media_type'] === 'online' && (empty($data['judul']) || empty($data['link']))) {
            return redirect()->back()->with('error', 'Judul dan Link wajib untuk media online')->withInput();
        }

        if ($data['media_type'] === 'offline' && empty($data['judul'])) {
            return redirect()->back()->with('error', 'Judul wajib untuk media offline')->withInput();
        }

        $files = $this->request->getFiles();
        $uploadedPaths = [];

        if (isset($files['gambar'])) {
            foreach ($files['gambar'] as $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/kliping-images', $newName);
                    $uploadedPaths[] = 'kliping-images/' . $newName;
                }
            }
        }

        if (!empty($uploadedPaths)) {
            if (!empty($kliping->gambar_path)) {
                $oldImages = array_filter(array_map('trim', explode(',', $kliping->gambar_path)));
                foreach ($oldImages as $old) {
                    $full = WRITEPATH . 'uploads/' . $old;
                    if (file_exists($full)) {
                        @unlink($full);
                    }
                }
            }

            $data['gambar_path'] = implode(',', $uploadedPaths);
        } else {
            $data['gambar_path'] = $kliping->gambar_path;
        }

        if (isset($data['klasifikasi']) && $data['klasifikasi'] === 'Otomatis') {
            if ($data['media_type'] === 'offline' && !empty($data['gambar_path'])) {
                try {
                    $firstImage = explode(',', $data['gambar_path'])[0];
                    $ocrText = (new \thiagoalessio\TesseractOCR\TesseractOCR(WRITEPATH . 'uploads/' . trim($firstImage)))->run();
                    $data['ocr_text'] = $ocrText;
                    $data['klasifikasi'] = ucfirst($this->analyzeSentiment($this->limitText($ocrText)));
                } catch (\Exception $e) {
                    $data['klasifikasi'] = 'Sentimen Error';
                }
            } else {
                $textToAnalyze = trim(($data['judul'] ?? '') . ' ' . ($data['isi'] ?? ''));
                $data['klasifikasi'] = ucfirst($this->analyzeSentiment($this->limitText($textToAnalyze)));
            }
        }

        unset($data['gambar']); 

        $this->klipingModel->update($id, $data);

        $kliping = (object)$this->klipingModel->find($id);

        $base64Images = [];
        if (!empty($kliping->gambar_path)) {
            $paths = array_filter(array_map('trim', explode(',', $kliping->gambar_path)));
            foreach ($paths as $p) {
                $full = WRITEPATH . 'uploads/' . $p;
                if (file_exists($full)) {
                    $type = pathinfo($full, PATHINFO_EXTENSION);
                    $dataImg = file_get_contents($full);
                    $base64Images[] = 'data:image/' . $type . ';base64,' . base64_encode($dataImg);
                }
            }
        }

        $pdfPath = $this->generatePdf($kliping, $base64Images);
        $this->klipingModel->update($id, ['pdf_path' => $pdfPath]);

        $jpgPath = $this->convertPdfToJpg($pdfPath, 'kliping-jpg', 'kliping_' . $kliping->id);
        $this->klipingModel->update($id, ['jpg_path' => $jpgPath]);

        return redirect()->to('/klipings/preview/' . $id)
            ->with('success', 'Kliping berhasil diperbarui.');
    }

    #Helper
    private function imageToBase64($relativePath = null)
    {
        if (!$relativePath) return null;

        $fullPath = WRITEPATH . 'uploads/' . $relativePath;
        if (!file_exists($fullPath)) return null;

        $type = mime_content_type($fullPath);
        $data = file_get_contents($fullPath);
        return 'data:' . $type . ';base64,' . base64_encode($data);
    }

    private function limitText($text)
    {
        $words = preg_split('/\s+/', trim($text));
        $limitedText = implode(' ', array_slice($words, 0, 374));
        return substr($limitedText, 0, 2000);
    }

    private function analyzeSentiment($text)
    {
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->post('http://127.0.0.1:5001/analyze', [
                'json' => ['text' => $text], // pakai JSON
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ],
                'timeout' => 60,
            ]);
            $json = json_decode($response->getBody(), true);
            return $json['label'] ?? 'Tidak Terdeteksi';
        } catch (\Exception $e) {
            return 'Sentimen Error: ' . $e->getMessage();
        }
    }

    private function generatePdf($kliping)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);

        $base64Images = [];
        if (!empty($kliping->gambar_path)) {
            $gambarPaths = explode(',', $kliping->gambar_path);
            foreach ($gambarPaths as $path) {
                $trimmed = trim($path);
                if (!empty($trimmed)) {
                    $fullPath = WRITEPATH . 'uploads/' . $trimmed;
                    if (file_exists($fullPath)) {
                        $type = pathinfo($fullPath, PATHINFO_EXTENSION);
                        $data = file_get_contents($fullPath);
                        $base64Images[] = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    }
                }
            }
        }

        $html = view('klipings/pdf', [
            'kliping' => $kliping,
            'base64Images' => $base64Images, 
            'formatTanggalIndonesia' => [$this, 'formatTanggalIndonesia']
        ]);

        $dompdf->loadHtml($html);

        // Tambahkan custom paper size di sini
        $customPaperSize = [0, 0, 956.16, 1575]; // Ukuran dalam point
        $dompdf->setPaper($customPaperSize);

        $dompdf->render();

        $pdfPath = 'kliping-pdf/kliping_' . $kliping->id . '.pdf';
        file_put_contents(WRITEPATH . 'uploads/' . $pdfPath, $dompdf->output());

        return $pdfPath;
    }

    public function convertPdfToJpg($pdfFilePath, $outputFolder, $outputFileNamePrefix)
    {
        $fullPdfPath = WRITEPATH . 'uploads/' . $pdfFilePath;

        if (!file_exists($fullPdfPath)) {
            throw new \Exception("File PDF tidak ditemukan di path: $fullPdfPath");
        }

        $fullOutputFolder = WRITEPATH . 'uploads/' . $outputFolder;
        if (!is_dir($fullOutputFolder)) {
            mkdir($fullOutputFolder, 0755, true);
        }

        try {
            $imagick = new Imagick();
            $imagick->setResolution(300, 300);
            $imagick->readImage($fullPdfPath);

            // Ambil halaman pertama saja
            $imagick->setIteratorIndex(0);
            $page = $imagick->flattenImages();

            $page->setImageBackgroundColor('white');
            $page->setImageFormat('jpeg');
            $page->setImageCompressionQuality(90);

            $jpgFileName = $outputFileNamePrefix . '.jpg';
            $jpgFullPath = $fullOutputFolder . '/' . $jpgFileName;
            $page->writeImage($jpgFullPath);

            $imagick->clear();
            $imagick->destroy();

            // Kembalikan path relatif saja
            return $outputFolder . '/' . $jpgFileName;
        } catch (\Exception $e) {
            throw new \Exception("Gagal convert PDF ke JPG: " . $e->getMessage());
        }
    }

    private function formatTanggalIndonesia($tanggal)
    {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $tanggal = date('Y-m-d', strtotime($tanggal));
        $parts = explode('-', $tanggal);

        return (int)$parts[2] . ' ' . $bulan[(int)$parts[1]] . ' ' . $parts[0];
    }

    #Bulk Action
    public function bulkAction()
    {
        $action = $this->request->getPost('action');
        $ids    = $this->request->getPost('ids'); 

        if (in_array($action, ['delete', 'download']) && empty($ids)) {
            return redirect()->back()->with('error', 'Tidak ada data dipilih');
        }

        switch ($action) {
            case 'delete':
                return $this->deleteSelected($ids);

            case 'deleteAll':
                return $this->deleteAll();

            case 'download':
                return $this->downloadSelected($ids);

            case 'downloadAll':
                return $this->downloadAll();

            default:
                return redirect()->back()->with('error', 'Aksi tidak dikenali');
        }
    }

    private function deleteSelected($ids)
    {
        $this->klipingModel->whereIn('id', $ids)->delete();
        return redirect()->back()->with('success', 'Data terpilih berhasil dihapus');
    }

    private function deleteAll()
    {
        $this->klipingModel->truncate();
        return redirect()->back()->with('success', 'Semua data berhasil dihapus');
    }

    private function downloadSelected(array $ids)
    {
        $zip = new \ZipArchive();
        $zipFileName = WRITEPATH . 'uploads/klipings_selected_' . time() . '.zip';

        if (file_exists($zipFileName)) {
            unlink($zipFileName);
        }

        if ($zip->open($zipFileName, \ZipArchive::CREATE) !== TRUE) {
            throw new \Exception('Gagal membuat file ZIP');
        }

        foreach ($ids as $id) {
            $kliping = $this->klipingModel->find($id);
            if ($kliping && !empty($kliping['jpg_path'])) {
                $fullPath = WRITEPATH . 'uploads/' . $kliping['jpg_path'];
                if (file_exists($fullPath)) {
                    $zip->addFile($fullPath, 'kliping_' . $kliping['id'] . '.jpg');
                }
            }
        }

        $zip->close();

        register_shutdown_function(function() use ($zipFileName) {
            if (file_exists($zipFileName)) {
                unlink($zipFileName);
            }
        });

        return $this->response->download($zipFileName, null)
            ->setFileName('klipings_selected_images.zip');
    }


    public function downloadAll()
    {
        $klipings = $this->klipingModel->findAll();

        if (!$klipings) {
            return redirect()->back()->with('error', 'Data kosong');
        }

        $zip = new \ZipArchive();
        $zipFileName = WRITEPATH . 'uploads/klipings_all_' . time() . '.zip';

        if (file_exists($zipFileName)) {
            unlink($zipFileName);
        }

        if ($zip->open($zipFileName, \ZipArchive::CREATE) !== TRUE) {
            throw new \Exception('Gagal membuat file ZIP');
        }

        foreach ($klipings as $kliping) {
            if (!empty($kliping['jpg_path'])) {
                $fullPath = WRITEPATH . 'uploads/' . $kliping['jpg_path'];
                if (file_exists($fullPath)) {
                    $zip->addFile($fullPath, 'kliping_' . $kliping['id'] . '.jpg');
                }
            }
        }

        $zip->close();

        register_shutdown_function(function() use ($zipFileName) {
            if (file_exists($zipFileName)) {
                unlink($zipFileName);
            }
        });

        return $this->response->download($zipFileName, null)
            ->setFileName('klipings_all_images.zip');
    }

    public function filter()
    {
        $judul = $this->request->getGet('judul');
        $media = $this->request->getGet('media');
        $klasifikasi = $this->request->getGet('klasifikasi');
        $portal_media = $this->request->getGet('portal_media');
        $tanggal = $this->request->getGet('tanggal');

        $query = $this->klipingModel;

        if ($judul) {
            $query = $query->like('judul', $judul);
        }
        if ($media) {
            $query = $query->where('media_type', $media);
        }
        if ($klasifikasi) {
            $query = $query->where('klasifikasi', $klasifikasi);
        }
        if ($portal_media) {
            $query = $query->where('nama_media', $portal_media);
        }
        if ($tanggal) {
            $query = $query->where('tanggal', $tanggal);
        }

        $data['klipings'] = $query->findAll();

        return view('klipings/filter', $data);
    }

    public function show($filename)
    {
        $path = WRITEPATH . 'uploads/kliping-images/' . $filename;

        if (!file_exists($path)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Image not found");
        }

        $mime = mime_content_type($path);
        return $this->response
                    ->setHeader('Content-Type', $mime)
                    ->setBody(file_get_contents($path));
    }
}
