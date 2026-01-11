<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * PageController
 * Controller untuk mengelola semua halaman website
 * 
 * @author Dzaky Mushaddaq
 */
class PageController extends Controller
{
    /**
     * URL API Node.js
     */
    private $apiUrl = 'http://localhost:3001/api';

    /**
     * Halaman Beranda
     */
    public function index()
    {
        $features = [];
        $services = [];
        
        try {
            // Fetch features dari Node.js API
            $featuresResponse = Http::get($this->apiUrl . '/features');
            if ($featuresResponse->successful()) {
                $features = $featuresResponse->json()['data'] ?? [];
            }
            
            // Fetch services untuk tampilan populer
            $servicesResponse = Http::get($this->apiUrl . '/services');
            if ($servicesResponse->successful()) {
                $services = array_slice($servicesResponse->json()['data'] ?? [], 0, 4);
            }
        } catch (\Exception $e) {
            // Fallback jika API tidak tersedia
        }
        
        return view('index', compact('features', 'services'));
    }

    /**
     * Halaman Tentang Kami
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Halaman Layanan
     */
    public function services()
    {
        $services = [];
        
        try {
            $response = Http::get($this->apiUrl . '/services');
            if ($response->successful()) {
                $services = $response->json()['data'] ?? [];
            }
        } catch (\Exception $e) {
            // Fallback jika API tidak tersedia
        }
        
        return view('services', compact('services'));
    }

    /**
     * Halaman Kontak
     */
    public function contact()
    {
        $services = [];
        
        try {
            $response = Http::get($this->apiUrl . '/services');
            if ($response->successful()) {
                $services = $response->json()['data'] ?? [];
            }
        } catch (\Exception $e) {
            // Fallback
        }
        
        return view('contact', compact('services'));
    }

    /**
     * Submit Order ke API
     */
    public function submitOrder(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'jenis_sepatu' => 'nullable|string',
            'layanan' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        try {
            $response = Http::post($this->apiUrl . '/orders', $validated);
            
            if ($response->successful()) {
                return redirect()->back()->with('success', 'Order berhasil dikirim! Kami akan menghubungi Anda via WhatsApp.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
        
        return redirect()->back()->with('error', 'Gagal mengirim order. Silakan coba lagi.');
    }

    /**
     * Halaman Testimoni
     */
    public function testimonials()
    {
        $testimonials = [];
        
        try {
            $response = Http::get($this->apiUrl . '/testimonials');
            if ($response->successful()) {
                $testimonials = $response->json()['data'] ?? [];
            }
        } catch (\Exception $e) {
            // Fallback
        }
        
        return view('testimonials', compact('testimonials'));
    }

    /**
     * Halaman Tracking Order (halaman tambahan)
     */
    public function tracking()
    {
        return view('tracking');
    }
}
