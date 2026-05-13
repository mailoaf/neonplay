<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    public function store(Request $request)
    {
        try {
            // 1. Validasi File dan ID Rental
            $request->validate([
                'verification_file' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'rental_id' => 'required|exists:rentals,id'
            ]);

            if ($request->hasFile('verification_file')) {
                $file = $request->file('verification_file');
                
                // 2. Buat nama file unik
                $filename = time() . '_' . $file->getClientOriginalName();
                
                // 3. Simpan fisik foto ke folder 'storage/app/public/verifications'
                $filePath = $file->storeAs('verifications', $filename, 'public');

                // 4. Update data peminjaman (Rental) di database!
                $rental = Rental::findOrFail($request->rental_id);
                $rental->update([
                    'verification_path' => $filePath
                ]);

                return response()->json([
                    'success' => 'File uploaded successfully.', 
                    'path' => $filePath
                ]);
            }

            return response()->json(['error' => 'File tidak terbaca oleh sistem.'], 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Jika ditolak karena aturan validasi (bukan gambar / lebih dari 2MB)
            return response()->json(['error' => $e->validator->errors()->first()], 422);
        } catch (\Exception $e) {
            // Jika terjadi error fatal di server/database (membantu kita melacak masalah)
            return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
        }
    }
}