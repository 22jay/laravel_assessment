<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Image;
use Intervention\Image\ImageManagerStatic as ImageManager;

class UploadController extends Controller
{
    // Receive chunk
    public function receiveChunk(Request $req)
    {
        $uploadId = $req->input('upload_id');
        $index = (int) $req->input('chunk_index');
        $total = (int) $req->input('total_chunks');
        $file = $req->file('chunk');
        if(!$uploadId || !$file) return response()->json(['error'=>'missing'],400);

        $dir = "imports/chunks/{$uploadId}";
        Storage::disk('local')->putFileAs($dir, $file, "chunk_{$index}");
        return response()->json(['status'=>'ok','index'=>$index]);
    }

    // Complete upload: validate checksum, assemble, generate variants
    public function completeUpload(Request $req)
    {
        $uploadId = $req->input('upload_id');
        $expected = $req->input('checksum');
        $total = (int)$req->input('total_chunks');
        $dir = storage_path("app/imports/chunks/{$uploadId}");
        if(!is_dir($dir)) return response()->json(['error'=>'chunks missing'],400);

        $assembled = storage_path("app/imports/{$uploadId}.bin");
        $out = fopen($assembled,'w');
        for($i=1;$i<=$total;$i++){
            $chunk = $dir . "/chunk_{$i}";
            if(!file_exists($chunk)) return response()->json(['error'=>"missing chunk {$i}"],400);
            fwrite($out, file_get_contents($chunk));
        }
        fclose($out);

        if($expected){
            $actual = hash_file('sha256', $assembled);
            if($actual !== $expected){ unlink($assembled); return response()->json(['error'=>'checksum_mismatch'],400); }
        }

        $ext = 'jpg';
        $finalPath = "imports/images/{$uploadId}.{$ext}";
        $publicPath = storage_path("app/public/{$finalPath}");
        @mkdir(dirname($publicPath),0777,true);
        rename($assembled, $publicPath);

        // Generate variants with Intervention/Image
        $sizes = [256,512,1024];
        $variants = [];
        foreach($sizes as $size){
            $img = ImageManager::make($publicPath)->resize($size, $size, function($c){ $c->aspectRatio(); $c->upsize(); });
            $variantPath = "imports/images/{$uploadId}_{$size}.{$ext}";
            $img->save(storage_path("app/public/{$variantPath}"));
            $variants[(string)$size] = $variantPath;
        }

        $image = Image::create(['upload_id'=>$uploadId,'path'=>$finalPath,'variants'=>$variants]);
        return response()->json(['status'=>'ok','image_id'=>$image->id,'variants'=>$variants]);
    }
}
