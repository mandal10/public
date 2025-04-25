<?php 
namespace App\Services;
use App\Services\LogServices;
use Illuminate\Support\Facades\Http;

class WhatsappServices{
     

    // /**
    //  * @method Send bill to customers
    //  * @param 
    //  * @return response
    //  */
    // public function sendBill()
    // {
    //     try{
    //         $response = Http::post('https://web.wabridge.com/api/createtextmessage', [   
    //                                                                                     "app-key"           => "670e44d7-e6f5-4e86-9b83-3bfdb2fd3a24",
    //                                                                                     "auth-key"          => "07374a2fde22a493f6f4e5a5c00ba10e7414b4ad06390b1e68",
    //                                                                                     "destination_number"=> "919807912518",
    //                                                                                     "template_id"       => "1199822915102978",
    //                                                                                     "device_id"         => "67175381c1010bcbd78fb8ed",
    //                                                                                     #"media_type"        => "image",
    //                                                                                     "media"             => "https://plvofc.s3.ap-south-1.amazonaws.com/temp/invoice.pdf",
    //                                                                                     "message"           => "New Message"
    //                                                                                 ]);
    //         return $response;

    //     }catch(\Throwable $e){
    //         LogServices::createErrorLog("Send bill to customer Function -".$e->getMessage()); 
    //         return response()->json([
    //                                     'status_code'  => $this->error_code,
    //                                     'status'       => $this->error,
    //                                     'message'      => 'Something went wrong', 
    //                                 ],$this->error_code);
    //     }
    // }

    // /**
    //  * @method Send bill to customers
    //  * @param 
    //  * @return response
    //  */
    // public function sendBill2()
    // {
    //     try{

    //     }catch(\Throwable $e){
    //         LogServices::createErrorLog("Send bill to customer Function -".$e->getMessage()); 
    //         return response()->json([
    //                                     'status_code'  => $this->error_code,
    //                                     'status'       => $this->error,
    //                                     'message'      => 'Something went wrong', 
    //                                 ],$this->error_code);
    //     } 
    // }

    // /**
    //  * @method Send bill to customers
    //  * @param 
    //  * @return response
    //  */
    // public function sendBill3()
    // {
    //     try{

    //     }catch(\Throwable $e){
    //         LogServices::createErrorLog("Send bill to customer Function -".$e->getMessage()); 
    //         return response()->json([
    //                                     'status_code'  => $this->error_code,
    //                                     'status'       => $this->error,
    //                                     'message'      => 'Something went wrong', 
    //                                 ],$this->error_code);
    //     } 
    // }
    
    // /**
    //  * @method Send bill to customers
    //  * @param 
    //  * @return response
    //  */
    // public function sendBill4()
    // {
    //     try{

    //     }catch(\Throwable $e){
    //         LogServices::createErrorLog("Send bill to customer Function -".$e->getMessage()); 
    //         return response()->json([
    //                                     'status_code'  => $this->error_code,
    //                                     'status'       => $this->error,
    //                                     'message'      => 'Something went wrong', 
    //                                 ],$this->error_code);
    //     } 
    // }

}
?>