<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;

class ImportController extends Controller
{
    /**
     * Import CSV and upsert Users by email. Accepts optional image filename column `image` which will attach by upload_id.
     */
    public function import(Request $req)
    {
        $file = $req->file('csv');
        if(!$file) return response()->json(['error'=>'csv missing'], 400);

        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $required = ['email'];
        $summary = ['total'=>0,'imported'=>0,'updated'=>0,'invalid'=>0,'duplicates'=>0];
        $seen = [];

        while(($row = fgetcsv($handle)) !== false){
            $summary['total']++;
            $data = array_combine($header, $row);
            // basic validation
            foreach($required as $r){ if(empty($data[$r])){ $summary['invalid']++; continue 2; } }
            $email = strtolower(trim($data['email']));
            if(isset($seen[$email])){ $summary['duplicates']++; continue; }
            $seen[$email]=true;

            $user = User::where('email',$email)->first();
            if($user){
                $user->update(['name'=>$data['name'] ?? $user->name, 'meta'=>$data]);
                $summary['updated']++;
            }else{
                User::create(['email'=>$email,'name'=>$data['name'] ?? null,'meta'=>$data]);
                $summary['imported']++;
            }
            // If CSV references an image upload_id, attach primary image idempotently
            if(!empty($data['image_upload_id'])){
                $uploadId = $data['image_upload_id'];
                $img = Image::where('upload_id',$uploadId)->first();
                if($img){
                    // attach only if no primary exists or different
                    $existing = $user ? $user->primaryImage()->first() : null;
                    if(!$existing || $existing->id !== $img->id){
                        // set previous primary false and set this
                        if($existing){ $existing->update(['is_primary'=>false]); }
                        $img->update(['entity_type'=>User::class,'entity_id'=> $user->id ?? User::where('email',$email)->value('id'),'is_primary'=>true]);
                    }
                }
            }
        }
        fclose($handle);
        return response()->json($summary);
    }
}
