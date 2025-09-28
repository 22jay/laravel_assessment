<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ImportUpsertTest extends TestCase
{
    public function test_upsert_creates_and_updates()
    {
        // clean
        User::where('email','exists@example.com')->delete();
        $csv = fopen(storage_path('testing_import.csv'),'w');
        fputcsv($csv,['email','name']);
        fputcsv($csv,['exists@example.com','First']);
        fclose($csv);

        $response = $this->post('/import/csv', ['csv'=>new \Illuminate\Http\UploadedFile(storage_path('testing_import.csv'), 'testing_import.csv')]);
        $response->assertStatus(200);
    }
}
