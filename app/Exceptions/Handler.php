<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
// Import JsonResponse untuk mengirim respons JSON
use Illuminate\Http\JsonResponse;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $e)
    {
        // [MODIFIKASI]
        // Jika request datang dari API (seperti Arduino Anda yang mengirim header JSON)
        // maka kita akan mengirimkan respons error dalam format JSON yang bersih.
        if ($request->is('api/*') || $request->expectsJson()) {
            
            // Siapkan respons JSON sederhana
            $response = [
                'status' => 'error',
                'message' => 'Terjadi kesalahan di server.'
            ];

            // Jika mode debug aktif, tambahkan detail error ke respons JSON
            // agar lebih mudah di-debug dari Serial Monitor Arduino.
            if (config('app.debug')) {
                $response['exception'] = get_class($e);
                $response['error_message'] = $e->getMessage();
            }

            // Tentukan status code HTTP (contoh: 500 untuk error server)
            $statusCode = $this->isHttpException($e) ? $e->getStatusCode() : 500;

            return new JsonResponse($response, $statusCode);
        }
        
        // Untuk request dari browser biasa, biarkan Laravel menampilkan halaman error HTML seperti biasa.
        return parent::render($request, $e);
    }
}
