<?php

namespace App\Providers;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Firestore;
use Illuminate\Support\ServiceProvider;

class FirebaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
         $this->app->singleton(Firestore::class, function ($app) {
            // Ensure your service account JSON file is in storage/app or storage/firebase
            $serviceAccountPath = storage_path('firebase/firebase_service_account.json');

            // Check if the file exists before proceeding
            if (!file_exists($serviceAccountPath)) {
                throw new \Exception('Firebase service account file not found at: ' . $serviceAccountPath);
            }

            $factory = (new Factory)->withServiceAccount($serviceAccountPath);

            // For Firestore, you typically want the database instance
            return $factory->createFirestore();
        });

        // You might also bind the database directly for convenience
        $this->app->singleton(\Google\Cloud\Firestore\FirestoreClient::class, function ($app) {
            return $app->make(Firestore::class)->database();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
