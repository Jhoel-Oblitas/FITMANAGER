<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    protected ?string $databaseUrl;
    protected ?string $databaseSecret;
    protected ?string $projectId;

    public function __construct()
    {
        $this->databaseUrl = rtrim(config('firebase.database_url', ''), '/');
        $this->databaseSecret = config('firebase.database_secret', '');
        $this->projectId = config('firebase.project_id', 'fitmanager');
    }

    /**
     * Verifica si Firebase está configurado para sincronización en tiempo real.
     */
    public function isConfigured(): bool
    {
        return !empty($this->databaseUrl) || !empty(config('firebase.api_key'));
    }

    /**
     * Retorna la configuración pública para el frontend JavaScript (Web SDK).
     */
    public function getPublicConfig(): array
    {
        return [
            'apiKey' => config('firebase.api_key', ''),
            'authDomain' => config('firebase.auth_domain', $this->projectId . '.firebaseapp.com'),
            'databaseURL' => $this->databaseUrl,
            'projectId' => $this->projectId,
            'storageBucket' => config('firebase.storage_bucket', $this->projectId . '.appspot.com'),
            'messagingSenderId' => config('firebase.messaging_sender_id', ''),
            'appId' => config('firebase.app_id', ''),
            'isConfigured' => $this->isConfigured(),
        ];
    }

    /**
     * Sincroniza un evento de progreso de ejercicio en tiempo real con Firebase.
     */
    public function pushProgresoEjercicio(array $data): bool
    {
        if (empty($this->databaseUrl)) {
            return false;
        }

        try {
            $url = $this->databaseUrl . '/entrenamientos_activos/' . ($data['id_usuario'] ?? 'general') . '/' . ($data['id_progreso'] ?? time()) . '.json';

            if (!empty($this->databaseSecret)) {
                $url .= '?auth=' . urlencode($this->databaseSecret);
            }

            $response = Http::timeout(3)->put($url, array_merge($data, [
                'updated_at_firebase' => now()->toISOString()
            ]));

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Firebase Realtime push failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Sincroniza un registro de asistencia en Firebase en tiempo real.
     */
    public function pushAsistencia(array $data): bool
    {
        if (empty($this->databaseUrl)) {
            return false;
        }

        try {
            $url = $this->databaseUrl . '/asistencias_en_vivo/' . ($data['id_asistencia'] ?? time()) . '.json';

            if (!empty($this->databaseSecret)) {
                $url .= '?auth=' . urlencode($this->databaseSecret);
            }

            $response = Http::timeout(3)->put($url, array_merge($data, [
                'timestamp' => now()->toISOString()
            ]));

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Firebase Asistencia push failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Sincroniza o actualiza un usuario en Firebase.
     */
    public function syncUsuario(array $data): bool
    {
        if (empty($this->databaseUrl)) {
            return false;
        }

        try {
            $id = $data['id_usuario'] ?? null;
            if (!$id) return false;

            $url = $this->databaseUrl . '/usuarios/' . $id . '.json';

            if (!empty($this->databaseSecret)) {
                $url .= '?auth=' . urlencode($this->databaseSecret);
            }

            // Excluir contraseña por seguridad
            unset($data['password']);

            $response = Http::timeout(3)->patch($url, $data);
            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Firebase syncUsuario failed: ' . $e->getMessage());
            return false;
        }
    }
}
