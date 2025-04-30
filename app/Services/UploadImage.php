<?php 
namespace App\Services;

use App\Models\User;

use File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Aws\S3\S3Client;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class UploadImage{
    // use this s3 variable to initiaze 
    protected static $s3;

    public static function initS3()
    {
        self::$s3          = Storage::disk('s3');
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
            $path = self::$s3->put($folderPath, $profile);
            self::$s3->url($path);
            return $path;
        } catch (\Exception $e) {
            Log::channel('MFD_Web')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine()."In UploadImage");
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
            Log::channel('MFD_Web')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine()."In UploadImage");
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

    /**
     * @method generate qr with data
     * @param 
     * @return 
     */
    public function qrShow($data)
    {
      try{
            // $jsonData = [
            //     "item_qr" => isset($data) ? $data : ''
            // ];
            // $jsonString = '{ "item_qr": "' . $jsonData['item_qr'] . '" }';

          $qrCode        = new QrCode(strval($data));
          $writer        = new PngWriter();
          $result        = $writer->write($qrCode);
          $qrCodeDataUri = $result->getDataUri();
          return $qrCodeDataUri;
      }
      catch(\Throwable $e)
      {
        Log::channel('MFD_Web')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine()."In UploadImage");
        return redirect()->back()->with([
            'message' => 'An error occurred: ' . $e->getMessage(),
            'alert-type' => 'error'
        ], 400);
      }
    }

    public static function savePaymentBillToS3($customer,$billNo,$billData)
    {
        try{
            $pdf = Pdf::loadView('save-bill.index');
            if ($pdf) {
                $filePath   = 'Bill/'.$customer->customer_id.'_'.$billNo.'/'.str()->random(16).'.pdf';
                dd($filePath);
                $pdfContent = $pdf->output(); 
                $saveBillToS3 = self::uploadToS3($filePath, $pdfContent) ?? null;
                //  $pdf->download('invoice.pdf');
                if($saveBillToS3)
                {
                    dd($filePath);
                    return $filePath;
                }
           }
        }catch(\Throwable $e)
        {
            Log::channel('MFD_Web')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine()."In saveBillToS3");
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }
}

?>