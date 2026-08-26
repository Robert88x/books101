<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Illuminate\Support\Str;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Contract\Auth;
use Kreait\Firebase\Contract\Firestore;
use Kreait\Firebase\Contract\Storage;

class FirebaseService
{
    private ?Auth $auth = null;

    private ?Firestore $firestore = null;

    private ?Storage $storage = null;

    public function auth(): Auth
    {
        return $this->auth ??= $this->factory()->createAuth();
    }

    public function firestore(): Firestore
    {
        return $this->firestore ??= $this->factory()->createFirestore();
    }

    public function storage(): Storage
    {
        return $this->storage ??= $this->factory()->createStorage();
    }

    public function signIn(string $email, string $password): array
    {
        $apiKey = config('firebase.web_api_key');

        if (! $apiKey) {
            throw new InvalidArgumentException('FIREBASE_WEB_API_KEY is not configured.');
        }

        $response = Http::post("https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key={$apiKey}", [
            'email' => $email,
            'password' => $password,
            'returnSecureToken' => true,
        ]);

        $response->throw();

        return $response->json();
    }

    public function upload(UploadedFile $file, string $directory = 'covers'): string
    {
        $path = trim($directory, '/').'/'.uniqid('', true).'.'.$file->getClientOriginalExtension();
        $token = (string) Str::uuid();
        $this->storage()->getBucket()->upload($file->getContent(), [
            'name' => $path,
            'metadata' => [
                'contentType' => $file->getMimeType(),
                'metadata' => ['firebaseStorageDownloadTokens' => $token],
            ],
        ]);

        return $path;
    }

    public function publicUrl(string $path): string
    {
        return $this->storage()->getBucket()->object($path)->signedUrl(new \DateTime('+1 hour'));
    }

    public function delete(string $path): void
    {
        $this->storage()->getBucket()->object($path)->delete();
    }

    private function factory(): Factory
    {
        $factory = (new Factory)->withProjectId(config('firebase.project_id'));
        $credentials = config('firebase.credentials');

        if ($credentials) {
            $factory = $factory->withServiceAccount($credentials);
        }

        if (config('firebase.storage_bucket')) {
            $factory = $factory->withDefaultStorageBucket(config('firebase.storage_bucket'));
        }

        return $factory;
    }
}