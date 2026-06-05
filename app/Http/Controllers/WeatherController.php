<?php

namespace App\Http\Controllers;

use App\Models\FloodReport;
use App\Models\CommunityTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class WeatherController extends \Illuminate\Routing\Controller
{
    private $useFileDb = false;

    public function __construct()
    {
        // Check if sqlite driver works, otherwise fallback to File DB
        try {
            // We just test a query or check if PDO driver is loaded
            if (!extension_loaded('pdo_sqlite')) {
                $this->useFileDb = true;
            }
        } catch (\Exception $e) {
            $this->useFileDb = true;
        }
    }

    /**
     * Get the live or simulated weather and dashboard state
     */
    public function getDashboardData()
    {
        // 1. Fetch weather from Open-Meteo (lat: -6.9744, lon: 107.6394 for Bojongsoang, Bandung)
        $weatherData = Cache::remember('bojongsoang_weather', 600, function () {
            try {
                $response = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => -6.9744,
                    'longitude' => 107.6394,
                    'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,rain,weather_code,wind_speed_10m',
                    'hourly' => 'precipitation_probability,precipitation,rain,weather_code',
                    'daily' => 'temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_hours,precipitation_probability_max',
                    'timezone' => 'Asia/Jakarta'
                ]);

                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Exception $e) {
                Log::error('Open-Meteo API Error: ' . $e->getMessage());
            }

            return null;
        });

        // 2. Default data structure if API fails
        $current = [
            'temp' => 26.5,
            'feels_like' => 28.0,
            'humidity' => 82,
            'precipitation' => 0.0, // mm
            'rain_duration' => 0.0, // hours
            'wind_speed' => 8.5,
            'weather_code' => 3, // Overcast
            'description' => 'Mendung Tipis',
            'warning_status' => 'AMAN',
            'warning_color' => 'emerald',
            'status_description' => 'Kondisi cuaca Bojongsoang terpantau kondusif. Tetap waspada terhadap perubahan cuaca mendadak.'
        ];

        if ($weatherData) {
            $cur = $weatherData['current'] ?? [];
            $daily = $weatherData['daily'] ?? [];
            
            // Extract current rainfall
            $precipitation = floatval($cur['precipitation'] ?? 0.0);
            
            // Extract daily precipitation sum or forecast hours
            $precipitationSum = floatval($daily['precipitation_sum'][0] ?? 0.0);
            $precipitationHours = floatval($daily['precipitation_hours'][0] ?? 0.0);
            
            // Calculate status based on rain duration and curah hujan (precipitation in daily/hourly)
            $warningStatus = 'AMAN';
            $warningColor = 'emerald';
            $statusDesc = 'Kondisi cuaca Bojongsoang terpantau aman. Aktivitas warga dapat berjalan normal.';
            
            // Thresholds
            // Curah hujan (mm) & Durasi hujan (hours)
            $maxCurah = max($precipitation, $precipitationSum);
            $maxDurasi = $precipitationHours;
            
            if ($maxCurah > 50.0 || $maxDurasi > 6.0) {
                $warningStatus = 'AWAS';
                $warningColor = 'red';
                $statusDesc = 'Bahaya! Curah hujan ekstrem terdeteksi. Risiko banjir besar di area rawan (Cienteung, Tegalluar). Segera siapkan evakuasi mandiri!';
            } elseif ($maxCurah > 20.0 || $maxDurasi > 3.0) {
                $warningStatus = 'SIAGA';
                $warningColor = 'amber';
                $statusDesc = 'Siaga! Curah hujan tinggi berlangsung lama. Genangan air mulai naik. Pantau saluran air dan amankan barang berharga.';
            } elseif ($maxCurah > 5.0 || $maxDurasi > 1.0) {
                $warningStatus = 'WASPADA';
                $warningColor = 'yellow';
                $statusDesc = 'Waspada! Hujan sedang terpantau. Potensi genangan air di jalan raya Bojongsoang. Kurangi kecepatan berkendara.';
            }

            // Map weather codes to Indonesian descriptions
            $weatherCode = intval($cur['weather_code'] ?? 0);
            $desc = $this->getWeatherDescription($weatherCode);

            $current = [
                'temp' => floatval($cur['temperature_2m'] ?? 26.5),
                'feels_like' => floatval($cur['apparent_temperature'] ?? 28.0),
                'humidity' => intval($cur['relative_humidity_2m'] ?? 82),
                'precipitation' => $maxCurah, // Use maximum of current and daily sum for context
                'rain_duration' => $maxDurasi,
                'wind_speed' => floatval($cur['wind_speed_10m'] ?? 8.5),
                'weather_code' => $weatherCode,
                'description' => $desc,
                'warning_status' => $warningStatus,
                'warning_color' => $warningColor,
                'status_description' => $statusDesc
            ];
        }

        // 3. Fetch reports and tasks from database or file storage
        $reports = $this->getReports();
        $tasks = $this->getTasks();

        return response()->json([
            'success' => true,
            'db_mode' => $this->useFileDb ? 'FileJSON' : 'SQLite',
            'weather' => $current,
            'reports' => $reports,
            'tasks' => $tasks,
            'location' => [
                'name' => 'Kecamatan Bojongsoang, Kabupaten Bandung',
                'lat' => -6.9744,
                'lon' => 107.6394,
                'district' => 'Bojongsoang'
            ]
        ]);
    }

    /**
     * Submit a new flood report (Pancasila 2nd & 5th Principle)
     */
    public function submitReport(Request $request)
    {
        $validated = $request->validate([
            'reporter_name' => 'required|string|max:100',
            'location' => 'required|string|max:150',
            'water_level' => 'required|integer|min:0|max:300',
            'description' => 'nullable|string|max:500',
        ]);

        $newReport = [
            'id' => time(),
            'reporter_name' => $validated['reporter_name'],
            'location' => $validated['location'],
            'water_level' => intval($validated['water_level']),
            'description' => $validated['description'] ?? 'Tidak ada deskripsi tambahan.',
            'status' => 'Pending',
            'created_at' => now()->toIso8601String()
        ];

        if (!$this->useFileDb) {
            try {
                $report = FloodReport::create([
                    'reporter_name' => $newReport['reporter_name'],
                    'location' => $newReport['location'],
                    'water_level' => $newReport['water_level'],
                    'description' => $newReport['description'],
                    'status' => 'Pending'
                ]);
                $newReport['id'] = $report->id;
            } catch (\Exception $e) {
                $this->useFileDb = true;
                $this->saveReportToFile($newReport);
            }
        } else {
            $this->saveReportToFile($newReport);
        }

        return response()->json([
            'success' => true,
            'message' => 'Laporan banjir berhasil dikirim! Petugas dan warga sekitar akan segera meninjau.',
            'report' => $newReport
        ]);
    }

    /**
     * Add volunteer count to community tasks (Pancasila Gotong Royong values)
     */
    public function joinTask($id)
    {
        $taskJoined = null;

        if (!$this->useFileDb) {
            try {
                $task = CommunityTask::find($id);
                if ($task) {
                    $task->increment('volunteers_count');
                    $taskJoined = $task->toArray();
                }
            } catch (\Exception $e) {
                $this->useFileDb = true;
            }
        }

        if ($this->useFileDb || !$taskJoined) {
            $tasks = $this->getFileTasks();
            foreach ($tasks as &$t) {
                if ($t['id'] == $id) {
                    $t['volunteers_count']++;
                    $taskJoined = $t;
                    break;
                }
            }
            if ($taskJoined) {
                $this->saveTasksToFile($tasks);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas kepedulian Anda!',
            'task' => $taskJoined
        ]);
    }

    /**
     * Submit a new gotong royong community task (Pancasila 3rd & 5th Principle)
     */
    public function submitTask(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string|max:500',
            'location' => 'required|string|max:150',
        ]);

        $newTask = [
            'id' => time(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'status' => 'Persiapan',
            'volunteers_count' => 1,
            'created_at' => now()->toIso8601String()
        ];

        if (!$this->useFileDb) {
            try {
                $task = CommunityTask::create([
                    'title' => $newTask['title'],
                    'description' => $newTask['description'],
                    'location' => $newTask['location'],
                    'status' => 'Persiapan',
                    'volunteers_count' => 1
                ]);
                $newTask['id'] = $task->id;
            } catch (\Exception $e) {
                $this->useFileDb = true;
                $this->saveTaskToFile($newTask);
            }
        } else {
            $this->saveTaskToFile($newTask);
        }

        return response()->json([
            'success' => true,
            'message' => 'Aksi Gotong Royong berhasil diinisiasi!',
            'task' => $newTask
        ]);
    }

    // Helper functions for file-based DB persistence
    private function getReports()
    {
        if (!$this->useFileDb) {
            try {
                $reports = FloodReport::orderBy('created_at', 'desc')->take(10)->get();
                if ($reports->isNotEmpty()) {
                    return $reports;
                }
            } catch (\Exception $e) {
                $this->useFileDb = true;
            }
        }
        return $this->getFileReports();
    }

    private function getTasks()
    {
        if (!$this->useFileDb) {
            try {
                $tasks = CommunityTask::orderBy('created_at', 'desc')->get();
                if ($tasks->isNotEmpty()) {
                    return $tasks;
                }
            } catch (\Exception $e) {
                $this->useFileDb = true;
            }
        }
        return $this->getFileTasks();
    }

    private function getFileReports()
    {
        $path = storage_path('app/flood_reports.json');
        if (!File::exists($path)) {
            $fallbacks = $this->getFallbackReports();
            $this->ensureStorageDirExists();
            File::put($path, json_encode($fallbacks, JSON_PRETTY_PRINT));
            return $fallbacks;
        }
        return json_decode(File::get($path), true);
    }

    private function getFileTasks()
    {
        $path = storage_path('app/community_tasks.json');
        if (!File::exists($path)) {
            $fallbacks = $this->getFallbackTasks();
            $this->ensureStorageDirExists();
            File::put($path, json_encode($fallbacks, JSON_PRETTY_PRINT));
            return $fallbacks;
        }
        return json_decode(File::get($path), true);
    }

    private function saveReportToFile($report)
    {
        $reports = $this->getFileReports();
        array_unshift($reports, $report);
        // Keep only top 20
        $reports = array_slice($reports, 0, 20);
        $path = storage_path('app/flood_reports.json');
        $this->ensureStorageDirExists();
        File::put($path, json_encode($reports, JSON_PRETTY_PRINT));
    }

    private function saveTaskToFile($task)
    {
        $tasks = $this->getFileTasks();
        array_unshift($tasks, $task);
        $path = storage_path('app/community_tasks.json');
        $this->ensureStorageDirExists();
        File::put($path, json_encode($tasks, JSON_PRETTY_PRINT));
    }

    private function saveTasksToFile($tasks)
    {
        $path = storage_path('app/community_tasks.json');
        $this->ensureStorageDirExists();
        File::put($path, json_encode($tasks, JSON_PRETTY_PRINT));
    }

    private function ensureStorageDirExists()
    {
        $dir = storage_path('app');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true, true);
        }
    }

    private function getWeatherDescription($code)
    {
        $codes = [
            0 => 'Cerah',
            1 => 'Sebagian Besar Cerah',
            2 => 'Berawan Sebagian',
            3 => 'Mendung Berawan',
            45 => 'Berkabut',
            48 => 'Rembun Berkabut Kristal',
            51 => 'Gerimis Ringan',
            53 => 'Gerimis Sedang',
            55 => 'Gerimis Lebat',
            61 => 'Hujan Ringan',
            63 => 'Hujan Sedang',
            65 => 'Hujan Lebat',
            71 => 'Hujan Salju Ringan',
            73 => 'Hujan Salju Sedang',
            75 => 'Hujan Salju Lebat',
            77 => 'Butiran Salju',
            80 => 'Hujan Pancaroba Ringan',
            81 => 'Hujan Pancaroba Sedang',
            82 => 'Hujan Deras / Badai',
            95 => 'Hujan Badai Petir',
            96 => 'Badai Petir dengan Es Ringan',
            99 => 'Badai Petir dengan Es Lebat',
        ];

        return $codes[$code] ?? 'Hujan';
    }

    private function getFallbackReports()
    {
        return [
            [
                'id' => 101,
                'reporter_name' => 'Ahmad Subarjo',
                'location' => 'Kampung Cienteung (RT 03/RW 20)',
                'water_level' => 45,
                'description' => 'Saluran drainase sekunder meluap karena tumpukan sampah, air setinggi betis orang dewasa mulai masuk halaman rumah warga.',
                'status' => 'Verified',
                'created_at' => now()->subMinutes(45)->toIso8601String()
            ],
            [
                'id' => 102,
                'reporter_name' => 'Siti Aminah',
                'location' => 'Jalan Raya Bojongsoang (Depan Toserba Griya)',
                'water_level' => 20,
                'description' => 'Genangan air menutupi badan jalan raya menyebabkan arus lalu lintas dari Bandung menuju Baleendah macet parah.',
                'status' => 'Verified',
                'created_at' => now()->subHours(2)->toIso8601String()
            ],
            [
                'id' => 103,
                'reporter_name' => 'Budi Santoso',
                'location' => 'Desa Tegalluar (Area Dekat Stasiun KCIC)',
                'water_level' => 15,
                'description' => 'Saluran air tersumbat lumpur proyek. Air menggenangi jalan desa sekitar 15cm namun masih aman dilalui kendaraan roda dua.',
                'status' => 'Resolved',
                'created_at' => now()->subHours(6)->toIso8601String()
            ]
        ];
    }

    private function getFallbackTasks()
    {
        return [
            [
                'id' => 201,
                'title' => 'Gotong Royong Pembersihan Gorong-Gorong Cienteung',
                'description' => 'Pembersihan tumpukan sampah plastik dan endapan lumpur di saluran air utama Cienteung untuk memperlancar aliran air menuju Sungai Citarum.',
                'location' => 'Cienteung RT 03/20',
                'status' => 'Aktif',
                'volunteers_count' => 18,
                'created_at' => now()->subHours(4)->toIso8601String()
            ],
            [
                'id' => 202,
                'title' => 'Posko Dapur Umum Gotong Royong Bojongsoang',
                'description' => 'Pendirian dapur umum darurat mandiri untuk suplai konsumsi warga terdampak genangan air dan petugas penjaga pintu air.',
                'location' => 'Kantor Desa Bojongsoang',
                'status' => 'Persiapan',
                'volunteers_count' => 8,
                'created_at' => now()->subHours(1)->toIso8601String()
            ],
            [
                'id' => 203,
                'title' => 'Patroli Siaga Sungai Citarum & Pintu Air',
                'description' => 'Kerja bakti piket ronda malam di bantaran Sungai Citarum untuk memantau level water gauge utama dan melaporkan secara real-time.',
                'location' => 'Jembatan Bojongsoang',
                'status' => 'Aktif',
                'volunteers_count' => 12,
                'created_at' => now()->subHours(12)->toIso8601String()
            ]
        ];
    }
}
