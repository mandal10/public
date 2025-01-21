<?php 
namespace App\Services;

use App\Models\User;
use Log;
use File;
use Illuminate\Support\Facades\Log as FacadesLog;
use Illuminate\Support\Facades\Storage;
use Aws\S3\S3Client;

class UploadImage{
    // use this s3 variable to initiaze 
    protected static $s3;

    public static function initS3()
    {
        self::$s3 = Storage::disk('s3');
    }

    /**
     * @method Uplaod file to s3 bucket
     * @param File
     * @return File path
     */
    public static function uploadToS3($folderPath,$profile)
    {
        try {
            if (!self::$s3) {
                self::initS3(); 
            }
            $path        = self::$s3->put($folderPath, $profile);
            $path        = self::$s3->url($path);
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
            if (!self::$s3) {
                self::initS3(); 
            }
            if(self::$s3->exists($filePath)){
                $disk = self::$s3;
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
    
    /**
     * @method Uplaod file to s3 bucket
     * @param File
     * @return File path
     */
    public static function uploadImagesToS3($folderPath,$picture)
    {
        try {
            if (!self::$s3) {
                self::initS3(); 
            }
            $path = self::$s3->put($folderPath, $picture);
            $path = self::$s3->url($path);
            return $path;
        } catch (\Exception $e) {
            Log::channel('MFD_Api')->error('Upload Inventory images Request By '.$e->getMessage());
        }
    }

    
}

?>