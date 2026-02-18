<?php

namespace App\Http\Controllers;

// dari penggunaan Http Client Laravel bermaksud untuk mengambil data dari API eksternal
use Illuminate\Support\Facades\Http;

class ExternalDataController extends Controller
{
    // function searchByName
    public function searchByName($name)
    {
        // mengambil data api eksternal
        $response = Http::get("https://bit.ly/48ejMhW");

        // check apakah data api eksternal berhasil atau gagal
        if (!$response->successful()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil api data eksternal',
            ], 500);
        }

        // generate data ke dalam bentuk format json agar menjadi rapi
        $json = json_decode($response->body(), true);

        // check jika format data yang sudah di generate ke dalam bentuk json ada atau gagal
        if (!isset($json['DATA'])) {
            return response()->json([
                'status' => false,
                'message' => 'Format data tidak sesuai'
            ], 500);
        }

        $rows = preg_split("/\r\n|\n|\r/", trim($json['DATA']));
        $header = array_map('trim', explode("|", array_shift($rows)));

        $data = [];
        foreach ($rows as $row) {
            $columns = array_map('trim', explode("|", $row));

            if (count($columns) === count($header)) {
                $data[] = array_combine($header, $columns);
            }
        }

        // ambil dengan filter akan yang dicari berdasarkan nama
        $filtered = collect($data)->filter(function ($item) use ($name) {
            return strtolower(trim($item['NAMA'])) === strtolower(trim($name));
        })->values();

        // response jika data eksternal yang sudah diambil dengan beres difilter berdasarkan nama
        return response()->json([
            'status' => true,
            'data' => $filtered
        ]);
    }

    // function searchByNim
    public function searchByNim($nim)
    {
        // mengambil data api eksternal
        $response = Http::get("https://bit.ly/48ejMhW");

        // check apakah data api eksternal berhasil atau gagal
        if (!$response->successful()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil api data eksternal',
            ], 500);
        }

        // generate data ke dalam bentuk format json agar menjadi rapi
        $json = json_decode($response->body(), true);

        // check jika format data yang sudah di generate ke dalam bentuk json ada atau gagal
        if (!isset($json['DATA'])) {
            return response()->json([
                'status' => false,
                'message' => 'Format data tidak sesuai'
            ], 500);
        }

        $rows = preg_split("/\r\n|\n|\r/", trim($json['DATA']));

        // Ambil header
        $header = array_map('trim', explode("|", array_shift($rows)));

        $data = [];
        foreach ($rows as $row) {
            $columns = array_map('trim', explode("|", $row));

            if (count($columns) === count($header)) {
                $data[] = array_combine($header, $columns);
            }
        }

        // ambil dengan filter akan yang dicari berdasarkan nim
        $filtered = collect($data)->where('NIM', trim($nim))->values();

        // response jika data eksternal yang sudah diambil dengan beres difilter berdasarkan nim
        return response()->json([
            'status' => true,
            'data' => $filtered
        ]);
    }

    // function searchByYmd
    public function searchByYmd($ymd)
    {
        // mengambil data api eksternal
        $response = Http::get("https://bit.ly/48ejMhW");

        // check apakah data api eksternal berhasil atau gagal
        if (!$response->successful()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil api data eksternal',
            ], 500);
        }

        // generate data ke dalam bentuk format json agar menjadi rapi
        $json = json_decode($response->body(), true);

        // check jika format data yang sudah di generate ke dalam bentuk json ada atau gagal
        if (!isset($json['DATA'])) {
            return response()->json([
                'status' => false,
                'message' => 'Format data tidak sesuai'
            ], 500);
        }

        $rows = preg_split("/\r\n|\n|\r/", trim($json['DATA']));
        $header = array_map('trim', explode("|", array_shift($rows)));

        $data = [];

        foreach ($rows as $row) {
            $columns = array_map('trim', explode("|", $row));

            if (count($columns) === count($header)) {
                $data[] = array_combine($header, $columns);
            }
        }

        // ambil dengan filter akan yang dicari berdasarkan ymd
        $filtered = collect($data)->filter(function ($item) use ($ymd) {
            return trim($item['YMD']) === trim($ymd);
        })->values();

        // response jika data eksternal yang sudah diambil dengan beres difilter berdasarkan ymd
        return response()->json([
            'status' => true,
            'data' => $filtered
        ]);
    }
}
