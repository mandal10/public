<?php 
namespace App\Services;

use App\Models\User;
use Log;
use File;
use Illuminate\Support\Facades\Log as FacadesLog;
use Illuminate\Support\Facades\Storage;

class UploadImage{
    /**
     * @method Uplaod file to s3 bucket
     * @param File
     * @return File path
     */
    public static function uploadToS3($folderPath,$profile)
    {
        try {
            $path        = Storage::disk('s3')->put($folderPath, $profile);
            $path        = Storage::disk('s3')->url($path);
            $parsedUrl   = parse_url($path);
            $path        = $parsedUrl['path'];
            $filePath    = ltrim($path, '/');
            return $filePath;
        } catch (\Exception $e) {
            FacadesLog::channel('errorLog')->error('Upload File Catch Block Request By '.AuthInfo::getUserName().''.$e->getMessage().'At line:'.$e->getLine());
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }

     /**
     * @method get existing file path url
     * @param File
     * @return File path
     */
    public static function getExistsSignedUrl($filePath)
    {
        try{
            if(Storage::disk('s3')->exists($filePath)){
                $disk = Storage::disk('s3');
                $url = $disk->temporaryUrl(
                    $filePath, 
                    now()->addMinutes(1440) 
                );
                return $url;
            }else{
                return '';
            }
        }
        catch(\Exception $e){
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }
    
    
}

?>